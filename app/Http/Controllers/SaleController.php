<?php

namespace App\Http\Controllers;

use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use App\Services\SaleService;

class SaleController extends Controller
{
    public function __construct(
        protected SaleService $saleService
    ) {}

    public function index()
    {
        $startDate = request('start_date');
        $endDate = request('end_date');
        $userId = request('user_id');

        // Kasir hanya bisa lihat transaksinya sendiri
        if (auth()->user()->hasRole('kasir')) {
            $userId = auth()->id();
        }

        $sales = $this->saleService->getSales($startDate, $endDate, $userId);
        $cashiers = User::role(['admin', 'kasir'])->get();

        return view('sales.index', compact('sales', 'cashiers', 'startDate', 'endDate', 'userId'));
    }

    public function show(Sale $sale)
    {
        // Kasir hanya bisa lihat transaksinya sendiri
        if (auth()->user()->hasRole('kasir') && $sale->user_id !== auth()->id()) {
            abort(403);
        }

        $sale->load(['items.product', 'user', 'customer', 'payments.createdBy', 'returns.items.product', 'returns.processedBy']);

        return view('sales.show', compact('sale'));
    }

    public function receipt(Sale $sale)
    {
        // Kasir hanya bisa lihat struk transaksinya sendiri
        if (auth()->user()->hasRole('kasir') && $sale->user_id !== auth()->id()) {
            abort(403);
        }

        $sale->load(['items.product', 'user', 'customer']);

        $storeSettings = [
            'name' => Setting::get('store_name', 'TOKO MAKMUR'),
            'tagline' => Setting::get('store_tagline', 'Sistem Kasir & Manajemen Ritel'),
            'address' => Setting::get('store_address', 'Kaliboto, Kec. Bener, Kabupaten Purworejo, Jawa Tengah'),
            'phone' => Setting::get('store_phone', '+62 821-3583-0272'),
            'footer' => Setting::get('receipt_footer', "Terima kasih atas kunjungan Anda!\nBarang yang sudah dibeli\ntidak dapat ditukar/dikembalikan"),
            'paper_width' => Setting::get('receipt_paper_width', '58mm'),
            'show_logo' => (bool) Setting::get('receipt_show_logo', true),
            'show_notes' => (bool) Setting::get('receipt_show_notes', true),
        ];

        return view('sales.receipt', compact('sale', 'storeSettings'));
    }

    public function pos()
    {
        return view('sales.pos');
    }
}
