<?php

namespace App\Services;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Str;

class ProductService
{
    public function __construct(
        protected PriceChangeService $priceChangeService,
    ) {}
    public function getAll($search = null, $categoryId = null, ?string $stockStatus = null)
    {
        $query = Product::with('category');

        if ($search) {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%")
                    ->orWhereHas('category', function ($qCategory) use ($search) {
                        $qCategory->where('name', 'like', "%{$search}%");
                    });
            });
        }

        if ($categoryId) {
            $query->where('category_id', $categoryId);
        }

        if ($stockStatus === 'all_low') {
            $query->whereColumn('stok', '<=', 'min_stok');
        } elseif ($stockStatus === 'low') {
            $query->whereColumn('stok', '<=', 'min_stok')->where('stok', '>', 0);
        } elseif ($stockStatus === 'out') {
            $query->where('stok', '<=', 0);
        } elseif ($stockStatus === 'safe') {
            $query->whereColumn('stok', '>', 'min_stok');
        }

        return $query->latest()->paginate(15);
    }

    public function generateSku(int $categoryId): string
    {
        $category = Category::find($categoryId);
        if (!$category) {
            return 'PRD-' . strtoupper(Str::random(6));
        }

        $prefix = $this->getCategoryPrefix($category);

        $existingSkus = Product::where('sku', 'like', "{$prefix}-%")->pluck('sku');

        $maxNum = 0;
        foreach ($existingSkus as $sku) {
            if (preg_match('/^' . preg_quote($prefix, '/') . '-(\d+)$/i', $sku, $matches)) {
                $num = (int) $matches[1];
                if ($num > $maxNum) {
                    $maxNum = $num;
                }
            }
        }

        $nextNum = $maxNum + 1;
        $candidateSku = sprintf('%s-%03d', $prefix, $nextNum);

        while (Product::where('sku', $candidateSku)->exists()) {
            $nextNum++;
            $candidateSku = sprintf('%s-%03d', $prefix, $nextNum);
        }

        return $candidateSku;
    }

    public function getCategoryPrefix(Category $category): string
    {
        // 1. Cek produk eksisting dalam kategori ini
        $existingProduct = Product::where('category_id', $category->id)
            ->where('sku', 'like', '%-%')
            ->first();

        if ($existingProduct && preg_match('/^([A-Z0-9]+)-\d+$/i', $existingProduct->sku, $matches)) {
            return strtoupper($matches[1]);
        }

        // 2. Pemetaan singkatan kategori umum
        $name = trim($category->name);
        $map = [
            'Makanan' => 'MKN',
            'Minuman' => 'MNM',
            'Kebersihan' => 'KBR',
            'Sembako' => 'SMB',
            'Alat Tulis' => 'ATK',
            'Elektronik' => 'ELK',
            'Pakaian' => 'PKN',
            'Obat' => 'OBT',
            'Kosmetik' => 'KSM',
            'Aksesoris' => 'AKS',
        ];

        foreach ($map as $key => $code) {
            if (strcasecmp($name, $key) === 0) {
                return $code;
            }
        }

        // 3. Fallback jika nama kategori multi-kata
        $words = preg_split('/\s+/', $name);
        if (count($words) >= 3) {
            return strtoupper(substr($words[0], 0, 1) . substr($words[1], 0, 1) . substr($words[2], 0, 1));
        } elseif (count($words) === 2) {
            if (strcasecmp($words[0], 'Alat') === 0 && strcasecmp($words[1], 'Tulis') === 0) {
                return 'ATK';
            }
            return strtoupper(substr($words[0], 0, 2) . substr($words[1], 0, 1));
        }

        // 4. Jika 1 kata, ambil 3 konsonan pertama
        $consonants = preg_replace('/[aeiou\s]/i', '', $name);
        if (strlen($consonants) >= 3) {
            return strtoupper(substr($consonants, 0, 3));
        }

        // 5. Fallback 3 huruf pertama alfanumerik
        $clean = preg_replace('/[^A-Za-z0-9]/', '', $name);
        if (strlen($clean) >= 3) {
            return strtoupper(substr($clean, 0, 3));
        }

        return str_pad(strtoupper($clean), 3, 'X');
    }

    public function store(array $data): Product
    {
        if (empty($data['sku']) && !empty($data['category_id'])) {
            $data['sku'] = $this->generateSku((int) $data['category_id']);
        }

        return Product::create($data);
    }

    public function update(Product $product, array $data): Product
    {
        // Detect harga_beli change before updating
        $oldHargaBeli = (float) $product->harga_beli;

        $product->update($data);

        // Log price change if harga_beli actually changed
        if (isset($data['harga_beli'])) {
            $newHargaBeli = (float) $data['harga_beli'];
            $this->priceChangeService->record($product, $oldHargaBeli, $newHargaBeli, 'manual_edit');
        }

        return $product;
    }

    public function delete(Product $product): bool
    {
        if ($product->saleItems()->exists() || $product->purchaseItems()->exists() || $product->stockMovements()->exists()) {
            throw new \RuntimeException('Produk tidak dapat dihapus karena memiliki riwayat transaksi.');
        }

        return $product->delete();
    }

    public function getLowStock()
    {
        return Product::whereColumn('stok', '<=', 'min_stok')
            ->where('is_active', true)
            ->with('category')
            ->get();
    }

    public function getLowStockCount(): int
    {
        return Product::whereColumn('stok', '<=', 'min_stok')
            ->where('is_active', true)
            ->count();
    }

    public function searchForPos(string $search)
    {
        return Product::where('is_active', true)
            ->where('stok', '>', 0)
            ->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('sku', 'like', "%{$search}%");
            })
            ->limit(10)
            ->get();
    }
}
