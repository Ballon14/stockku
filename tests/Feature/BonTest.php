<?php

namespace Tests\Feature;

use App\Livewire\PosTerminal;
use App\Models\ActivityLog;
use App\Models\Attendance;
use App\Models\Category;
use App\Models\Customer;
use App\Models\Employee;
use App\Models\Product;
use App\Models\Sale;
use App\Models\SalePayment;
use App\Models\User;
use App\Services\BonService;
use App\Services\CustomerService;
use App\Services\SaleService;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Validation\ValidationException;
use Livewire\Livewire;
use RuntimeException;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class BonTest extends TestCase
{
    use RefreshDatabase;

    private User $admin;
    private User $kasir;
    private User $karyawan;
    private Product $product;
    private Customer $customer;

    protected function setUp(): void
    {
        parent::setUp();

        Role::firstOrCreate(['name' => 'admin', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'manager', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'kasir', 'guard_name' => 'web']);
        Role::firstOrCreate(['name' => 'karyawan', 'guard_name' => 'web']);

        $this->admin = User::factory()->create();
        $this->admin->assignRole('admin');

        $this->kasir = User::factory()->create();
        $this->kasir->assignRole('kasir');

        $this->karyawan = User::factory()->create();
        $this->karyawan->assignRole('karyawan');

        $category = Category::create([
            'name' => 'Sembako',
            'slug' => 'sembako',
        ]);

        $this->product = Product::create([
            'category_id' => $category->id,
            'name' => 'Beras 5kg',
            'sku' => 'BRS-005',
            'harga_beli' => 60000,
            'harga_jual' => 75000,
            'stok' => 20,
            'min_stok' => 5,
            'satuan' => 'sak',
            'is_active' => true,
        ]);

        $this->customer = Customer::create([
            'name' => 'Pak Budi Warung',
            'phone' => '081234567890',
            'address' => 'Jl. Mawar No. 12',
            'credit_limit' => 200000,
            'is_active' => true,
        ]);

        $this->actingAs($this->admin);
    }

    public function test_role_access_and_permissions_for_bons_and_customers(): void
    {
        $sale = app(SaleService::class)->createSale(
            [['product_id' => $this->product->id, 'qty' => 1, 'diskon' => 0]],
            0,
            0,
            'Bon tes akses',
            'bon',
            $this->customer->id,
            now()->addDays(7)->toDateString()
        );

        // Admin can access all customer and bon routes
        $this->actingAs($this->admin)->get(route('bons.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('bons.show', $sale))->assertOk();
        $this->actingAs($this->admin)->get(route('customers.index'))->assertOk();
        $this->actingAs($this->admin)->get(route('customers.create'))->assertOk();
        $this->actingAs($this->admin)->get(route('customers.show', $this->customer))->assertOk();
        $this->actingAs($this->admin)->get(route('customers.edit', $this->customer))->assertOk();

        // Kasir can view bons & customers and create/show customer, but cannot edit/toggle/delete customer
        $this->actingAs($this->kasir)->get(route('bons.index'))->assertOk();
        $this->actingAs($this->kasir)->get(route('bons.show', $sale))->assertOk();
        $this->actingAs($this->kasir)->get(route('customers.index'))->assertOk();
        $this->actingAs($this->kasir)->get(route('customers.create'))->assertOk();
        $this->actingAs($this->kasir)->get(route('customers.show', $this->customer))->assertOk();
        $this->actingAs($this->kasir)->get(route('customers.edit', $this->customer))->assertForbidden();
        $this->actingAs($this->kasir)->put(route('customers.update', $this->customer), ['name' => 'X'])->assertForbidden();
        $this->actingAs($this->kasir)->post(route('customers.toggle-active', $this->customer))->assertForbidden();
        $this->actingAs($this->kasir)->delete(route('customers.destroy', $this->customer))->assertForbidden();

        // Karyawan cannot access bons or customers
        $this->actingAs($this->karyawan)->get(route('bons.index'))->assertForbidden();
        $this->actingAs($this->karyawan)->get(route('customers.index'))->assertForbidden();
    }

    public function test_unattended_kasir_is_blocked_from_creating_customer_and_recording_bon_payment(): void
    {
        config()->set('app.attendance_enabled', true);

        $sale = app(SaleService::class)->createSale(
            [['product_id' => $this->product->id, 'qty' => 1, 'diskon' => 0]],
            0,
            0,
            null,
            'bon',
            $this->customer->id
        );

        $employee = Employee::create([
            'user_id' => $this->kasir->id,
            'nama' => $this->kasir->name,
            'jabatan' => 'Kasir',
            'no_kontak' => '08111111111',
            'tanggal_masuk' => '2025-01-01',
        ]);

        // Unattended kasir cannot store customer or record bon payment
        $this->actingAs($this->kasir)
            ->post(route('customers.store'), ['name' => 'Pelanggan Baru'])
            ->assertRedirect(route('attendance.clock'));

        $this->actingAs($this->kasir)
            ->post(route('bons.payments.store', $sale), [
                'nominal' => 25000,
                'tanggal_bayar' => now()->toDateString(),
                'metode' => 'cash',
            ])
            ->assertRedirect(route('attendance.clock'));

        $this->assertDatabaseCount('sale_payments', 0);

        // Once clocked in, kasir can store customer and record payment
        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => today()->toDateString(),
            'clock_in' => now(),
            'status' => 'hadir',
        ]);

        $this->actingAs($this->kasir)
            ->post(route('customers.store'), ['name' => 'Bu Sari'])
            ->assertRedirect(route('customers.index'));

        $this->assertDatabaseHas('customers', ['name' => 'Bu Sari']);

        $this->actingAs($this->kasir)
            ->post(route('bons.payments.store', $sale), [
                'nominal' => 25000,
                'tanggal_bayar' => now()->toDateString(),
                'metode' => 'cash',
            ])
            ->assertRedirect();

        $sale->refresh();
        $this->assertSame('partial', $sale->payment_status);
        $this->assertEquals(25000, (float) $sale->paid_amount);
    }

    public function test_create_bon_sale_requires_active_customer_and_respects_credit_limit(): void
    {
        $saleService = app(SaleService::class);

        // Missing customer_id throws
        try {
            $saleService->createSale(
                [['product_id' => $this->product->id, 'qty' => 1]],
                0,
                0,
                null,
                'bon',
                null
            );
            $this->fail('Expected ValidationException when customer_id is null for bon.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('customer_id', $e->errors());
        }

        // Exceeding credit limit (limit 200.000, qty 3 * 75.000 = 225.000 with DP 0) throws
        try {
            $saleService->createSale(
                [['product_id' => $this->product->id, 'qty' => 3]],
                0,
                0,
                null,
                'bon',
                $this->customer->id
            );
            $this->fail('Expected ValidationException when exceeding customer credit_limit.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('customer_id', $e->errors());
        }

        // Inactive customer throws
        $this->customer->update(['is_active' => false]);
        try {
            $saleService->createSale(
                [['product_id' => $this->product->id, 'qty' => 1]],
                0,
                0,
                null,
                'bon',
                $this->customer->id
            );
            $this->fail('Expected ValidationException for inactive customer.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('customer_id', $e->errors());
        }
    }

    public function test_create_bon_sale_with_zero_dp_and_partial_dp_and_decrements_stock(): void
    {
        $saleService = app(SaleService::class);

        // DP = 0
        $saleZeroDp = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 1]],
            0,
            0,
            'Ambil dulu',
            'bon',
            $this->customer->id,
            now()->addDays(10)->toDateString()
        );

        $this->assertSame('bon', $saleZeroDp->payment_method);
        $this->assertSame('unpaid', $saleZeroDp->payment_status);
        $this->assertEquals(0, (float) $saleZeroDp->paid_amount);
        $this->assertEquals(75000, $saleZeroDp->remaining_bon);
        $this->assertEquals(0, (float) $saleZeroDp->kembalian);
        $this->assertDatabaseCount('sale_payments', 0);

        // DP = 25.000 -> partial + creates initial SalePayment
        $salePartialDp = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 1]],
            0,
            25000,
            'Dengan DP',
            'bon',
            $this->customer->id
        );

        $this->assertSame('partial', $salePartialDp->payment_status);
        $this->assertEquals(25000, (float) $salePartialDp->paid_amount);
        $this->assertEquals(50000, $salePartialDp->remaining_bon);
        $this->assertDatabaseCount('sale_payments', 1);

        $dpPayment = SalePayment::first();
        $this->assertStringStartsWith('BON-', $dpPayment->payment_number);
        $this->assertEquals(25000, (float) $dpPayment->nominal);

        $this->product->refresh();
        $this->assertSame(18, $this->product->stok);
    }

    public function test_bon_service_records_installments_rejects_overpayment_and_computes_metrics(): void
    {
        $saleService = app(SaleService::class);
        $bonService = app(BonService::class);

        $overdueSale = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 1]],
            0,
            0,
            null,
            'bon',
            $this->customer->id,
            now()->subDays(2)->toDateString()
        );

        $normalSale = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 1]],
            0,
            15000,
            null,
            'bon',
            $this->customer->id,
            now()->addDays(5)->toDateString()
        );

        $metrics = $bonService->getMetrics();
        $this->assertEquals(135000, $metrics['total_piutang']);
        $this->assertSame(1, $metrics['overdue_count']);
        $this->assertEquals(75000, $metrics['overdue_amount']);
        $this->assertSame(1, $metrics['upcoming_count']);
        $this->assertEquals(60000, $metrics['upcoming_amount']);
        $this->assertEquals(15000, $metrics['terbayar_bulan_ini']);

        // Reject overpayment
        try {
            $bonService->recordPayment($normalSale, 70000, now()->toDateString(), 'cash');
            $this->fail('Expected ValidationException on overpayment.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('nominal', $e->errors());
        }

        // Partial payment
        $bonService->recordPayment($normalSale, 30000, now()->toDateString(), 'transfer', 'Cicilan 1');
        $normalSale->refresh();
        $this->assertSame('partial', $normalSale->payment_status);
        $this->assertEquals(45000, (float) $normalSale->paid_amount);
        $this->assertEquals(30000, $normalSale->remaining_bon);

        // Final payment -> paid
        $bonService->recordPayment($normalSale, 30000, now()->toDateString(), 'qris', 'Pelunasan');
        $normalSale->refresh();
        $this->assertSame('paid', $normalSale->payment_status);
        $this->assertEquals(75000, (float) $normalSale->paid_amount);
        $this->assertEquals(0, $normalSale->remaining_bon);

        // Activity log recorded
        $this->assertTrue(
            ActivityLog::where('action', 'bon.payment')->exists()
        );

        // Reject paying an already paid bon
        try {
            $bonService->recordPayment($normalSale, 1000, now()->toDateString(), 'cash');
            $this->fail('Expected ValidationException when paying already paid bon.');
        } catch (ValidationException $e) {
            $this->assertArrayHasKey('nominal', $e->errors());
        }

        $this->assertTrue($overdueSale->fresh()->is_overdue);
    }

    public function test_return_on_bon_sale_reduces_remaining_bon_and_marks_paid_when_covered(): void
    {
        $saleService = app(SaleService::class);

        $sale = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 2]], // 150.000
            0,
            75000, // DP 75.000, sisa 75.000
            null,
            'bon',
            $this->customer->id
        );

        // Return 1 item (75.000) -> remaining_bon becomes 0 and payment_status becomes 'paid'
        $saleService->processReturn(
            $sale,
            [['product_id' => $this->product->id, 'qty' => 1]],
            'Kembalikan 1 sak'
        );

        $sale->refresh();
        $this->assertSame('partial_return', $sale->status);
        $this->assertSame('paid', $sale->payment_status);
        $this->assertEquals(0, $sale->remaining_bon);
    }

    public function test_customer_with_active_debt_cannot_be_deleted_until_settled(): void
    {
        $saleService = app(SaleService::class);
        $bonService = app(BonService::class);
        $customerService = app(CustomerService::class);

        $sale = $saleService->createSale(
            [['product_id' => $this->product->id, 'qty' => 1]],
            0,
            0,
            null,
            'bon',
            $this->customer->id
        );

        try {
            $customerService->delete($this->customer);
            $this->fail('Expected RuntimeException deleting customer with active debt.');
        } catch (RuntimeException $e) {
            $this->assertStringContainsString('masih memiliki sisa bon', $e->getMessage());
        }

        // Settle debt, then deletion succeeds
        $bonService->recordPayment($sale, 75000, now()->toDateString(), 'cash');
        $customerService->delete($this->customer);

        $this->assertDatabaseMissing('customers', ['id' => $this->customer->id]);
    }

    public function test_pos_terminal_quick_customer_and_bon_checkout(): void
    {
        $dueDate = now()->addDays(14)->toDateString();

        Livewire::actingAs($this->admin)
            ->test(PosTerminal::class)
            ->call('addToCart', $this->product->id)
            ->call('setPaymentMethod', 'bon')
            ->assertSet('paymentMethod', 'bon')
            ->assertSet('bayar', 0)
            ->set('newCustomerName', 'Ibu Tini')
            ->set('newCustomerPhone', '08561234567')
            ->set('newCustomerAddress', 'Jl. Melati 5')
            ->call('createQuickCustomer')
            ->assertSet('showNewCustomerForm', false)
            ->set('dueDate', $dueDate)
            ->set('catatan', 'Bon POS test')
            ->call('processPayment')
            ->assertCount('cart', 0);

        $createdCustomer = Customer::where('name', 'Ibu Tini')->first();
        $this->assertNotNull($createdCustomer);

        $sale = Sale::where('customer_id', $createdCustomer->id)->first();
        $this->assertNotNull($sale);
        $this->assertSame('bon', $sale->payment_method);
        $this->assertSame('unpaid', $sale->payment_status);
        $this->assertEquals(75000, (float) $sale->grand_total);
        $this->assertEquals(0, (float) $sale->paid_amount);
        $this->assertSame($dueDate, $sale->due_date->toDateString());

        $this->product->refresh();
        $this->assertSame(19, $this->product->stok);
    }
}
