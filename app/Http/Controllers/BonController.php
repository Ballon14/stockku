<?php

namespace App\Http\Controllers;

use App\Http\Requests\BonPaymentRequest;
use App\Models\Sale;
use App\Services\BonService;
use App\Services\CustomerService;
use Illuminate\Http\Request;

class BonController extends Controller
{
    public function __construct(
        protected BonService $bonService,
        protected CustomerService $customerService,
    ) {}

    public function index(Request $request)
    {
        $status = $request->query('status');
        $customerId = $request->filled('customer_id') ? (int) $request->query('customer_id') : null;
        $startDate = $request->query('start_date');
        $endDate = $request->query('end_date');
        $search = $request->query('search');

        $bons = $this->bonService->getBons($status, $customerId, $startDate, $endDate, $search);
        $metrics = $this->bonService->getMetrics();
        $customers = $this->customerService->getActive();

        return view('bons.index', compact(
            'bons',
            'metrics',
            'customers',
            'status',
            'customerId',
            'startDate',
            'endDate',
            'search'
        ));
    }

    public function show(Sale $sale)
    {
        if ($sale->payment_method !== 'bon') {
            return redirect()->route('sales.show', $sale);
        }

        $sale->load(['customer', 'user', 'items.product', 'returns.items.product', 'returns.processedBy', 'payments.createdBy']);

        return view('bons.show', compact('sale'));
    }

    public function storePayment(BonPaymentRequest $request, Sale $sale)
    {
        $nominal = (float) $request->input('nominal');

        $this->bonService->recordPayment(
            $sale,
            $nominal,
            $request->input('tanggal_bayar'),
            $request->input('metode'),
            $request->input('catatan')
        );

        return redirect()->route('bons.show', $sale)
            ->with('success', 'Pembayaran bon sebesar Rp '.number_format($nominal, 0, ',', '.').' berhasil dicatat.');
    }
}
