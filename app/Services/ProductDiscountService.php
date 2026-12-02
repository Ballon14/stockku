<?php

namespace App\Services;

use App\Models\Product;
use App\Models\ProductDiscount;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;

class ProductDiscountService
{
    public function getPaginated(?string $search = null, ?int $categoryId = null, ?string $status = null): LengthAwarePaginator
    {
        $today = Carbon::today()->toDateString();

        $query = ProductDiscount::with(['product.category'])
            ->whereHas('product');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhereHas('product', function ($pq) use ($search) {
                        $pq->where('name', 'like', "%{$search}%")
                            ->orWhere('sku', 'like', "%{$search}%")
                            ->orWhereHas('category', function ($cq) use ($search) {
                                $cq->where('name', 'like', "%{$search}%");
                            });
                    });
            });
        }

        if ($categoryId) {
            $query->whereHas('product', fn ($pq) => $pq->where('category_id', $categoryId));
        }

        if ($status === 'active') {
            $query->currentlyActive();
        } elseif ($status === 'scheduled') {
            $query->where('is_active', true)
                ->whereNotNull('start_date')
                ->whereDate('start_date', '>', $today);
        } elseif ($status === 'expired') {
            $query->where('is_active', true)
                ->whereNotNull('end_date')
                ->whereDate('end_date', '<', $today);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->latest('updated_at')->paginate(15)->withQueryString();
    }

    public function getSummary(): array
    {
        $today = Carbon::today()->toDateString();

        $total = ProductDiscount::whereHas('product')->count();
        $active = ProductDiscount::whereHas('product')->currentlyActive()->count();
        $scheduled = ProductDiscount::whereHas('product')
            ->where('is_active', true)
            ->whereNotNull('start_date')
            ->whereDate('start_date', '>', $today)
            ->count();
        $inactiveOrExpired = max(0, $total - $active - $scheduled);

        return [
            'total' => $total,
            'active' => $active,
            'scheduled' => $scheduled,
            'inactive_or_expired' => $inactiveOrExpired,
        ];
    }

    public function assignProducts(array $productIds, array $data): int
    {
        $uniqueIds = array_values(array_unique(array_map('intval', $productIds)));
        $payload = $this->normalizePayload($data);

        return DB::transaction(function () use ($uniqueIds, $payload) {
            $count = 0;
            foreach ($uniqueIds as $productId) {
                if (! Product::whereKey($productId)->exists()) {
                    continue;
                }

                ProductDiscount::updateOrCreate(
                    ['product_id' => $productId],
                    $payload
                );
                $count++;
            }

            return $count;
        });
    }

    public function updateDiscount(ProductDiscount $discount, array $data): ProductDiscount
    {
        $discount->update($this->normalizePayload($data));

        return $discount->fresh(['product.category']);
    }

    public function toggleActive(ProductDiscount $discount): ProductDiscount
    {
        $discount->update(['is_active' => ! $discount->is_active]);

        return $discount->fresh();
    }

    public function deleteDiscount(ProductDiscount $discount): void
    {
        $discount->delete();
    }

    private function normalizePayload(array $data): array
    {
        $name = isset($data['name']) ? trim((string) $data['name']) : null;
        $type = $data['type'] === 'nominal' ? 'nominal' : 'percent';
        $value = (float) $data['value'];

        if ($type === 'percent') {
            $value = min(100, max(0, $value));
        } else {
            $value = max(0, $value);
        }

        return [
            'name' => $name !== '' ? $name : null,
            'type' => $type,
            'value' => $value,
            'min_qty' => max(1, (int) ($data['min_qty'] ?? 1)),
            'start_date' => ! empty($data['start_date']) ? $data['start_date'] : null,
            'end_date' => ! empty($data['end_date']) ? $data['end_date'] : null,
            'is_active' => (bool) ($data['is_active'] ?? false),
        ];
    }
}
