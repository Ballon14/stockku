<?php

namespace Tests\Feature;

use App\Livewire\PosTerminal;
use App\Models\Category;
use App\Models\Product;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Livewire\Livewire;
use Tests\TestCase;

class PosTerminalTest extends TestCase
{
    use RefreshDatabase;

    private function makeProduct(?string $sku = null): Product
    {
        $category = Category::create(['name' => 'Kategori Tes', 'slug' => 'kategori-'.uniqid()]);
        $sku = $sku ?? 'BC-'.uniqid();

        return Product::create([
            'category_id' => $category->id,
            'name' => 'Produk SKU',
            'sku' => $sku,
            'harga_beli' => 3000,
            'harga_jual' => 5000,
            'stok' => 10,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);
    }



    public function test_add_by_search_enter_exact_code_adds_to_cart(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-pos8@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(sku: 'SKU-TEST-001');

        Livewire::test(PosTerminal::class)
            ->set('search', 'SKU-TEST-001')
            ->call('addBySearchEnter')
            ->assertSet('search', '')
            ->assertCount('cart', 1)
            ->assertSet('cart.p_'.$product->id.'.qty', 1);
    }

    public function test_add_by_search_enter_unknown_code_does_nothing(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-pos9@stockku.com', 'password' => 'password']);
        $this->actingAs($user);

        Livewire::test(PosTerminal::class)
            ->set('search', '9998887776665')
            ->call('addBySearchEnter')
            ->assertCount('cart', 0);
    }

    public function test_diskon_persen_converts_to_rupiah(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-pos4@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct();

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->set('diskonPersen', 10)
            ->assertSet('diskon', 500);
    }

    public function test_diskon_rupiah_syncs_persen(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-pos5@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct();

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->set('diskon', 1000)
            ->assertSet('diskonPersen', 20);
    }


    public function test_select_category_updates_filter(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-cat@stockku.com', 'password' => 'password']);
        $this->actingAs($user);

        Livewire::test(PosTerminal::class)
            ->call('selectCategory', 5)
            ->assertSet('selectedCategoryId', 5)
            ->call('selectCategory', null)
            ->assertSet('selectedCategoryId', null);
    }

    public function test_qris_payment_method_sets_exact_amount(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-qris@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('setPaymentMethod', 'qris')
            ->assertSet('paymentMethod', 'qris')
            ->assertSet('bayar', 5000)
            ->assertDontSee('Uang Pas');
    }

    public function test_update_item_diskon_nominal_updates_subtotal_and_caps_at_gross(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-item-nom@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000
        $key = 'p_'.$product->id;

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('updateQty', $key, 2) // gross: 10000
            ->call('updateItemDiskon', $key, 2000, 'nominal')
            ->assertSet("cart.{$key}.diskon", 2000)
            ->assertSet("cart.{$key}.subtotal", 8000)
            ->call('updateItemDiskon', $key, 15000, 'nominal')
            ->assertSet("cart.{$key}.diskon", 10000)
            ->assertSet("cart.{$key}.subtotal", 0);
    }

    public function test_update_item_diskon_percent_calculates_from_item_gross(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-item-pct@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000
        $key = 'p_'.$product->id;

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('updateQty', $key, 2) // gross: 10000
            ->call('updateItemDiskon', $key, 20, 'percent')
            ->assertSet("cart.{$key}.diskon", 2000.0)
            ->assertSet("cart.{$key}.subtotal", 8000.0)
            ->call('updateItemDiskon', $key, 150, 'percent')
            ->assertSet("cart.{$key}.diskon", 10000.0)
            ->assertSet("cart.{$key}.subtotal", 0.0);
    }

    public function test_add_to_cart_preserves_item_discount_on_increment(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-item-inc@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000
        $key = 'p_'.$product->id;

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('updateItemDiskon', $key, 1000, 'nominal')
            ->call('addToCart', $product->id) // qty becomes 2, gross 10000
            ->assertSet("cart.{$key}.qty", 2)
            ->assertSet("cart.{$key}.diskon", 1000)
            ->assertSet("cart.{$key}.subtotal", 9000);
    }

    public function test_update_qty_clamps_item_discount_when_gross_shrinks(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-item-clamp@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000
        $key = 'p_'.$product->id;

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('updateQty', $key, 3) // gross 15000
            ->call('updateItemDiskon', $key, 12000, 'nominal')
            ->call('updateQty', $key, 2) // gross 10000
            ->assertSet("cart.{$key}.diskon", 10000)
            ->assertSet("cart.{$key}.subtotal", 0);
    }

    public function test_update_qty_recalculates_percent_discount_dynamically(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-item-recalc@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // harga_jual: 5000
        $key = 'p_'.$product->id;

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id) // qty 1, gross 5000
            ->call('updateItemDiskon', $key, 10, 'percent') // 10% of 5000 = 500
            ->assertSet("cart.{$key}.diskon", 500.0)
            ->assertSet("cart.{$key}.subtotal", 4500.0)
            ->call('updateQty', $key, 3) // qty 3, gross 15000 -> 10% of 15000 = 1500
            ->assertSet("cart.{$key}.diskon", 1500.0)
            ->assertSet("cart.{$key}.subtotal", 13500.0);
    }

    public function test_payment_persists_item_discounts_to_database(): void
    {
        $role = \Spatie\Permission\Models\Role::firstOrCreate(['name' => 'admin']);
        $admin = User::create(['name' => 'Admin Owner', 'email' => 'admin-item-pos@stockku.com', 'password' => 'password']);
        $admin->assignRole($role);
        $this->actingAs($admin);

        $product = $this->makeProduct(); // 5000
        $key = 'p_'.$product->id;

        $test = Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->call('updateQty', $key, 2) // gross: 10000
            ->call('updateItemDiskon', $key, 1000, 'nominal') // net: 9000
            ->set('bayar', 10000)
            ->call('processPayment');

        $this->assertNotNull($test->get('lastSaleId'));

        $this->assertDatabaseHas('sale_items', [
            'product_id' => $product->id,
            'qty' => 2,
            'harga' => 5000,
            'diskon' => 1000,
            'subtotal' => 9000,
        ]);
        $this->assertDatabaseHas('sales', [
            'subtotal' => 9000,
            'grand_total' => 9000,
            'bayar' => 10000,
            'kembalian' => 1000,
        ]);
    }

    public function test_clearing_or_zeroing_bayar_and_diskon_does_not_throw_type_error(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-empty@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $product = $this->makeProduct(); // 5000

        Livewire::test(PosTerminal::class)
            ->call('addToCart', $product->id)
            ->set('bayar', '')
            ->assertOk()
            ->set('bayar', 0)
            ->assertOk()
            ->set('diskon', '')
            ->assertOk()
            ->set('diskonPersen', '')
            ->assertOk();
    }
}
