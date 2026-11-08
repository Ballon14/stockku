<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Services\ActivityLogger;
use App\Services\StockService;
use Barryvdh\DomPDF\Facade\Pdf;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class StockController extends Controller
{
    public function __construct(
        protected StockService $stockService
    ) {}

    public function index(Request $request)
    {
        $categoryId = $request->input('category_id');
        $productId = $request->input('product_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        if ($request->input('export') === 'pdf') {
            return $this->exportPdf($request);
        }

        if ($request->input('export') === 'csv') {
            return $this->exportCsv($request);
        }

        $product = $productId ? Product::with('category')->find($productId) : null;
        $category = $categoryId ? Category::find($categoryId) : null;

        $movements = $this->stockService->getMovements(
            $productId ? (int) $productId : null,
            $startDate,
            $endDate,
            15,
            $categoryId ? (int) $categoryId : null,
            $type
        );

        $categories = Category::where('is_active', true)->orderBy('name')->get();
        $products = Product::where('is_active', true)->orderBy('name')->get();

        return view('stock.index', compact(
            'movements',
            'product',
            'category',
            'products',
            'categories',
            'productId',
            'categoryId',
            'startDate',
            'endDate',
            'type'
        ));
    }

    public function exportPdf(Request $request)
    {
        $categoryId = $request->input('category_id');
        $productId = $request->input('product_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        $product = $productId ? Product::with('category')->find($productId) : null;
        $category = $categoryId ? Category::find($categoryId) : null;

        $movements = $this->stockService->getMovements(
            $productId ? (int) $productId : null,
            $startDate,
            $endDate,
            false, // no pagination for export
            $categoryId ? (int) $categoryId : null,
            $type
        );

        $totalIn = 0;
        $totalOut = 0;
        foreach ($movements as $m) {
            if ($m->type === 'in' || $m->type === 'return' || ($m->type === 'adjustment' && $m->qty > 0)) {
                $totalIn += $m->qty;
            } elseif ($m->type === 'out' || ($m->type === 'adjustment' && $m->qty < 0)) {
                $totalOut += abs($m->qty);
            }
        }

        $pdf = Pdf::loadView('stock.pdf', compact(
            'movements',
            'product',
            'category',
            'startDate',
            'endDate',
            'type',
            'totalIn',
            'totalOut'
        ))->setPaper('a4', 'landscape');

        $filename = 'kartu-stok';
        if ($product) {
            $filename .= '_' . Str::slug($product->name);
        } elseif ($category) {
            $filename .= '_kategori-' . Str::slug($category->name);
        }
        if ($startDate && $endDate) {
            $filename .= '_' . $startDate . '_sd_' . $endDate;
        } else {
            $filename .= '_' . date('Y-m-d');
        }
        $filename .= '.pdf';

        return $pdf->download($filename);
    }

    public function exportCsv(Request $request)
    {
        $categoryId = $request->input('category_id');
        $productId = $request->input('product_id');
        $startDate = $request->input('start_date');
        $endDate = $request->input('end_date');
        $type = $request->input('type');

        $product = $productId ? Product::with('category')->find($productId) : null;
        $category = $categoryId ? Category::find($categoryId) : null;

        $movements = $this->stockService->getMovements(
            $productId ? (int) $productId : null,
            $startDate,
            $endDate,
            false, // no pagination for export
            $categoryId ? (int) $categoryId : null,
            $type
        );

        $filename = 'kartu-stok';
        if ($product) {
            $filename .= '_' . Str::slug($product->name);
        } elseif ($category) {
            $filename .= '_kategori-' . Str::slug($category->name);
        }
        if ($startDate && $endDate) {
            $filename .= '_' . $startDate . '_sd_' . $endDate;
        } else {
            $filename .= '_' . date('Y-m-d');
        }
        $filename .= '.csv';

        $callback = function () use ($movements) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fputs($file, "\xEF\xBB\xBF");

            // Header kolom
            fputcsv($file, [
                'No',
                'Tanggal & Waktu',
                'Kode SKU',
                'Nama Produk',
                'Kategori',
                'Tipe Mutasi',
                'Jumlah Masuk',
                'Jumlah Keluar',
                'Sisa Stok',
                'Satuan',
                'Keterangan',
                'Dicatat Oleh',
            ]);

            foreach ($movements as $idx => $m) {
                $masuk = ($m->type === 'in' || $m->type === 'return' || ($m->type === 'adjustment' && $m->qty > 0)) ? $m->qty : 0;
                $keluar = ($m->type === 'out' || ($m->type === 'adjustment' && $m->qty < 0)) ? abs($m->qty) : 0;

                fputcsv($file, [
                    $idx + 1,
                    $m->created_at->format('d/m/Y H:i:s'),
                    $m->product?->sku ?? '-',
                    $m->product?->name ?? '-',
                    $m->product?->category?->name ?? '-',
                    $m->type_label,
                    $masuk,
                    $keluar,
                    $m->stok_sesudah,
                    $m->product?->satuan ?? 'pcs',
                    $m->keterangan ?? '-',
                    $m->user?->name ?? 'Sistem',
                ]);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
    }

    public function lowStock()
    {
        $products = Product::whereColumn('stok', '<=', 'min_stok')
            ->where('is_active', true)
            ->with('category')
            ->paginate(20);

        return view('stock.low-stock', compact('products'));
    }

    public function adjust()
    {
        $data = request()->validate([
            'product_id' => 'required|exists:products,id',
            'qty' => 'required|integer',
            'keterangan' => 'nullable|string|max:500',
        ]);

        $product = Product::findOrFail($data['product_id']);
        $qty = (int) $data['qty'];

        if ($qty === 0) {
            return back()->with('error', 'Jumlah penyesuaian tidak boleh 0.');
        }

        if ($qty < 0 && $product->stok + $qty < 0) {
            return back()->with('error', "Stok {$product->name} tidak mencukupi untuk pengurangan {$qty} (tersisa {$product->stok}).");
        }

        $this->stockService->recordMovement(
            $product,
            'adjustment',
            $qty,
            keterangan: $data['keterangan'] ?? null
        );

        app(ActivityLogger::class)->log(
            'stock.adjust',
            'Stok "'.$product->name.'" disesuaikan '.($qty >= 0 ? '+' : '').$qty.' (menjadi '.($product->fresh()->stok).').'
        );

        return back()->with('success', 'Stok "'.$product->name.'" berhasil disesuaikan.');
    }
}
