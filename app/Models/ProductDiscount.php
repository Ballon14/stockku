<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Carbon;

class ProductDiscount extends Model
{
    protected $fillable = [
        'product_id',
        'name',
        'type',
        'value',
        'min_qty',
        'start_date',
        'end_date',
        'is_active',
    ];

    protected $casts = [
        'value' => 'decimal:2',
        'min_qty' => 'integer',
        'start_date' => 'date',
        'end_date' => 'date',
        'is_active' => 'boolean',
    ];

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function scopeCurrentlyActive(Builder $query, ?Carbon $today = null): Builder
    {
        $date = ($today ?? Carbon::today())->toDateString();

        return $query->where('is_active', true)
            ->where(function (Builder $q) use ($date) {
                $q->whereNull('start_date')->orWhereDate('start_date', '<=', $date);
            })
            ->where(function (Builder $q) use ($date) {
                $q->whereNull('end_date')->orWhereDate('end_date', '>=', $date);
            });
    }

    public function statusKey(?Carbon $today = null): string
    {
        if (! $this->is_active) {
            return 'inactive';
        }

        $date = ($today ?? Carbon::today())->startOfDay();

        if ($this->start_date && $date->lt($this->start_date->copy()->startOfDay())) {
            return 'scheduled';
        }

        if ($this->end_date && $date->gt($this->end_date->copy()->startOfDay())) {
            return 'expired';
        }

        return 'active';
    }

    public function isCurrentlyActive(?Carbon $today = null): bool
    {
        return $this->statusKey($today) === 'active';
    }

    public function effectiveMinQty(): int
    {
        return max(1, (int) ($this->min_qty ?? 1));
    }

    public function qualifiedPacks(int $qty): int
    {
        return intdiv(max(0, $qty), $this->effectiveMinQty());
    }

    public function looseUnits(int $qty): int
    {
        return max(0, $qty) % $this->effectiveMinQty();
    }

    public function isQualifiedForQty(int $qty): bool
    {
        return $this->qualifiedPacks($qty) >= 1;
    }

    public function remainingQtyForDiscount(int $qty): int
    {
        return max(0, $this->effectiveMinQty() - max(0, $qty));
    }

    public function calculatePackDiscount(float $unitPrice): float
    {
        $packGross = max(0, $unitPrice) * $this->effectiveMinQty();

        if ($this->type === 'percent') {
            $pct = min(100, max(0, (float) $this->value));

            return round($packGross * $pct / 100);
        }

        return min($packGross, max(0, (float) $this->value));
    }

    public function discountedPackPrice(float $unitPrice): float
    {
        $packGross = max(0, $unitPrice) * $this->effectiveMinQty();

        return max(0, $packGross - $this->calculatePackDiscount($unitPrice));
    }

    public function calculateUnitDiscount(float $unitPrice): float
    {
        $unitPrice = max(0, $unitPrice);

        if ($this->type === 'percent') {
            $pct = min(100, max(0, (float) $this->value));

            return round($unitPrice * $pct / 100);
        }

        return min($unitPrice, max(0, (float) $this->value) / $this->effectiveMinQty());
    }

    public function calculateTotalDiscount(float $unitPrice, int $qty): float
    {
        $qty = max(1, $qty);
        $packs = $this->qualifiedPacks($qty);
        if ($packs <= 0) {
            return 0.0;
        }

        $gross = max(0, $unitPrice) * $qty;

        return min($gross, $packs * $this->calculatePackDiscount($unitPrice));
    }

    public function discountedUnitPrice(float $unitPrice): float
    {
        return max(0, $unitPrice - $this->calculateUnitDiscount($unitPrice));
    }

    public function formattedBadge(): string
    {
        if ($this->type === 'percent') {
            $pct = rtrim(rtrim(number_format((float) $this->value, 2, '.', ''), '0'), '.');

            return '-'.$pct.'%';
        }

        return '-Rp '.number_format((float) $this->value, 0, ',', '.');
    }
}
