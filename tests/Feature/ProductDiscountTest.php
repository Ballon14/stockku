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
}
