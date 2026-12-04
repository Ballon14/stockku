<?php

namespace Tests\Feature;

use App\Livewire\PosTerminal;
use App\Models\Category;
use App\Models\Product;
use App\Models\ProductDiscount;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Carbon;
use Livewire\Livewire;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ProductDiscountTest extends TestCase
{
    use RefreshDatabase;

    private function createUserWithRole(string $roleName): User
    {
        $role = Role::firstOrCreate(['name' => $roleName]);
        $user = User::create([
            'name' => ucfirst($roleName).' User',
            'email' => $roleName.'-'.uniqid().'@stockku.com',
            'password' => 'password',
        ]);
        $user->assignRole($role);

        return $user;
    }

    private function makeProduct(float $hargaJual = 10000, float $hargaBeli = 6000, ?Category $category = null): Product
    {
        $category ??= Category::create([
            'name' => 'Kategori '.uniqid(),
            'slug' => 'kat-'.uniqid(),
            'is_active' => true,
        ]);

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Produk '.uniqid(),
            'sku' => 'SKU-'.uniqid(),
            'harga_beli' => $hargaBeli,
            'harga_jual' => $hargaJual,
            'stok' => 20,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);
    }

    public function test_admin_can_access_product_discount_pages(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $this->get(route('product-discounts.index'))->assertOk()->assertSee('Diskon Produk');
        $this->get(route('product-discounts.create'))->assertOk()->assertSee('Tetapkan Diskon Produk');
    }

    public function test_non_admin_cannot_access_product_discount_pages(): void
    {
        $kasir = $this->createUserWithRole('kasir');
        $this->actingAs($kasir);

        $this->get(route('product-discounts.index'))->assertForbidden();
        $this->get(route('product-discounts.create'))->assertForbidden();
    }

    public function test_admin_can_assign_discount_to_multiple_products_and_reassign_cleanly(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $p1 = $this->makeProduct(10000);
        $p2 = $this->makeProduct(20000);

        $this->post(route('product-discounts.store'), [
            'product_ids' => [$p1->id, $p2->id],
            'name' => 'Promo Awal Bulan',
            'type' => 'percent',
            'value' => 15,
            'is_active' => '1',
        ])->assertRedirect(route('product-discounts.index'))
          ->assertSessionHas('success');

        $this->assertDatabaseHas('product_discounts', [
            'product_id' => $p1->id,
            'name' => 'Promo Awal Bulan',
            'type' => 'percent',
            'value' => 15,
            'is_active' => true,
        ]);
        $this->assertDatabaseHas('product_discounts', [
            'product_id' => $p2->id,
            'type' => 'percent',
            'value' => 15,
        ]);

        // Reassign p1 with nominal discount should update existing record instead of duplicating
        $this->post(route('product-discounts.store'), [
            'product_ids' => [$p1->id],
            'name' => 'Potongan Langsung',
            'type' => 'nominal',
            'value' => 2500,
            'is_active' => '1',
        ])->assertRedirect(route('product-discounts.index'));

        $this->assertDatabaseCount('product_discounts', 2);
        $this->assertDatabaseHas('product_discounts', [
            'product_id' => $p1->id,
            'name' => 'Potongan Langsung',
            'type' => 'nominal',
            'value' => 2500,
        ]);
    }

    public function test_validation_rejects_invalid_discount_inputs(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);
        $product = $this->makeProduct();

        // Empty product_ids
        $this->post(route('product-discounts.store'), [
            'product_ids' => [],
            'type' => 'percent',
            'value' => 10,
        ])->assertSessionHasErrors('product_ids');

        // Percent > 100
        $this->post(route('product-discounts.store'), [
            'product_ids' => [$product->id],
            'type' => 'percent',
            'value' => 120,
        ])->assertSessionHasErrors('value');

        // Value <= 0
        $this->post(route('product-discounts.store'), [
            'product_ids' => [$product->id],
            'type' => 'nominal',
            'value' => 0,
        ])->assertSessionHasErrors('value');

        // End date before start date
        $this->post(route('product-discounts.store'), [
            'product_ids' => [$product->id],
            'type' => 'nominal',
            'value' => 1000,
            'start_date' => '2026-12-10',
            'end_date' => '2026-12-05',
        ])->assertSessionHasErrors('end_date');
    }

    public function test_admin_can_edit_toggle_and_delete_product_discount(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);
        $product = $this->makeProduct(15000);

        $discount = ProductDiscount::create([
            'product_id' => $product->id,
            'name' => 'Promo Lama',
            'type' => 'percent',
            'value' => 10,
            'is_active' => true,
        ]);

        $this->get(route('product-discounts.edit', $discount))->assertOk()->assertSee($product->name);

        $this->put(route('product-discounts.update', $discount), [
            'name' => 'Promo Baru',
            'type' => 'nominal',
            'value' => 3000,
            'is_active' => '1',
        ])->assertRedirect(route('product-discounts.index'));

        $this->assertDatabaseHas('product_discounts', [
            'id' => $discount->id,
            'name' => 'Promo Baru',
            'type' => 'nominal',
            'value' => 3000,
        ]);

        // Toggle active -> false
        $this->post(route('product-discounts.toggle-active', $discount))
            ->assertRedirect(route('product-discounts.index'));
        $this->assertFalse($discount->fresh()->is_active);

        // Delete
        $this->delete(route('product-discounts.destroy', $discount))
            ->assertRedirect(route('product-discounts.index'));
        $this->assertDatabaseMissing('product_discounts', ['id' => $discount->id]);
    }

    public function test_pos_automatically_applies_active_percent_and_nominal_product_discounts(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $pPercent = $this->makeProduct(10000);
        $pNominal = $this->makeProduct(10000);
        $pExpired = $this->makeProduct(10000);

        ProductDiscount::create([
            'product_id' => $pPercent->id,
            'name' => 'Diskon 20%',
            'type' => 'percent',
            'value' => 20,
            'is_active' => true,
        ]);

        ProductDiscount::create([
            'product_id' => $pNominal->id,
            'name' => 'Hemat 1500',
            'type' => 'nominal',
            'value' => 1500,
            'is_active' => true,
        ]);

        ProductDiscount::create([
            'product_id' => $pExpired->id,
            'name' => 'Promo Lalu',
            'type' => 'percent',
            'value' => 50,
            'end_date' => Carbon::yesterday()->toDateString(),
            'is_active' => true,
        ]);

        $keyPct = 'p_'.$pPercent->id;
        $keyNom = 'p_'.$pNominal->id;
        $keyExp = 'p_'.$pExpired->id;

        $component = Livewire::test(PosTerminal::class)
            ->call('addToCart', $pPercent->id)
            ->assertSet("cart.{$keyPct}.diskon", 2000.0)
            ->assertSet("cart.{$keyPct}.subtotal", 8000.0)
            ->assertSet("cart.{$keyPct}.promo_name", 'Diskon 20%')
            ->call('updateQty', $keyPct, 3) // 3 * 10000 = 30000 -> 20% = 6000
            ->assertSet("cart.{$keyPct}.diskon", 6000.0)
            ->assertSet("cart.{$keyPct}.subtotal", 24000.0)
            ->call('addToCart', $pNominal->id)
            ->assertSet("cart.{$keyNom}.diskon", 1500.0)
            ->assertSet("cart.{$keyNom}.subtotal", 8500.0)
            ->call('updateQty', $keyNom, 2) // 2 * 1500 = 3000
            ->assertSet("cart.{$keyNom}.diskon", 3000.0)
            ->assertSet("cart.{$keyNom}.subtotal", 17000.0)
            ->call('addToCart', $pExpired->id)
            ->assertSet("cart.{$keyExp}.diskon", 0.0)
            ->assertSet("cart.{$keyExp}.subtotal", 10000.0)
            // Subtotal = 24000 + 17000 + 10000 = 51000
            ->set('bayar', 60000)
            ->call('processPayment');

        $this->assertNotNull($component->get('lastSaleId'));

        $this->assertDatabaseHas('sales', [
            'subtotal' => 51000,
            'grand_total' => 51000,
            'bayar' => 60000,
            'kembalian' => 9000,
        ]);

        $this->assertDatabaseHas('sale_items', [
            'product_id' => $pPercent->id,
            'qty' => 3,
            'diskon' => 6000,
            'subtotal' => 24000,
        ]);

        $this->assertDatabaseHas('sale_items', [
            'product_id' => $pNominal->id,
            'qty' => 2,
            'diskon' => 3000,
            'subtotal' => 17000,
        ]);
    }

    public function test_pos_strictly_blocks_discount_until_min_qty_threshold_is_reached(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $product = $this->makeProduct(10000);
        $key = 'p_'.$product->id;

        ProductDiscount::create([
            'product_id' => $product->id,
            'name' => 'Grosir Min 3',
            'type' => 'percent',
            'value' => 10,
            'min_qty' => 3,
            'is_active' => true,
        ]);

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id) // qty 1 < 3
            ->assertSet("cart.{$key}.diskon", 0.0)
            ->assertSet("cart.{$key}.subtotal", 10000.0)
            ->assertSee('1 Pack = 3 pcs (kurang 2 lagi)')
            // Manual discount attempt while qty < min_qty must stay blocked
            ->call('updateItemDiskon', $key, 2000, 'nominal')
            ->assertSet("cart.{$key}.diskon", 0.0)
            ->assertSet("cart.{$key}.subtotal", 10000.0)
            // Qty 2 still < 3
            ->call('updateQty', $key, 2)
            ->assertSet("cart.{$key}.diskon", 0.0)
            ->assertSet("cart.{$key}.subtotal", 20000.0)
            ->assertSee('1 Pack = 3 pcs (kurang 1 lagi)')
            // Qty 3 >= 3 -> discount unlocks and applies automatically (10% of 30000 = 3000)
            ->call('updateQty', $key, 3)
            ->assertSet("cart.{$key}.diskon", 3000.0)
            ->assertSet("cart.{$key}.subtotal", 27000.0)
            // Reducing qty back below threshold immediately resets discount to 0
            ->call('updateQty', $key, 2)
            ->assertSet("cart.{$key}.diskon", 0.0)
            ->assertSet("cart.{$key}.subtotal", 20000.0);
    }

    public function test_pos_calculates_pack_discount_by_whole_packs_with_loose_units_at_normal_price(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        // Product sold at Rp 16.000/pcs; 1 pack = 10 pcs gives Rp 10.000 discount per pack
        $product = $this->makeProduct(16000);
        $key = 'p_'.$product->id;

        ProductDiscount::create([
            'product_id' => $product->id,
            'name' => 'Paket 1 Pack',
            'type' => 'nominal',
            'value' => 10000,
            'min_qty' => 10,
            'is_active' => true,
        ]);

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id) // 1 pcs -> 0 pack
            ->assertSet("cart.{$key}.diskon", 0.0)
            ->assertSet("cart.{$key}.subtotal", 16000.0)
            ->call('updateQty', $key, 10) // 1 pack -> 10.000 discount -> 150.000
            ->assertSet("cart.{$key}.diskon", 10000.0)
            ->assertSet("cart.{$key}.subtotal", 150000.0)
            ->call('updateQty', $key, 12) // 1 pack + 2 loose pcs -> 10.000 discount -> 192.000 - 10.000 = 182.000
            ->assertSet("cart.{$key}.diskon", 10000.0)
            ->assertSet("cart.{$key}.subtotal", 182000.0)
            ->call('updateQty', $key, 20) // 2 packs -> 20.000 discount -> 320.000 - 20.000 = 300.000
            ->assertSet("cart.{$key}.diskon", 20000.0)
            ->assertSet("cart.{$key}.subtotal", 300000.0);
    }

    public function test_sale_service_rejects_item_discount_below_min_qty_threshold(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $product = $this->makeProduct(10000);

        ProductDiscount::create([
            'product_id' => $product->id,
            'name' => 'Min 4 Unit',
            'type' => 'nominal',
            'value' => 1000,
            'min_qty' => 4,
            'is_active' => true,
        ]);

        $this->expectException(\Illuminate\Validation\ValidationException::class);

        app(\App\Services\SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 2, 'diskon' => 2000]],
            0,
            50000
        );
    }

    public function test_admin_can_store_and_update_min_qty_on_discount_pages(): void
    {
        $admin = $this->createUserWithRole('admin');
        $this->actingAs($admin);

        $product = $this->makeProduct(10000);

        $this->post(route('product-discounts.store'), [
            'product_ids' => [$product->id],
            'name' => 'Promo Grosir',
            'type' => 'nominal',
            'value' => 1000,
            'min_qty' => 5,
            'is_active' => '1',
        ])->assertRedirect(route('product-discounts.index'));

        $this->assertDatabaseHas('product_discounts', [
            'product_id' => $product->id,
            'min_qty' => 5,
        ]);

        $this->post(route('product-discounts.store'), [
            'product_ids' => [$product->id],
            'type' => 'nominal',
            'value' => 1000,
            'min_qty' => 0,
        ])->assertSessionHasErrors('min_qty');
    }
}
