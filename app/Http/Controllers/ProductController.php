<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductRequest;
use App\Models\Product;
use App\Services\ActivityLogger;
use App\Services\CategoryService;
use App\Services\ProductService;
use App\Services\StockService;

class ProductController extends Controller
{
    public function __construct(
        protected ProductService $productService,
        protected CategoryService $categoryService,
        protected StockService $stockService,
    ) {}

    public function index()
    {
        $search = request('search');
        $categoryId = request('category_id');
        $stockStatus = request('stock_status');
        $products = $this->productService->getAll($search, $categoryId, $stockStatus);
        $categories = $this->categoryService->getActive();
        $lowStockCount = $this->productService->getLowStockCount();

        if (request()->ajax()) {
            return view('products._table', compact('products'));
        }

        return view('products.index', compact('products', 'categories', 'search', 'categoryId', 'stockStatus', 'lowStockCount'));
    }

    public function create()
    {
        $categories = $this->categoryService->getActive();
        $categorySkus = [];
        foreach ($categories as $cat) {
            $categorySkus[$cat->id] = $this->productService->generateSku($cat->id);
        }

        return view('products.create', compact('categories', 'categorySkus'));
    }

    public function generateSku(\Illuminate\Http\Request $request)
    {
        $categoryId = (int) $request->query('category_id');
        if (!$categoryId) {
            return response()->json(['sku' => '']);
        }

        $sku = $this->productService->generateSku($categoryId);

        return response()->json(['sku' => $sku]);
    }

    public function store(ProductRequest $request)
    {
        $product = $this->productService->store($request->validated());
        app(ActivityLogger::class)->log('product.create', 'Produk "'.$product->name.'" (SKU: '.$product->sku.') ditambahkan.');

        return redirect()->route('products.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(Product $product)
    {
        $product->load('category');
        $perPage = request()->integer('per_page', 10);
        if ($perPage < 5 || $perPage > 50) {
            $perPage = 10;
        }
        $stockMovements = $this->stockService->getMovements($product->id, null, null, $perPage);

        return view('products.show', compact('product', 'stockMovements'));
    }

    public function edit(Product $product)
    {
        $categories = $this->categoryService->getActive();

        return view('products.edit', compact('product', 'categories'));
    }

    public function update(ProductRequest $request, Product $product)
    {
        $this->productService->update($product, $request->validated());
        app(ActivityLogger::class)->log('product.update', 'Produk "'.$product->name.'" (SKU: '.$product->sku.') diperbarui.');

        return redirect()->route('products.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(Product $product)
    {
        try {
            $this->productService->delete($product);
        } catch (\RuntimeException $e) {
            return redirect()->route('products.index')->with('error', $e->getMessage());
        }
        app(ActivityLogger::class)->log('product.delete', 'Produk "'.$product->name.'" (SKU: '.$product->sku.') dihapus.');

        return redirect()->route('products.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function exportCsv()
    {
        $products = \App\Models\Product::with('category')->get();
        $filename = "produk_" . date('Y-m-d_H-i-s') . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nama Produk', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok', 'Min Stok', 'Satuan'];

        $callback = function() use($products, $columns) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            foreach ($products as $product) {
                $row = [
                    $product->name,
                    $product->category->name ?? '',
                    $product->harga_beli,
                    $product->harga_jual,
                    $product->stok,
                    $product->min_stok,
                    $product->satuan
                ];
                fputcsv($file, $row);
            }

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }

    public function importCsv(\Illuminate\Http\Request $request)
    {
        $request->validate([
            'file' => 'required|mimes:csv,txt|max:2048'
        ]);

        $file = $request->file('file');
        $handle = fopen($file->path(), 'r');
        $header = fgetcsv($handle); // Read and skip the header

        \Illuminate\Support\Facades\DB::beginTransaction();
        try {
            $importedCount = 0;
            while (($row = fgetcsv($handle)) !== false) {
                $name = trim($row[0] ?? '');
                $catName = trim($row[1] ?? '');
                $hargaBeli = trim($row[2] ?? 0);
                $hargaJual = trim($row[3] ?? 0);
                $stok = trim($row[4] ?? 0);
                $minStok = trim($row[5] ?? 0);
                $satuan = trim($row[6] ?? 'pcs');
                
                if (empty($name) || empty($catName)) continue;

                $category = \App\Models\Category::firstOrCreate(
                    ['name' => $catName],
                    ['slug' => \Illuminate\Support\Str::slug($catName), 'is_active' => true]
                );

                $sku = $this->productService->generateSku($category->id);

                $data = [
                    'category_id' => $category->id,
                    'name' => $name,
                    'sku' => $sku,
                    'harga_beli' => (float)$hargaBeli,
                    'harga_jual' => (float)$hargaJual,
                    'stok' => (int)$stok,
                    'min_stok' => (int)$minStok,
                    'satuan' => $satuan,
                    'is_active' => true,
                ];

                $this->productService->store($data);
                $importedCount++;
            }
            \Illuminate\Support\Facades\DB::commit();
            app(ActivityLogger::class)->log('product.import', "{$importedCount} produk diimpor dari CSV.");
            return redirect()->route('products.index')->with('success', "Berhasil mengimpor {$importedCount} produk.");
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\DB::rollBack();
            return redirect()->route('products.index')->with('error', 'Gagal mengimpor: ' . $e->getMessage());
        } finally {
            fclose($handle);
        }
    }

    public function downloadTemplate(\Illuminate\Http\Request $request)
    {
        $categoryName = $request->query('category', '');
        $filename = "template_produk" . ($categoryName ? "_" . \Illuminate\Support\Str::slug($categoryName) : "") . ".csv";

        $headers = [
            "Content-type"        => "text/csv",
            "Content-Disposition" => "attachment; filename=$filename",
            "Pragma"              => "no-cache",
            "Cache-Control"       => "must-revalidate, post-check=0, pre-check=0",
            "Expires"             => "0"
        ];

        $columns = ['Nama Produk', 'Kategori', 'Harga Beli', 'Harga Jual', 'Stok', 'Min Stok', 'Satuan'];

        $callback = function() use($columns, $categoryName) {
            $file = fopen('php://output', 'w');
            fputcsv($file, $columns);

            $sampleRow = [
                'Contoh Produk (Hapus Baris Ini)',
                $categoryName ?: 'Nama Kategori',
                '10000',
                '15000',
                '50',
                '10',
                'pcs'
            ];
            fputcsv($file, $sampleRow);

            fclose($file);
        };

        return response()->stream($callback, 200, $headers);
    }
}
