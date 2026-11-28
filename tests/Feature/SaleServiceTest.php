<?php

namespace Tests\Feature;

use App\Models\Category;
use App\Models\Product;
use App\Models\StockMovement;
use App\Models\User;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class SaleServiceTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(int $stok = 10, float $hargaJual = 5000, string $name = 'Produk Tes'): Product
    {
        $category = Category::create(['name' => 'Kategori Tes', 'slug' => 'kategori-'.uniqid()]);

        return Product::create([
            'category_id' => $category->id,
            'name' => $name,
            'sku' => 'TES-'.uniqid(),
            'harga_beli' => 3000,
            'harga_jual' => $hargaJual,
            'stok' => $stok,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);
    }

    private function actingAsUser(): User
    {
        $user = User::create([
            'name' => 'Kasir Tes',
            'email' => 'kasir-tes@stockku.com',
            'password' => 'password',
        ]);

        $this->actingAs($user);

        return $user;
    }

    public function test_create_sale_decrements_stock_and_creates_movement(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 10, hargaJual: 5000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 3, 'diskon' => 0]],
            1000,
            20000,
            'catatan tes'
        );

        $this->assertDatabaseHas('sales', [
            'id' => $sale->id,
            'subtotal' => 15000,
            'diskon' => 1000,
            'grand_total' => 14000,
            'bayar' => 20000,
            'kembalian' => 6000,
            'status' => 'completed',
        ]);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product->id,
            'qty' => 3,
            'returned_qty' => 0,
        ]);
        $this->assertSame(7, $product->fresh()->stok);
        $this->assertDatabaseHas('stock_movements', [
            'product_id' => $product->id,
            'type' => 'out',
            'qty' => 3,
            'stok_sebelum' => 10,
            'stok_sesudah' => 7,
        ]);
        $this->assertCount(1, StockMovement::all());
    }

    public function test_oversell_is_rejected_and_stock_unchanged(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 2);

        try {
            app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 5, 'diskon' => 0]], 0, 100000);
            $this->fail('ValidationException seharusnya dilempar.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('items', $e->errors());
        }

        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(2, $product->fresh()->stok);
    }

    public function test_sale_rejected_when_inactive_product(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 5);
        $product->update(['is_active' => false]);

        $this->expectException(ValidationException::class);

        app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 100000);
    }

    public function test_diskon_is_clamped_to_subtotal(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(hargaJual: 5000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 2, 'diskon' => 0]],
            50000,
            0
        );

        $this->assertSame(0.0, (float) $sale->grand_total);
        $this->assertSame(0.0, (float) $sale->kembalian);
        $this->assertSame(10000.0, (float) $sale->diskon);
    }

    public function test_payment_less_than_total_is_rejected(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(hargaJual: 5000);

        try {
            app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 2, 'diskon' => 0]], 0, 5000);
            $this->fail('ValidationException seharusnya dilempar.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('bayar', $e->errors());
        }

        $this->assertDatabaseCount('sales', 0);
        $this->assertSame(10, $product->fresh()->stok);
    }

    public function test_empty_cart_is_rejected(): void
    {
        $this->actingAsUser();
        $this->expectException(ValidationException::class);

        app(SaleService::class)->createSale([], 0, 100000);
    }

    public function test_invoice_number_has_unique_format(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 100);

        $sale1 = app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 100000);
        $sale2 = app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 100000);

        $this->assertNotSame($sale1->invoice_number, $sale2->invoice_number);
        $this->assertStringStartsWith('INV-'.now()->format('Ymd'), $sale1->invoice_number);
        $this->assertStringStartsWith('INV-'.now()->format('Ymd'), $sale2->invoice_number);
    }

    public function test_item_diskon_cannot_make_item_subtotal_negative(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(hargaJual: 5000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 1, 'diskon' => 999999]],
            0,
            100000
        );

        $this->assertSame(0.0, (float) $sale->grand_total);
        $this->assertDatabaseHas('sale_items', ['sale_id' => $sale->id, 'subtotal' => 0]);
    }

    public function test_sale_item_snapshots_harga_beli_at_time_of_sale(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 10, hargaJual: 5000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 2, 'diskon' => 0]],
            0,
            20000
        );

        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'harga_beli' => 3000,
        ]);

        $product->update(['harga_beli' => 9999]);

        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'harga_beli' => 3000,
        ]);
    }

    public function test_sale_catatan_is_saved_and_displayed_in_detail_and_receipt(): void
    {
        $user = $this->actingAsUser();
        Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        $user->assignRole('kasir');

        $product = $this->makeProduct(stok: 10, hargaJual: 10000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]],
            0,
            10000,
            'Pesanan meja 12 bungkus terpisah'
        );

        $this->assertDatabaseHas('sales', [
            'id' => $sale->id,
            'catatan' => 'Pesanan meja 12 bungkus terpisah',
        ]);

        // Detail Transaksi
        $detailResponse = $this->actingAs($user)->get(route('sales.show', $sale));
        $detailResponse->assertOk();
        $detailResponse->assertSee('Catatan Transaksi');
        $detailResponse->assertSee('Pesanan meja 12 bungkus terpisah');

        // Nota / Struk
        $receiptResponse = $this->actingAs($user)->get(route('sales.receipt', $sale));
        $receiptResponse->assertOk();
        $receiptResponse->assertSee('Catatan:');
        $receiptResponse->assertSee('Pesanan meja 12 bungkus terpisah');
    }

    public function test_empty_catatan_is_stored_as_null(): void
    {
        $this->actingAsUser();
        $product = $this->makeProduct(stok: 5, hargaJual: 5000);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]],
            0,
            10000,
            '   '
        );

        $this->assertNull($sale->fresh()->catatan);
    }

    public function test_create_sale_with_item_discount_caps_at_item_gross_and_renders_on_receipt(): void
    {
        Role::firstOrCreate(['name' => 'kasir']);
        $user = $this->actingAsUser();
        $user->assignRole('kasir');

        $product1 = $this->makeProduct(stok: 5, hargaJual: 5000, name: 'Produk Diskon');
        $product2 = $this->makeProduct(stok: 5, hargaJual: 4000, name: 'Produk Overdiskon');

        $sale = app(SaleService::class)->createSale(
            [
                ['product_id' => $product1->id, 'qty' => 2, 'diskon' => 1500], // gross 10000 -> sub 8500
                ['product_id' => $product2->id, 'qty' => 1, 'diskon' => 9999], // gross 4000 -> capped 4000 -> sub 0
            ],
            0,
            10000
        );

        $this->assertDatabaseHas('sales', [
            'id' => $sale->id,
            'subtotal' => 8500,
            'grand_total' => 8500,
            'kembalian' => 1500,
        ]);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product1->id,
            'diskon' => 1500,
            'subtotal' => 8500,
        ]);
        $this->assertDatabaseHas('sale_items', [
            'sale_id' => $sale->id,
            'product_id' => $product2->id,
            'diskon' => 4000,
            'subtotal' => 0,
        ]);

        $receiptResponse = $this->actingAs($user)->get(route('sales.receipt', $sale));
        $receiptResponse->assertOk();
        $receiptResponse->assertSee('Diskon Item: -Rp 1.500');
        $receiptResponse->assertSee('Diskon Item: -Rp 4.000');
    }
}
