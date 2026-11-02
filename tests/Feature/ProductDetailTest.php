<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductDetailTest extends TestCase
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

    public function test_user_can_view_product_detail_with_back_button()
    {
        $admin = $this->createAdmin();
        $cat = Category::create(['name' => 'Elektronik', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Mouse Wireless Ergonomic',
            'sku' => 'ELK-001',
            'harga_beli' => 75000,
            'harga_jual' => 125000,
            'stok' => 20,
            'satuan' => 'unit',
            'min_stok' => 5,
            'deskripsi' => 'Mouse nirkabel dengan desain nyaman.',
            'is_active' => true,
        ]);

        $response = $this->actingAs($admin)->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee('Mouse Wireless Ergonomic');
        $response->assertSee(route('products.index'));
        $response->assertSee('Kembali ke Produk');
        $response->assertSee('ELK-001');
        $response->assertSee('Elektronik');
        $response->assertSee('Rp 75.000');
        $response->assertSee('Rp 125.000');
        $response->assertSee('Rp 50.000'); // Margin
        $response->assertSee('Riwayat Pergerakan Stok');
    }

    public function test_product_detail_stock_movements_are_paginated()
    {
        $admin = $this->createAdmin();
        $cat = Category::create(['name' => 'Makanan', 'is_active' => true]);

        $product = Product::create([
            'category_id' => $cat->id,
            'name' => 'Biskuit Cokelat',
            'sku' => 'MKN-001',
            'harga_beli' => 5000,
            'harga_jual' => 8000,
            'stok' => 100,
            'satuan' => 'bungkus',
            'min_stok' => 10,
            'is_active' => true,
        ]);

        // Create 15 stock movements
        for ($i = 1; $i <= 15; $i++) {
            StockMovement::create([
                'product_id' => $product->id,
                'type' => 'in',
                'qty' => 5,
                'stok_sebelum' => $i * 5,
                'stok_sesudah' => ($i + 1) * 5,
                'keterangan' => "Batch restock #{$i}",
                'user_id' => $admin->id,
                'created_at' => now()->subMinutes(16 - $i),
            ]);
        }

        // Default pagination is 10 per page
        $response = $this->actingAs($admin)->get(route('products.show', $product));

        $response->assertOk();
        $response->assertSee('Total 15 Mutasi');
        $response->assertSee('Menampilkan');
        $response->assertSee('Batch restock #15');
        // Pagination link should be present
        $response->assertSee('page=2');

        // Page 2 request
        $responsePage2 = $this->actingAs($admin)->get(route('products.show', ['product' => $product, 'page' => 2]));
        $responsePage2->assertOk();
        $responsePage2->assertSee('Batch restock #1');
    }
}
