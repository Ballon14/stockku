<?php

namespace App\Services;

use App\Models\Sale;
use App\Models\SalePayment;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class BonService
{
    public function getBons(
        ?string $status = null,
        ?int $customerId = null,
        ?string $startDate = null,
        ?string $endDate = null,
        ?string $search = null
    ): LengthAwarePaginator {
        $today = Carbon::today()->toDateString();

        $query = Sale::with(['customer', 'user', 'returns', 'payments.createdBy'])
            ->where('payment_method', 'bon')
            ->where('status', '!=', 'returned')
            ->orderByRaw("CASE WHEN payment_status = 'unpaid' THEN 1 WHEN payment_status = 'partial' THEN 2 ELSE 3 END")
            ->orderByRaw("CASE WHEN due_date IS NOT NULL AND due_date < ? AND payment_status != 'paid' THEN 0 ELSE 1 END", [$today])
            ->orderBy('due_date', 'asc')
            ->orderBy('id', 'desc');

        if ($status === 'unpaid') {
            $query->where('payment_status', 'unpaid');
        } elseif ($status === 'partial') {
            $query->where('payment_status', 'partial');
        } elseif ($status === 'paid') {
            $query->where('payment_status', 'paid');
        } elseif ($status === 'overdue') {
            $query->where('payment_status', '!=', 'paid')
                ->whereNotNull('due_date')
                ->whereDate('due_date', '<', $today);
        }

        if ($customerId) {
            $query->where('customer_id', $customerId);
        }

        if ($startDate) {
            $query->whereDate('created_at', '>=', $startDate);
        }

        if ($endDate) {
            $query->whereDate('created_at', '<=', $endDate);
        }

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('invoice_number', 'like', "%{$search}%")
                    ->orWhere('catatan', 'like', "%{$search}%")
                    ->orWhereHas('customer', function ($cq) use ($search) {
                        $cq->where('name', 'like', "%{$search}%")
                            ->orWhere('phone', 'like', "%{$search}%");
                    });
            });
        }

        return $query->paginate(15)->withQueryString();
    }

    public function getMetrics(): array
    {
        $today = Carbon::today();
        $nextWeek = Carbon::today()->addDays(7);

        $activeBons = Sale::with('returns')
            ->where('payment_method', 'bon')
            ->where('payment_status', '!=', 'paid')
            ->where('status', '!=', 'returned')
            ->get();

        $totalPiutang = 0.0;
        $overdueCount = 0;
        $overdueAmount = 0.0;
        $upcomingCount = 0;
        $upcomingAmount = 0.0;

        foreach ($activeBons as $bon) {
            $sisa = $bon->remaining_bon;
            if ($sisa <= 0) {
                continue;
            }

            $totalPiutang += $sisa;

            if ($bon->due_date) {
                $due = $bon->due_date->copy()->startOfDay();
                if ($due->lt($today)) {
                    $overdueCount++;
                    $overdueAmount += $sisa;
                } elseif ($due->lte($nextWeek)) {
                    $upcomingCount++;
                    $upcomingAmount += $sisa;
                }
            }
        }

        $terbayarBulanIni = (float) SalePayment::whereDate('tanggal_bayar', '>=', Carbon::now()->startOfMonth()->toDateString())
            ->whereDate('tanggal_bayar', '<=', Carbon::now()->endOfMonth()->toDateString())
            ->sum('nominal');

        return [
            'total_piutang' => round($totalPiutang, 2),
            'overdue_count' => $overdueCount,
            'overdue_amount' => round($overdueAmount, 2),
            'upcoming_count' => $upcomingCount,
            'upcoming_amount' => round($upcomingAmount, 2),
            'terbayar_bulan_ini' => round($terbayarBulanIni, 2),
        ];
    }

    public function recordPayment(
        Sale $sale,
        float $nominal,
        string $tanggal,
        string $metode = 'cash',
        ?string $catatan = null
    ): SalePayment {
        return DB::transaction(function () use ($sale, $nominal, $tanggal, $metode, $catatan) {
            /** @var Sale|null $lockedSale */
            $lockedSale = Sale::query()
                ->with(['returns', 'payments', 'customer'])
                ->lockForUpdate()
                ->find($sale->id);

            if (! $lockedSale || $lockedSale->payment_method !== 'bon') {
                throw ValidationException::withMessages(['sale' => 'Transaksi bukan merupakan bon pelanggan.']);
            }

            if ($lockedSale->status === 'returned') {
                throw ValidationException::withMessages(['sale' => 'Transaksi ini sudah diretur penuh.']);
            }

            $sisaBon = $lockedSale->remaining_bon;

            if ($sisaBon <= 0) {
                throw ValidationException::withMessages(['nominal' => 'Bon transaksi ini sudah lunas.']);
            }

            if ($nominal <= 0) {
                throw ValidationException::withMessages(['nominal' => 'Nominal pembayaran harus lebih besar dari 0.']);
            }

            if (round($nominal, 2) > $sisaBon) {
                $formattedSisa = 'Rp '.number_format($sisaBon, 0, ',', '.');
                throw ValidationException::withMessages([
                    'nominal' => 'Nominal pembayaran (Rp '.number_format($nominal, 0, ',', '.').") melebihi sisa bon ({$formattedSisa}).",
                ]);
            }

            $payment = SalePayment::create([
                'sale_id' => $lockedSale->id,
                'customer_id' => $lockedSale->customer_id,
                'payment_number' => SalePayment::generatePaymentNumber(),
                'tanggal_bayar' => $tanggal,
                'nominal' => $nominal,
                'metode' => $metode,
                'catatan' => ($catatan !== null && trim($catatan) !== '') ? trim($catatan) : null,
                'created_by' => Auth::id() ?? $lockedSale->user_id,
            ]);

            $newPaidAmount = round((float) $lockedSale->paid_amount + $nominal, 2);
            $totalReturns = $lockedSale->total_returns_amount;
            $newStatus = ($newPaidAmount + $totalReturns >= (float) $lockedSale->grand_total) ? 'paid' : 'partial';

            $lockedSale->update([
                'paid_amount' => $newPaidAmount,
                'payment_status' => $newStatus,
            ]);

            app(ActivityLogger::class)->log(
                'bon.payment',
                'Pembayaran bon '.$lockedSale->invoice_number.' ('.($lockedSale->customer?->name ?? '-').') sebesar Rp '.number_format($nominal, 0, ',', '.').' (Status: '.strtoupper($newStatus).').'
            );

            return $payment;
        });
    }
}
