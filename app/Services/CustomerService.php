<?php

namespace App\Services;

use App\Models\Customer;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;

class CustomerService
{
    public function getPaginated(?string $search = null, ?string $status = null): LengthAwarePaginator
    {
        $query = Customer::query()
            ->with(['sales' => fn ($q) => $q->with('returns')->where('payment_method', 'bon')->where('payment_status', '!=', 'paid')->where('status', '!=', 'returned')])
            ->orderBy('name');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('phone', 'like', "%{$search}%")
                    ->orWhere('address', 'like', "%{$search}%");
            });
        }

        if ($status === 'active') {
            $query->where('is_active', true);
        } elseif ($status === 'inactive') {
            $query->where('is_active', false);
        }

        return $query->paginate(15)->withQueryString();
    }

    public function getActive(): Collection
    {
        return Customer::where('is_active', true)->orderBy('name')->get();
    }

    public function store(array $data): Customer
    {
        return Customer::create($this->normalize($data));
    }

    public function update(Customer $customer, array $data): Customer
    {
        $customer->update($this->normalize($data));

        return $customer->fresh();
    }

    public function toggleActive(Customer $customer): Customer
    {
        $customer->update(['is_active' => ! $customer->is_active]);

        return $customer->fresh();
    }

    public function delete(Customer $customer): void
    {
        if ($customer->activeDebt() > 0) {
            throw new \RuntimeException('Pelanggan tidak dapat dihapus karena masih memiliki sisa bon yang belum lunas.');
        }

        $customer->delete();
    }

    private function normalize(array $data): array
    {
        return [
            'name' => trim((string) $data['name']),
            'phone' => isset($data['phone']) && trim((string) $data['phone']) !== '' ? trim((string) $data['phone']) : null,
            'address' => isset($data['address']) && trim((string) $data['address']) !== '' ? trim((string) $data['address']) : null,
            'credit_limit' => isset($data['credit_limit']) && $data['credit_limit'] !== '' && $data['credit_limit'] !== null ? max(0, (float) $data['credit_limit']) : null,
            'notes' => isset($data['notes']) && trim((string) $data['notes']) !== '' ? trim((string) $data['notes']) : null,
            'is_active' => (bool) ($data['is_active'] ?? true),
        ];
    }
}
