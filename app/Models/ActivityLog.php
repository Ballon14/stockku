<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Str;

class ActivityLog extends Model
{
    use HasFactory;

    public const UPDATED_AT = null;

    protected $fillable = [
        'user_id',
        'role',
        'action',
        'description',
        'ip_address',
        'user_agent',
    ];

    /**
     * Master mapping label aksi ke Bahasa Indonesia yang ramah pengguna.
     */
    public static function actionLabels(): array
    {
        return [
            // Autentikasi & Akun
            'auth.login' => 'Login',
            'auth.login_failed' => 'Login Gagal',
            'auth.logout' => 'Logout',
            'password.update' => 'Ganti Password',
            'profile.update' => 'Ubah Profil',

            // Produk & Stok
            'product.create' => 'Tambah Produk',
            'product.update' => 'Ubah Produk',
            'product.delete' => 'Hapus Produk',
            'product.import' => 'Impor Produk',
            'product.sync_price' => 'Sinkron Harga',
            'discount.assign' => 'Tetapkan Diskon',
            'discount.update' => 'Ubah Diskon',
            'discount.toggle_active' => 'Status Diskon',
            'discount.delete' => 'Hapus Diskon',
            'stock.adjust' => 'Penyesuaian Stok',

            // Kategori
            'category.create' => 'Tambah Kategori',
            'category.update' => 'Ubah Kategori',
            'category.delete' => 'Hapus Kategori',
            'category.toggle_active' => 'Status Kategori',

            // Supplier
            'supplier.create' => 'Tambah Supplier',
            'supplier.update' => 'Ubah Supplier',
            'supplier.delete' => 'Hapus Supplier',

            // Karyawan
            'employee.create' => 'Tambah Karyawan',
            'employee.update' => 'Ubah Karyawan',
            'employee.delete' => 'Hapus Karyawan',
            'employee.toggle_active' => 'Status Karyawan',

            // Transaksi Penjualan & Bon
            'sale.create' => 'Penjualan',
            'sale.return' => 'Retur Penjualan',
            'bon.payment' => 'Bayar Bon',
            'customer.create' => 'Tambah Pelanggan',
            'customer.update' => 'Ubah Pelanggan',
            'customer.toggle_active' => 'Status Pelanggan',
            'customer.delete' => 'Hapus Pelanggan',

            // Transaksi Pembelian & Hutang
            'purchase.create' => 'Pembelian',
            'purchase.payment' => 'Bayar Tagihan',
            'purchase.return' => 'Retur Pembelian',

            // Absensi & Cuti
            'attendance.clock_in' => 'Clock In',
            'attendance.clock_out' => 'Clock Out',
            'leave.create' => 'Pengajuan Izin',
            'leave.approve' => 'Izin Disetujui',
            'leave.reject' => 'Izin Ditolak',
            'leave.cancel' => 'Izin Dibatalkan',
        ];
    }

    /**
     * Format nama label aksi yang ramah pengguna.
     */
    public static function formatActionLabel(?string $action): string
    {
        if (! $action) {
            return '-';
        }

        $labels = static::actionLabels();
        if (isset($labels[$action])) {
            return $labels[$action];
        }

        // Fallback cerdas berdasarkan suffix (misal: something.create, something.delete)
        if (str_contains($action, '.')) {
            [$module, $verb] = explode('.', $action, 2);
            $moduleName = match ($module) {
                'product' => 'Produk',
                'category' => 'Kategori',
                'supplier' => 'Supplier',
                'employee' => 'Karyawan',
                'sale' => 'Penjualan',
                'purchase' => 'Pembelian',
                'attendance' => 'Absensi',
                'leave' => 'Izin',
                'stock' => 'Stok',
                'auth' => 'Autentikasi',
                default => Str::headline($module),
            };

            $verbName = match ($verb) {
                'create' => 'Tambah',
                'update' => 'Ubah',
                'delete' => 'Hapus',
                'toggle_active' => 'Status',
                'adjust' => 'Penyesuaian',
                default => Str::headline(str_replace('_', ' ', $verb)),
            };

            return "{$verbName} {$moduleName}";
        }

        return Str::headline(str_replace(['.', '_'], ' ', $action));
    }

