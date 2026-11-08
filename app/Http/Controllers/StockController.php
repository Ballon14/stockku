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

    public function monitor(Request $request)
    {
        $categoryId = $request->input('category_id');
        $status = $request->input('status'); // 'all', 'safe', 'low', 'out_of_stock'
        $q = trim((string) $request->input('q', ''));

        if ($request->input('export') === 'pdf') {
            return $this->exportMonitorPdf($request);
        }

        if ($request->input('export') === 'csv') {
            return $this->exportMonitorCsv($request);
        }

        $query = Product::with('category')->where('is_active', true);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($status === 'out_of_stock') {
            $query->where('stok', '<=', 0);
        } elseif ($status === 'low') {
            $query->whereColumn('stok', '<=', 'min_stok')->where('stok', '>', 0);
        } elseif ($status === 'safe') {
            $query->whereColumn('stok', '>', 'min_stok');
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->orderBy('name')->paginate(20)->withQueryString();

        // Metrics summary (across all active products)
        $totalProducts = Product::where('is_active', true)->count();
        $totalStock = (int) Product::where('is_active', true)->sum('stok');
        $lowStockCount = Product::where('is_active', true)
            ->whereColumn('stok', '<=', 'min_stok')
            ->where('stok', '>', 0)
            ->count();
        $outOfStockCount = Product::where('is_active', true)
            ->where('stok', '<=', 0)
            ->count();
        $totalAssetValue = Product::where('is_active', true)
            ->selectRaw('SUM(stok * harga_beli) as total_asset')
            ->value('total_asset') ?? 0;

        $categories = Category::where('is_active', true)->orderBy('name')->get();

        if ($request->ajax()) {
            return view('stock._monitor_table', compact(
                'products',
                'categories',
                'categoryId',
                'status',
                'q'
            ));
        }

        return view('stock.monitor', compact(
            'products',
            'categories',
            'categoryId',
            'status',
            'q',
            'totalProducts',
            'totalStock',
            'lowStockCount',
            'outOfStockCount',
            'totalAssetValue'
        ));
    }

    public function exportMonitorPdf(Request $request)
    {
        $categoryId = $request->input('category_id');
        $status = $request->input('status');
        $q = trim((string) $request->input('q', ''));

        $query = Product::with('category')->where('is_active', true);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($status === 'out_of_stock') {
            $query->where('stok', '<=', 0);
        } elseif ($status === 'low') {
            $query->whereColumn('stok', '<=', 'min_stok')->where('stok', '>', 0);
        } elseif ($status === 'safe') {
            $query->whereColumn('stok', '>', 'min_stok');
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->orderBy('name')->get();
        $category = $categoryId ? Category::find($categoryId) : null;

        $totalItems = $products->count();
        $totalQty = (int) $products->sum('stok');
        $totalAsset = (float) $products->sum(fn ($p) => $p->stok * $p->harga_beli);
        $lowCount = $products->filter(fn ($p) => $p->stok <= $p->min_stok && $p->stok > 0)->count();
        $outCount = $products->filter(fn ($p) => $p->stok <= 0)->count();
        $safeCount = $products->filter(fn ($p) => $p->stok > $p->min_stok)->count();

        $pdf = Pdf::loadView('stock.monitor-pdf', compact(
            'products',
            'category',
            'status',
            'q',
            'totalItems',
            'totalQty',
            'totalAsset',
            'lowCount',
            'outCount',
            'safeCount'
        ))->setPaper('a4', 'landscape');

        $filename = 'pantau-stok';
        if ($category) {
            $filename .= '_kategori-' . Str::slug($category->name);
        }
        if ($status) {
            $filename .= '_' . $status;
        }
        $filename .= '_' . date('Y-m-d') . '.pdf';

        return $pdf->download($filename);
    }

    public function exportMonitorCsv(Request $request)
    {
        $categoryId = $request->input('category_id');
        $status = $request->input('status');
        $q = trim((string) $request->input('q', ''));

        $query = Product::with('category')->where('is_active', true);

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($status === 'out_of_stock') {
            $query->where('stok', '<=', 0);
        } elseif ($status === 'low') {
            $query->whereColumn('stok', '<=', 'min_stok')->where('stok', '>', 0);
        } elseif ($status === 'safe') {
            $query->whereColumn('stok', '>', 'min_stok');
        }

        if ($q !== '') {
            $query->where(function ($sub) use ($q) {
                $sub->where('name', 'like', "%{$q}%")
                    ->orWhere('sku', 'like', "%{$q}%");
            });
        }

        $products = $query->orderBy('name')->get();
        $category = $categoryId ? Category::find($categoryId) : null;
        $isAdmin = auth()->check() && auth()->user()->hasRole('admin');

        $filename = 'pantau-stok';
        if ($category) {
            $filename .= '_kategori-' . Str::slug($category->name);
        }
        if ($status) {
            $filename .= '_' . $status;
        }
        $filename .= '_' . date('Y-m-d') . '.csv';

        $callback = function () use ($products, $isAdmin) {
            $file = fopen('php://output', 'w');

            // UTF-8 BOM untuk kompatibilitas Microsoft Excel
            fputs($file, "\xEF\xBB\xBF");

            $headers = [
                'No',
                'Kode SKU',
                'Nama Produk',
                'Kategori',
                'Stok Saat Ini',
                'Batas Min. Stok',
                'Satuan',
                'Status Stok',
                'Harga Jual',
            ];

            if ($isAdmin) {
                $headers[] = 'Harga Beli';
                $headers[] = 'Total Nilai Modal';
            }

            fputcsv($file, $headers);

            foreach ($products as $idx => $p) {
                $statusLabel = 'Aman';
                if ($p->stok <= 0) {
                    $statusLabel = 'Habis';
                } elseif ($p->stok <= $p->min_stok) {
                    $statusLabel = 'Menipis';
                }

                $row = [
                    $idx + 1,
                    $p->sku,
                    $p->name,
                    $p->category?->name ?? '-',
                    $p->stok,
                    $p->min_stok,
                    $p->satuan,
                    $statusLabel,
                    $p->harga_jual,
                ];

                if ($isAdmin) {
                    $row[] = $p->harga_beli;
                    $row[] = $p->stok * $p->harga_beli;
                }

                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, [
            'Content-Type' => 'text/csv; charset=UTF-8',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
            'Cache-Control' => 'no-store, no-cache',
        ]);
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
