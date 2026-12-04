<?php

namespace App\Http\Controllers;

use App\Http\Requests\CustomerRequest;
use App\Models\Customer;
use App\Services\ActivityLogger;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class CustomerController extends Controller
{
    public function __construct(
        protected CustomerService $customerService
    ) {}

    public function index(Request $request)
    {
        $search = $request->query('search');
        $status = $request->query('status');
        $customers = $this->customerService->getPaginated($search, $status);

        if ($request->ajax()) {
            return view('customers._table', compact('customers'));
        }

        return view('customers.index', compact('customers', 'search', 'status'));
    }

    public function create()
    {
        return view('customers.create');
    }

    public function store(CustomerRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);

        $customer = $this->customerService->store($validated);

        app(ActivityLogger::class)->log(
            'customer.create',
            'Pelanggan bon "'.$customer->name.'" ditambahkan.'
        );

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil ditambahkan.');
    }

    public function show(Customer $customer)
    {
        $bons = $customer->sales()
            ->with(['user', 'returns', 'payments'])
            ->where('payment_method', 'bon')
            ->latest('id')
            ->paginate(15);

        $activeDebt = $customer->activeDebt();

        return view('customers.show', compact('customer', 'bons', 'activeDebt'));
    }

    public function edit(Customer $customer)
    {
        return view('customers.edit', compact('customer'));
    }

    public function update(CustomerRequest $request, Customer $customer)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', false);

        $this->customerService->update($customer, $validated);

        app(ActivityLogger::class)->log(
            'customer.update',
            'Data pelanggan "'.$customer->name.'" diperbarui.'
        );

        return redirect()->route('customers.index')
            ->with('success', 'Data pelanggan berhasil diperbarui.');
    }

    public function toggleActive(Customer $customer)
    {
        $updated = $this->customerService->toggleActive($customer);
        $statusText = $updated->is_active ? 'diaktifkan' : 'dinonaktifkan';

        app(ActivityLogger::class)->log(
            'customer.toggle_active',
            'Status pelanggan "'.$updated->name.'" '.$statusText.'.'
        );

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan '.$updated->name.' berhasil '.$statusText.'.');
    }

    public function destroy(Customer $customer)
    {
        try {
            $name = $customer->name;
            $this->customerService->delete($customer);
        } catch (\RuntimeException $e) {
            return redirect()->route('customers.index')->with('error', $e->getMessage());
        }

        app(ActivityLogger::class)->log(
            'customer.delete',
            'Pelanggan "'.$name.'" dihapus.'
        );

        return redirect()->route('customers.index')
            ->with('success', 'Pelanggan berhasil dihapus.');
    }
}
