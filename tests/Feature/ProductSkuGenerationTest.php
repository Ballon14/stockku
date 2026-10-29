<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use App\Services\ProductService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductSkuGenerationTest extends TestCase
{
    use RefreshDatabase;

    protected function adminUser(): User
    {
        $role = Role::findOrCreate('admin');
        $user = User::create([
            'name' => 'Admin User',
            'email' => 'admin-sku@example.com',
            'password' => bcrypt('password'),
            'is_active' => true,
        ]);
        $user->assignRole($role);

        return $user;
    }

    public function test_generate_sku_uses_standard_category_prefix_and_increments(): void
    {
        $category = Category::create([
            'name' => 'Makanan',
            'slug' => 'makanan',
            'is_active' => true,
        ]);

        $service = app(ProductService::class);

        // First SKU for Makanan
        $sku1 = $service->generateSku($category->id);
        $this->assertSame('MKN-001', $sku1);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Indomie Goreng',
            'sku' => $sku1,
            'harga_beli' => 2500,
            'harga_jual' => 3500,
            'stok' => 10,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);

        // Second SKU for Makanan should increment
        $sku2 = $service->generateSku($category->id);
        $this->assertSame('MKN-002', $sku2);
    }

    public function test_generate_sku_detects_existing_sku_pattern_in_category(): void
    {
        $category = Category::create([
            'name' => 'Custom Category',
            'slug' => 'custom-cat',
            'is_active' => true,
        ]);

        Product::create([
            'category_id' => $category->id,
            'name' => 'Custom Item 1',
            'sku' => 'CST-005',
            'harga_beli' => 1000,
            'harga_jual' => 2000,
            'stok' => 5,
            'min_stok' => 1,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);

        $service = app(ProductService::class);
        $nextSku = $service->generateSku($category->id);

        $this->assertSame('CST-006', $nextSku);
    }

    public function test_generate_sku_endpoint_returns_json(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin);

        $category = Category::create([
            'name' => 'Minuman',
            'slug' => 'minuman',
            'is_active' => true,
        ]);

        $response = $this->get(route('products.generate-sku', ['category_id' => $category->id]));

        $response->assertOk();
        $response->assertJson(['sku' => 'MNM-001']);
    }

    public function test_product_store_automatically_generates_sku_if_empty(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin);

        $category = Category::create([
            'name' => 'Kebersihan',
            'slug' => 'kebersihan',
            'is_active' => true,
        ]);

        $response = $this->post(route('products.store'), [
            'category_id' => $category->id,
            'name' => 'Sabun Mandi',
            'sku' => '', // Empty SKU, should be generated automatically
            'harga_beli' => 3000,
            'harga_jual' => 4500,
            'stok' => 20,
            'min_stok' => 5,
            'satuan' => 'pcs',
        ]);

        $response->assertRedirect(route('products.index'));
        $this->assertDatabaseHas('products', [
            'name' => 'Sabun Mandi',
            'sku' => 'KBR-001',
        ]);
    }

    public function test_product_create_page_loads_with_category_skus(): void
    {
        $admin = $this->adminUser();
        $this->actingAs($admin);

        Category::create([
            'name' => 'Sembako',
            'slug' => 'sembako',
            'is_active' => true,
        ]);

        $response = $this->get(route('products.create'));

        $response->assertOk();
        $response->assertSee('SMB-001');
    }
}
