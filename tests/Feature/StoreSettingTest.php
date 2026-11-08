<?php

namespace Tests\Feature;

use App\Models\Sale;
use App\Models\Setting;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class StoreSettingTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'karyawan', 'guard_name' => 'web']);
    }

    public function test_admin_can_view_store_settings_page(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $response = $this->actingAs($admin)->get(route('settings.store'));
        $response->assertOk();
        $response->assertSee('Pengaturan Toko');
    }

    public function test_non_admin_cannot_access_store_settings(): void
    {
        $kasir = User::factory()->create();
        $kasir->assignRole('kasir');

        $response = $this->actingAs($kasir)->get(route('settings.store'));
        $response->assertForbidden();
    }

    public function test_admin_can_update_store_and_receipt_settings(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        $payload = [
            'store_name' => 'Toko Makmur Sejahtera',
            'store_tagline' => 'Belanja Hemat Setiap Hari',
            'store_address' => 'Jl. Jenderal Sudirman No. 88, Purworejo',
            'store_phone' => '+62 812-3456-7890',
            'receipt_paper_width' => '80mm',
            'receipt_show_logo' => '1',
            'receipt_show_notes' => '1',
            'receipt_footer' => "Terima kasih banyak atas kunjungan Anda!\nBarang bergaransi 3 hari.",
        ];

        $response = $this->actingAs($admin)->post(route('settings.store.update'), $payload);
        $response->assertRedirect(route('settings.store'));
        $response->assertSessionHas('success');

        $this->assertSame('Toko Makmur Sejahtera', Setting::get('store_name'));
        $this->assertSame('Belanja Hemat Setiap Hari', Setting::get('store_tagline'));
        $this->assertSame('Jl. Jenderal Sudirman No. 88, Purworejo', Setting::get('store_address'));
        $this->assertSame('+62 812-3456-7890', Setting::get('store_phone'));
        $this->assertSame('80mm', Setting::get('receipt_paper_width'));
        $this->assertTrue(Setting::get('receipt_show_logo'));
        $this->assertTrue(Setting::get('receipt_show_notes'));
    }

    public function test_receipt_view_renders_updated_store_settings(): void
    {
        $admin = User::factory()->create();
        $admin->assignRole('admin');

        Setting::set('store_name', 'Toko Makmur Jaya Abadi');
        Setting::set('store_address', 'Jl. Merdeka Barat No. 123');
        Setting::set('store_phone', '081299998888');
        Setting::set('receipt_footer', 'Simpan struk ini sebagai bukti pembayaran.');
        Setting::set('receipt_paper_width', '58mm');

        $sale = Sale::create([
            'invoice_number' => 'INV-20261109-0001',
            'user_id' => $admin->id,
            'subtotal' => 50000,
            'diskon' => 0,
            'grand_total' => 50000,
            'bayar' => 50000,
            'kembalian' => 0,
            'payment_method' => 'tunai',
            'status' => 'completed',
        ]);

        $response = $this->actingAs($admin)->get(route('sales.receipt', $sale));
        $response->assertOk();
        $response->assertSee('Toko Makmur Jaya Abadi');
        $response->assertSee('Jl. Merdeka Barat No. 123');
        $response->assertSee('081299998888');
        $response->assertSee('Simpan struk ini sebagai bukti pembayaran.');
    }
}
