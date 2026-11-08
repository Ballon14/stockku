<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockMonitorTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'karyawan', 'guard_name' => 'web']);
        \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
    }

    private function createAdminUser(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('admin');

        return $user;
    }

    private function createKasirUser(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('kasir');
        Employee::create([
            'user_id' => $user->id,
            'nama' => 'Kasir Test',
            'jabatan' => 'Kasir',
            'no_kontak' => '08123456788',
            'tanggal_masuk' => '2024-01-01',
            'is_active' => true,
        ]);

        return $user;
    }

    private function createKaryawanUser(): User
    {
        $user = User::factory()->create(['is_active' => true]);
        $user->assignRole('karyawan');
        Employee::create([
            'user_id' => $user->id,
            'nama' => 'Staff Test',
            'jabatan' => 'Staff',
            'no_kontak' => '08123456789',
            'tanggal_masuk' => '2024-01-01',
            'is_active' => true,
        ]);

        return $user;
    }

    private function createCategoryAndProduct(string $catName, string $prodName, int $stok = 10, int $minStok = 5, float $hargaBeli = 2000, float $hargaJual = 3500): array
    {
        $category = Category::create([
            'name' => $catName,
            'slug' => \Illuminate\Support\Str::slug($catName).'-'.uniqid(),
            'is_active' => true,
        ]);

        $product = Product::create([
            'category_id' => $category->id,
            'name' => $prodName,
            'sku' => 'SKU-'.uniqid(),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'stok' => $stok,
            'min_stok' => $minStok,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);

        return [$category, $product];
    }

    public function test_admin_can_view_stock_monitor_page(): void
    {
        $admin = $this->createAdminUser();
        [$category, $product] = $this->createCategoryAndProduct('Makanan', 'Biskuit Roma', 25, 5, 5000, 7000);

        $response = $this->actingAs($admin)->get(route('stock.monitor'));

        $response->assertOk()
            ->assertSee('Pantau Stok Produk')
            ->assertSee('Export PDF')
            ->assertSee('Export CSV')
            ->assertSee('Total Nilai Aset')
            ->assertSee('Biskuit Roma')
            ->assertSee($product->sku)
            ->assertSee('Aman');
    }

    public function test_kasir_can_view_stock_monitor_without_cost_price(): void
    {
        $kasir = $this->createKasirUser();
        [$category, $product] = $this->createCategoryAndProduct('Minuman', 'Teh Botol', 10, 3, 2500, 4000);

        $response = $this->actingAs($kasir)->get(route('stock.monitor'));

        $response->assertOk()
            ->assertSee('Pantau Stok Produk')
            ->assertSee('Teh Botol')
            ->assertDontSeeText('Total Nilai Aset')
            ->assertDontSeeText('Harga Beli');
    }

    public function test_unauthorized_user_cannot_view_stock_monitor(): void
    {
        $karyawan = $this->createKaryawanUser();

        $this->actingAs($karyawan)
            ->get(route('stock.monitor'))
            ->assertForbidden();
    }

    public function test_stock_monitor_filters_by_category(): void
    {
        $admin = $this->createAdminUser();
        [$catFood, $prodFood] = $this->createCategoryAndProduct('Makanan Ringan', 'Keripik Singkong', 15);
        [$catDrink, $prodDrink] = $this->createCategoryAndProduct('Minuman Dingin', 'Jus Jeruk Segar', 20);

        $response = $this->actingAs($admin)->get(route('stock.monitor', ['category_id' => $catFood->id]));

        $response->assertOk()
            ->assertSee('Keripik Singkong')
            ->assertDontSee('Jus Jeruk Segar');
    }

    public function test_stock_monitor_filters_by_status(): void
    {
        $admin = $this->createAdminUser();
        [$category, $safeProduct] = $this->createCategoryAndProduct('Sembako', 'Beras Ramos', 50, 10);
        $lowProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Minyak Goreng',
            'sku' => 'SKU-LOW-'.uniqid(),
            'harga_beli' => 14000,
            'harga_jual' => 17000,
            'stok' => 3,
            'min_stok' => 5,
            'satuan' => 'liter',
            'is_active' => true,
        ]);
        $outProduct = Product::create([
            'category_id' => $category->id,
            'name' => 'Gula Pasir',
            'sku' => 'SKU-OUT-'.uniqid(),
            'harga_beli' => 12000,
            'harga_jual' => 15000,
            'stok' => 0,
            'min_stok' => 5,
            'satuan' => 'kg',
            'is_active' => true,
        ]);

        // Filter low stock
        $resLow = $this->actingAs($admin)->get(route('stock.monitor', ['status' => 'low']));
        $resLow->assertOk()
            ->assertSee('Minyak Goreng')
            ->assertDontSee('Beras Ramos')
            ->assertDontSee('Gula Pasir');

        // Filter out of stock
        $resOut = $this->actingAs($admin)->get(route('stock.monitor', ['status' => 'out_of_stock']));
        $resOut->assertOk()
            ->assertSee('Gula Pasir')
            ->assertDontSee('Beras Ramos')
            ->assertDontSee('Minyak Goreng');

        // Filter safe stock
        $resSafe = $this->actingAs($admin)->get(route('stock.monitor', ['status' => 'safe']));
        $resSafe->assertOk()
            ->assertSee('Beras Ramos')
            ->assertDontSee('Minyak Goreng')
            ->assertDontSee('Gula Pasir');
    }

    public function test_stock_monitor_search_by_query(): void
    {
        $admin = $this->createAdminUser();
        [$category, $prod1] = $this->createCategoryAndProduct('Stationery', 'Buku Tulis Sinar Dunia', 10);
        [$category2, $prod2] = $this->createCategoryAndProduct('Stationery', 'Pulpen Faster C600', 10);

        $response = $this->actingAs($admin)->get(route('stock.monitor', ['q' => 'Buku Tulis']));

        $response->assertOk()
            ->assertSee('Buku Tulis Sinar Dunia')
            ->assertDontSee('Pulpen Faster C600');
    }

    public function test_stock_monitor_export_pdf(): void
    {
        $admin = $this->createAdminUser();
        [$category, $product] = $this->createCategoryAndProduct('Elektronik', 'Kabel Data Type-C', 15);

        $response = $this->actingAs($admin)->get(route('stock.monitor.export.pdf'));

        $response->assertOk();
        $this->assertEquals('application/pdf', $response->headers->get('content-type'));
        $this->assertStringContainsString('pantau-stok', $response->headers->get('content-disposition'));

        // Test export=pdf query parameter on monitor route
        $responseQuery = $this->actingAs($admin)->get(route('stock.monitor', ['export' => 'pdf']));
        $responseQuery->assertOk();
        $this->assertEquals('application/pdf', $responseQuery->headers->get('content-type'));
    }

    public function test_stock_monitor_export_csv(): void
    {
        $admin = $this->createAdminUser();
        [$category, $product] = $this->createCategoryAndProduct('Perkakas', 'Obeng Plus Magnet', 7, 2, 8000, 12000);

        $response = $this->actingAs($admin)->get(route('stock.monitor.export.csv'));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('content-type'));
        $this->assertStringContainsString('pantau-stok', $response->headers->get('content-disposition'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Kode SKU', $content);
        $this->assertStringContainsString('Nama Produk', $content);
        $this->assertStringContainsString('Obeng Plus Magnet', $content);
        $this->assertStringContainsString($product->sku, $content);
        $this->assertStringContainsString('Harga Beli', $content); // Admin sees harga beli in CSV

        // Test export=csv query parameter on monitor route
        $responseQuery = $this->actingAs($admin)->get(route('stock.monitor', ['export' => 'csv']));
        $responseQuery->assertOk();
        $this->assertStringContainsString('text/csv', $responseQuery->headers->get('content-type'));
    }
}
