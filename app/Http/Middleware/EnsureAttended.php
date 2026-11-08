<?php

namespace App\Http\Middleware;

use App\Support\AttendanceGate;
use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

class EnsureAttended
{
    public function handle(Request $request, Closure $next): Response
    {
        if (! config('app.attendance_enabled')) {
            return $next($request);
        }

        $user = $request->user();

        if (! $user || ! $user->employee || $user->hasRole('admin')) {
            return $next($request);
        }

        $routeName = $request->route()?->getName();
        if ($routeName && (
            str_starts_with($routeName, 'attendance.') ||
            str_starts_with($routeName, 'leave-requests.') ||
            $routeName === 'logout'
        )) {
            return $next($request);
        }

        if (AttendanceGate::isAttended($user)) {
            return $next($request);
        }

        $isHoliday = \App\Models\Holiday::isHoliday(now());
        $holidayReason = $isHoliday ? \App\Models\Holiday::getHolidayReason(now()) : null;

        // Aksi tulis tetap diblokir sampai clock-in
        if (! $request->isMethod('GET') && ! $request->isMethod('HEAD')) {
            $attendance = $user->employee->attendances()
                ->whereDate('tanggal', now()->toDateString())
                ->first();

            $message = $isHoliday
                ? "Hari ini toko libur operasional ({$holidayReason}). Aksi perubahan data/transaksi tidak dapat dilakukan."
                : ($attendance && $attendance->clock_out
                    ? 'Anda sudah clock-out hari ini. Aksi ini hanya dapat dilakukan setelah clock-in kembali besok.'
                    : 'Anda wajib clock-in terlebih dahulu untuk melakukan aksi ini.');

            if ($request->expectsJson()) {
                return response()->json(['error' => $message], 403);
            }

            return redirect()->route('attendance.clock')->with('warning', $message);
        }

        // Mode baca: akses halaman diizinkan dengan penanda mode baca
        view()->share('attendanceReadOnly', true);
        view()->share('isHolidayToday', $isHoliday);
        view()->share('holidayReasonToday', $holidayReason);

        $attendance = $user->employee->attendances()
            ->whereDate('tanggal', now()->toDateString())
            ->first();

        $msg = $isHoliday
            ? "Hari ini toko libur operasional ({$holidayReason}). Aplikasi berjalan dalam Mode Baca."
            : ($attendance && $attendance->clock_out
                ? 'Anda sudah clock-out hari ini. Aplikasi sekarang dalam Mode Baca (read-only).'
                : 'Anda berada dalam Mode Baca karena belum melakukan clock-in. Silakan clock-in untuk mengaktifkan seluruh fitur.');
            
        session()->now('warning', $msg);

        return $next($request);
    }
}
