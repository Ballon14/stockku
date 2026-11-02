<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductLowStockTest extends TestCase
{
    use RefreshDatabase;

    private function createAdmin(): User
    {
        Role::findOrCreate('admin');

        $user = User::create([
            'name' => 'Admin Test',
            'email' => 'admin-test-'.uniqid().'@stockku.com',
            'password' => 'password',
            'email_verified_at' => now(),
        ]);
        $user->assignRole('admin');

        return $user;
    }

    public function test_products_list_highlights_low_stock_and_out_of_stock_items()
    {
        $admin = $this->createAdmin();
        $cat = Category::create(['name' => 'Kebutuhan Harian', 'is_active' => true]);

        // 1. Safe product (stok > min_stok)
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Sabun Mandi Wangi',
            'sku' => 'KBH-001',
            'harga_beli' => 3000,
            'harga_jual' => 5000,
            'stok' => 50,
            'min_stok' => 10,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);

        // 2. Low stock product (0 < stok <= min_stok)
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Pasta Gigi Herbal',
            'sku' => 'KBH-002',
            'harga_beli' => 8000,
            'harga_jual' => 12000,
            'stok' => 4,
            'min_stok' => 10,
            'satuan' => 'tube',
            'is_active' => true,
        ]);

        // 3. Out of stock product (stok <= 0)
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Shampoo Botol Anti Dandruff',
            'sku' => 'KBH-003',
            'harga_beli' => 15000,
            'harga_jual' => 22000,
            'stok' => 0,
            'min_stok' => 5,
            'satuan' => 'botol',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('products.index'));

        $response->assertOk();
        // Check highlight badges
        $response->assertSee('Stok Menipis');
        $response->assertSee('Stok Habis');
        $response->assertSee('Perhatian: Ada 2 produk dengan stok mencapai batas minimum / habis');

        // Check batas min label
        $response->assertSee('Batas Min: 10');
        $response->assertSee('Batas Min: 5');
    }

    public function test_can_filter_products_by_stock_status()
    {
        $admin = $this->createAdmin();
        $cat = Category::create(['name' => 'Minuman', 'is_active' => true]);

        // Safe
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Kopi Latte',
            'sku' => 'MNM-001',
            'harga_beli' => 10000,
            'harga_jual' => 15000,
            'stok' => 30,
            'min_stok' => 5,
            'satuan' => 'cup',
            'is_active' => true,
        ]);

        // Low
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Teh Tarik',
            'sku' => 'MNM-002',
            'harga_beli' => 7000,
            'harga_jual' => 10000,
            'stok' => 3,
            'min_stok' => 5,
            'satuan' => 'cup',
            'is_active' => true,
        ]);

        // Out
        Product::create([
            'category_id' => $cat->id,
            'name' => 'Matcha Frappe',
            'sku' => 'MNM-003',
            'harga_beli' => 12000,
            'harga_jual' => 18000,
            'stok' => 0,
            'min_stok' => 5,
            'satuan' => 'cup',
            'is_active' => true,
        ]);

        // Filter: all_low
        $responseLow = $this->actingAs($admin)->get(route('products.index', ['stock_status' => 'all_low']));
        $responseLow->assertOk();
        $responseLow->assertSee('Teh Tarik');
        $responseLow->assertSee('Matcha Frappe');
        $responseLow->assertDontSee('Kopi Latte');

        // Filter: out
        $responseOut = $this->actingAs($admin)->get(route('products.index', ['stock_status' => 'out']));
        $responseOut->assertOk();
        $responseOut->assertSee('Matcha Frappe');
        $responseOut->assertDontSee('Teh Tarik');
        $responseOut->assertDontSee('Kopi Latte');

        // Filter: safe
        $responseSafe = $this->actingAs($admin)->get(route('products.index', ['stock_status' => 'safe']));
        $responseSafe->assertOk();
        $responseSafe->assertSee('Kopi Latte');
        $responseSafe->assertDontSee('Teh Tarik');
        $responseSafe->assertDontSee('Matcha Frappe');
    }
}
