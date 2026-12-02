<?php

namespace App\Http\Controllers;

use App\Http\Requests\ProductDiscountRequest;
use App\Models\Product;
use App\Models\ProductDiscount;
use App\Services\ActivityLogger;
use App\Services\CategoryService;
use App\Services\ProductDiscountService;
use Illuminate\Http\Request;

class ProductDiscountController extends Controller
{
    public function __construct(
        protected ProductDiscountService $discountService,
        protected CategoryService $categoryService,
    ) {}

    public function index(Request $request)
    {
        $search = $request->query('search');
        $categoryId = $request->filled('category_id') ? (int) $request->query('category_id') : null;
        $status = $request->query('status');

        $discounts = $this->discountService->getPaginated($search, $categoryId, $status);
        $categories = $this->categoryService->getActive();
        $summary = $this->discountService->getSummary();

        if ($request->ajax()) {
            return view('product-discounts._table', compact('discounts'));
        }

        return view('product-discounts.index', compact('discounts', 'categories', 'summary', 'search', 'categoryId', 'status'));
    }

    public function create(Request $request)
    {
        $categories = $this->categoryService->getActive();
        $products = Product::with(['category', 'discount'])
            ->where('is_active', true)
            ->orderBy('name')
            ->get();

        $preselectedProductId = $request->integer('product_id') ?: null;

        return view('product-discounts.create', compact('categories', 'products', 'preselectedProductId'));
    }

    public function store(ProductDiscountRequest $request)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', true);

        $count = $this->discountService->assignProducts($validated['product_ids'], $validated);

        $label = $validated['type'] === 'percent'
            ? rtrim(rtrim(number_format((float) $validated['value'], 2, '.', ''), '0'), '.').'%'
            : 'Rp '.number_format((float) $validated['value'], 0, ',', '.');

        app(ActivityLogger::class)->log(
            'discount.assign',
            "Menetapkan diskon {$label} pada {$count} produk."
        );

        return redirect()->route('product-discounts.index')
            ->with('success', "Diskon berhasil ditetapkan untuk {$count} produk.");
    }

    public function edit(ProductDiscount $productDiscount)
    {
        $productDiscount->load('product.category');

        return view('product-discounts.edit', compact('productDiscount'));
    }

    public function update(ProductDiscountRequest $request, ProductDiscount $productDiscount)
    {
        $validated = $request->validated();
        $validated['is_active'] = $request->boolean('is_active', false);

        $updated = $this->discountService->updateDiscount($productDiscount, $validated);

        app(ActivityLogger::class)->log(
            'discount.update',
            'Memperbarui diskon produk "'.($updated->product->name ?? '-').'" ('.$updated->formattedBadge().').'
        );

        return redirect()->route('product-discounts.index')
            ->with('success', 'Pengaturan diskon produk berhasil diperbarui.');
    }

    public function toggleActive(ProductDiscount $productDiscount)
    {
        $productDiscount->load('product');
        $updated = $this->discountService->toggleActive($productDiscount);
        $statusText = $updated->is_active ? 'diaktifkan' : 'dinonaktifkan';

        app(ActivityLogger::class)->log(
            'discount.toggle_active',
            'Diskon produk "'.($updated->product->name ?? '-').'" '.$statusText.'.'
        );

        return redirect()->route('product-discounts.index')
            ->with('success', 'Diskon produk '.($updated->product->name ?? '').' berhasil '.$statusText.'.');
    }

    public function destroy(ProductDiscount $productDiscount)
    {
        $productName = $productDiscount->product->name ?? 'Produk';
        $this->discountService->deleteDiscount($productDiscount);

        app(ActivityLogger::class)->log(
            'discount.delete',
            'Menghapus diskon produk "'.$productName.'".'
        );

        return redirect()->route('product-discounts.index')
            ->with('success', "Diskon untuk produk {$productName} berhasil dihapus.");
    }
}
