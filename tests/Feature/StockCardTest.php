<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\StockService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class StockCardTest extends TestCase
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

    private function createEmployeeUser(): User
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

    private function createCategoryAndProduct(string $catName, string $prodName, int $stok = 10): array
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
            'harga_beli' => 2000,
            'harga_jual' => 3500,
            'stok' => $stok,
            'min_stok' => 5,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);

        return [$category, $product];
    }

    public function test_admin_can_view_stock_card_page(): void
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('stock.index'))
            ->assertOk()
            ->assertSee('Kartu Stok')
            ->assertSee('Export PDF')
            ->assertSee('Export CSV')
            ->assertSee('Semua Kategori');
    }

    public function test_unauthorized_user_cannot_view_stock_card(): void
    {
        $user = $this->createEmployeeUser();

        $this->actingAs($user)
            ->get(route('stock.index'))
            ->assertForbidden();
    }

    public function test_stock_card_filters_by_category(): void
    {
        $admin = $this->createAdminUser();
        [$cat1, $prod1] = $this->createCategoryAndProduct('Minuman Ringan', 'Teh Botol', 10);
        [$cat2, $prod2] = $this->createCategoryAndProduct('Makanan Ringan', 'Keripik Tempe', 5);

        app(StockService::class)->recordMovement($prod1, 'in', 5, null, null, 'Stok awal teh botol');
        app(StockService::class)->recordMovement($prod2, 'in', 3, null, null, 'Stok awal keripik tempe');

        $response = $this->actingAs($admin)
            ->get(route('stock.index', ['category_id' => $cat1->id]));

        $response->assertOk();
        $response->assertSee('Minuman Ringan');
        $response->assertSeeText('Stok awal teh botol');
        $response->assertDontSeeText('Stok awal keripik tempe');
    }

    public function test_stock_card_filters_by_product(): void
    {
        $admin = $this->createAdminUser();
        [$cat, $prod1] = $this->createCategoryAndProduct('Kategori A', 'Barang Satu', 10);
        [$cat, $prod2] = $this->createCategoryAndProduct('Kategori A', 'Barang Dua', 10);

        app(StockService::class)->recordMovement($prod1, 'in', 5, null, null, 'Masuk Barang Satu');
        app(StockService::class)->recordMovement($prod2, 'in', 2, null, null, 'Masuk Barang Dua');

        $response = $this->actingAs($admin)
            ->get(route('stock.index', ['product_id' => $prod1->id]));

        $response->assertOk();
        $response->assertSee('Barang Satu');
        $response->assertSee('Koreksi Stok Fisik');
        $response->assertDontSee('Masuk Barang Dua');
    }

    public function test_stock_card_filters_by_type(): void
    {
        $admin = $this->createAdminUser();
        [$cat, $prod] = $this->createCategoryAndProduct('Sembako', 'Beras Ramos', 20);

        app(StockService::class)->recordMovement($prod, 'in', 10, null, null, 'Barang Masuk Supplier');
        app(StockService::class)->recordMovement($prod, 'out', 4, null, null, 'Penjualan Kasir');

        $response = $this->actingAs($admin)
            ->get(route('stock.index', ['product_id' => $prod->id, 'type' => 'in']));

        $response->assertOk();
        $response->assertSee('Barang Masuk Supplier');
        $response->assertDontSee('Penjualan Kasir');
    }

    public function test_stock_card_export_pdf_returns_download_response(): void
    {
        $admin = $this->createAdminUser();
        [$cat, $prod] = $this->createCategoryAndProduct('Elektronik', 'Kabel USB', 50);

        app(StockService::class)->recordMovement($prod, 'in', 15, null, null, 'Masuk Gudang');

        $response = $this->actingAs($admin)
            ->get(route('stock.export.pdf', [
                'category_id' => $cat->id,
                'product_id' => $prod->id,
            ]));

        $response->assertOk();
        $this->assertStringContainsString('application/pdf', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.pdf', $response->headers->get('Content-Disposition'));
    }

    public function test_stock_card_export_csv_returns_streamed_response(): void
    {
        $admin = $this->createAdminUser();
        [$cat, $prod] = $this->createCategoryAndProduct('Bahan Pokok', 'Gula Pasir 1kg', 30);

        app(StockService::class)->recordMovement($prod, 'in', 10, null, null, 'Restock Gula');

        $response = $this->actingAs($admin)
            ->get(route('stock.export.csv', [
                'category_id' => $cat->id,
            ]));

        $response->assertOk();
        $this->assertStringContainsString('text/csv', $response->headers->get('Content-Type'));
        $this->assertStringContainsString('.csv', $response->headers->get('Content-Disposition'));

        $content = $response->streamedContent();
        $this->assertStringContainsString('Kode SKU', $content);
        $this->assertStringContainsString('Gula Pasir 1kg', $content);
        $this->assertStringContainsString('Restock Gula', $content);
    }
}
