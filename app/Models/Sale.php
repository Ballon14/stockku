<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Carbon;

class Sale extends Model
{
    protected $fillable = [
        'invoice_number',
        'user_id',
        'customer_id',
        'subtotal',
        'diskon',
        'grand_total',
        'bayar',
        'kembalian',
        'payment_method',
        'payment_status',
        'paid_amount',
        'due_date',
        'status',
        'catatan',
        'sumber',
        'offline_id',
    ];

    protected $casts = [
        'subtotal' => 'decimal:2',
        'diskon' => 'decimal:2',
        'grand_total' => 'decimal:2',
        'bayar' => 'decimal:2',
        'kembalian' => 'decimal:2',
        'paid_amount' => 'decimal:2',
        'due_date' => 'date',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class)->withDefault(['name' => 'User Dihapus']);
    }

    public function customer(): BelongsTo
    {
        return $this->belongsTo(Customer::class)->withDefault(['name' => 'Pelanggan Dihapus']);
    }

    public function items(): HasMany
    {
        return $this->hasMany(SaleItem::class);
    }

    public function returns(): HasMany
    {
        return $this->hasMany(SaleReturn::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class)
            ->orderBy('tanggal_bayar', 'desc')
            ->orderBy('id', 'desc');
    }

    public function getTotalReturnsAmountAttribute(): float
    {
        return (float) $this->returns->where('status', 'approved')->sum('total_refund');
    }

    public function getRemainingBonAttribute(): float
    {
        if ($this->payment_method !== 'bon' || $this->payment_status === 'paid' || $this->status === 'returned') {
            return 0.0;
        }

        $sisa = (float) $this->grand_total - $this->total_returns_amount - (float) $this->paid_amount;

        return max(0.0, round($sisa, 2));
    }

    public function getIsOverdueAttribute(): bool
    {
        if ($this->payment_method !== 'bon' || $this->payment_status === 'paid' || $this->status === 'returned') {
            return false;
        }

        if ($this->remaining_bon <= 0 || ! $this->due_date) {
            return false;
        }

        return $this->due_date->copy()->startOfDay()->lt(Carbon::today());
    }

    public static function generateInvoiceNumber(): string
    {
        $prefix = 'INV-'.date('Ymd');
        $lastSale = static::where('invoice_number', 'like', $prefix.'%')
            ->orderBy('invoice_number', 'desc')
            ->first();

        if ($lastSale) {
            $lastNumber = (int) substr($lastSale->invoice_number, -4);
            $newNumber = $lastNumber + 1;
        } else {
            $newNumber = 1;
        }

        return $prefix.'-'.str_pad($newNumber, 4, '0', STR_PAD_LEFT);
    }
}