    /**
     * Class CSS background, border, dan teks untuk badge aksi.
     */
    public static function formatActionBadgeClass(?string $action): string
    {
        if (! $action) {
            return 'bg-slate-100 text-slate-700 border-slate-200/70';
        }

        // Kategori Hijau / Sukses (Create / Approve)
        if (in_array($action, [
            'product.create',
            'category.create',
            'supplier.create',
            'employee.create',
            'sale.create',
            'purchase.payment',
            'leave.approve',
        ]) || str_ends_with($action, '.create')) {
            return 'bg-emerald-50 text-emerald-700 border-emerald-200/70';
        }

        // Kategori Teal (Pembelian)
        if ($action === 'purchase.create') {
            return 'bg-teal-50 text-teal-700 border-teal-200/70';
        }

        // Kategori Biru (Update / Ubah)
        if (in_array($action, [
            'product.update',
            'category.update',
            'supplier.update',
            'employee.update',
        ]) || str_ends_with($action, '.update')) {
            return 'bg-blue-50 text-blue-700 border-blue-200/70';
        }

        // Kategori Merah / Danger (Delete / Reject / Login Failed)
        if (in_array($action, [
            'product.delete',
            'category.delete',
            'supplier.delete',
            'employee.delete',
            'leave.reject',
            'auth.login_failed',
        ]) || str_ends_with($action, '.delete')) {
            return 'bg-rose-50 text-rose-700 border-rose-200/70';
        }

        // Kategori Oranye / Amber (Retur / Status / Password)
        if (in_array($action, [
            'sale.return',
            'purchase.return',
            'category.toggle_active',
            'employee.toggle_active',
            'password.update',
        ])) {
            return 'bg-amber-50 text-amber-700 border-amber-200/70';
        }

        // Kategori Ungu / Purple (Stok Adjust & Pengajuan Cuti)
        if (in_array($action, ['stock.adjust', 'leave.create'])) {
            return 'bg-purple-50 text-purple-700 border-purple-200/70';
        }

        // Kategori Violet (Sync Price)
        if ($action === 'product.sync_price') {
            return 'bg-violet-50 text-violet-700 border-violet-200/70';
        }

        // Kategori Cyan (Import)
        if ($action === 'product.import') {
            return 'bg-cyan-50 text-cyan-700 border-cyan-200/70';
        }

        // Kategori Sky (Profile Update)
        if ($action === 'profile.update') {
            return 'bg-sky-50 text-sky-700 border-sky-200/70';
        }

        // Kategori Indigo (Auth Login & Clock In)
        if (in_array($action, ['auth.login', 'attendance.clock_in'])) {
            return 'bg-indigo-50 text-indigo-700 border-indigo-200/70';
        }

        // Kategori Netral / Slate (Logout, Clock Out, Cancel)
        return 'bg-slate-100 text-slate-700 border-slate-200/70';
    }

    /**
     * Class CSS warna dot indikator di dalam badge.
     */
    public static function formatActionDotClass(?string $action): string
    {
        if (! $action) {
            return 'bg-slate-400';
        }

        if (in_array($action, [
            'product.create',
            'category.create',
            'supplier.create',
            'employee.create',
            'sale.create',
            'purchase.payment',
            'leave.approve',
        ]) || str_ends_with($action, '.create')) {
            return 'bg-emerald-500';
        }

        if ($action === 'purchase.create') {
            return 'bg-teal-500';
        }

        if (in_array($action, [
            'product.update',
            'category.update',
            'supplier.update',
            'employee.update',
        ]) || str_ends_with($action, '.update')) {
            return 'bg-blue-500';
        }

        if (in_array($action, [
            'product.delete',
            'category.delete',
            'supplier.delete',
            'employee.delete',
            'leave.reject',
            'auth.login_failed',
        ]) || str_ends_with($action, '.delete')) {
            return 'bg-rose-500';
        }

        if (in_array($action, [
            'sale.return',
            'purchase.return',
            'category.toggle_active',
            'employee.toggle_active',
            'password.update',
        ])) {
            return 'bg-amber-500';
        }

        if (in_array($action, ['stock.adjust', 'leave.create'])) {
            return 'bg-purple-500';
        }

        if ($action === 'product.sync_price') {
            return 'bg-violet-500';
        }

        if ($action === 'product.import') {
            return 'bg-cyan-500';
        }

        if ($action === 'profile.update') {
            return 'bg-sky-500';
        }

        if (in_array($action, ['auth.login', 'attendance.clock_in'])) {
            return 'bg-indigo-500';
        }

        return 'bg-slate-400';
    }

    /**
     * Accessor: Label Aksi
     */
    public function getActionLabelAttribute(): string
    {
        return static::formatActionLabel($this->action);
    }

    /**
     * Accessor: Class Badge
     */
    public function getActionBadgeClassAttribute(): string
    {
        return static::formatActionBadgeClass($this->action);
    }

    /**
     * Accessor: Class Dot
     */
    public function getActionDotClassAttribute(): string
    {
        return static::formatActionDotClass($this->action);
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
