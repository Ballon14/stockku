<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Customer extends Model
{
    protected $fillable = [
        'name',
        'phone',
        'address',
        'credit_limit',
        'notes',
        'is_active',
    ];

    protected $casts = [
        'credit_limit' => 'decimal:2',
        'is_active' => 'boolean',
    ];

    public function sales(): HasMany
    {
        return $this->hasMany(Sale::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(SalePayment::class);
    }

    public function activeDebt(): float
    {
        $bons = $this->sales()
            ->with('returns')
            ->where('payment_method', 'bon')
            ->where('payment_status', '!=', 'paid')
            ->where('status', '!=', 'returned')
            ->get();

        return round((float) $bons->sum(fn (Sale $sale) => $sale->remaining_bon), 2);
    }
}
