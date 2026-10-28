<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\Category;
use App\Models\Employee;
use App\Models\Product;
use App\Models\User;
use App\Services\ReportService;
use App\Services\SaleService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Pagination\LengthAwarePaginator;
use Illuminate\Support\Collection;
use Spatie\Permission\Models\Role;
use Tests\TestCase;

class ReportServiceTest extends TestCase
{
    use RefreshDatabase;

    public function test_dashboard_low_stock_count_not_capped_by_list_limit(): void
    {
        $category = Category::create(['name' => 'Kategori Dashboard', 'slug' => 'kategori-dashboard']);

        for ($i = 0; $i < 15; $i++) {
            Product::create([
                'category_id' => $category->id,
                'name' => 'Produk Menipis '.$i,
                'sku' => 'LOW-'.$i,
                'harga_beli' => 1000,
                'harga_jual' => 2000,
                'stok' => 1,
                'min_stok' => 5,
                'satuan' => 'pcs',
                'is_active' => true,
            ]);
        }

        $data = app(ReportService::class)->getDashboardData();

        $this->assertCount(10, $data['low_stock']);
        $this->assertSame(15, $data['low_stock_count']);
    }

    public function test_dashboard_returns_sales_today_data(): void
    {
        $category = Category::create(['name' => 'Kategori Sales', 'slug' => 'kategori-sales']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Sales',
            'sku' => 'SLS-1',
            'harga_beli' => 1000,
            'harga_jual' => 5000,
            'stok' => 10,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-dash@stockku.com', 'password' => 'password']);
        $this->actingAs($user);

        app(SaleService::class)->createSale(
            [['product_id' => $product->id, 'qty' => 2, 'diskon' => 0]],
            0,
            10000
        );

        $data = app(ReportService::class)->getDashboardData();

        $this->assertSame(10000.0, $data['sales_today']);
        $this->assertSame(1, $data['sales_count_today']);
    }

    public function test_dashboard_sales_chart_has_three_periods_with_monthly_aggregation(): void
    {
        $category = Category::create(['name' => 'Kategori Grafik', 'slug' => 'kategori-grafik']);
        $product = Product::create([
            'category_id' => $category->id,
            'name' => 'Produk Grafik',
            'sku' => 'GRF-1',
            'harga_beli' => 1000,
            'harga_jual' => 5000,
            'stok' => 100,
            'min_stok' => 2,
            'satuan' => 'pcs',
            'is_active' => true,
        ]);
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-grf@stockku.com', 'password' => 'password']);
        $this->actingAs($user);

        $this->travelTo(Carbon::parse('2026-01-05 10:00:00'));
        app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 5000);

        $this->travelTo(Carbon::parse('2026-02-10 10:00:00'));
        app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 2, 'diskon' => 0]], 0, 10000);
        app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 5000);

        $this->travelTo(Carbon::parse('2026-03-15 10:00:00'));
        app(SaleService::class)->createSale([['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]], 0, 7000);

        $data = app(ReportService::class)->getDashboardData();

        $chart = $data['sales_chart'];
        $this->assertCount(7, $chart['7d']['labels']);
        $this->assertCount(30, $chart['30d']['labels']);
        $this->assertCount(12, $chart['12m']['labels']);

        $this->assertContains('Jan', $chart['12m']['labels']);
        $this->assertContains('Feb', $chart['12m']['labels']);

        $janIndex = array_search('Jan', $chart['12m']['labels'], true);
        $febIndex = array_search('Feb', $chart['12m']['labels'], true);
        $this->assertSame(5000.0, $chart['12m']['data'][$janIndex]);
        $this->assertSame(15000.0, $chart['12m']['data'][$febIndex]);
        $this->assertSame(1, $chart['12m']['counts'][$janIndex]);
        $this->assertSame(2, $chart['12m']['counts'][$febIndex]);

        $this->assertSame(5000.0, $chart['12m']['data'][11]);
        $this->assertSame(1, $chart['12m']['counts'][11]);

        $this->assertSame(25000.0, $chart['12m']['total']);
        $this->assertSame(5000.0, $chart['7d']['total']);
        $this->assertSame(1, $chart['7d']['counts'][array_key_last($chart['7d']['counts'])]);
    }

    public function test_sales_report_items_are_paginated(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-rpt@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $category = Category::create(['name' => 'Kategori Rpt', 'slug' => 'kategori-rpt']);

        for ($i = 1; $i <= 30; $i++) {
            $product = Product::create([
                'category_id' => $category->id,
                'name' => 'Produk Rpt '.$i,
                'sku' => 'RPT-'.$i,
                'harga_beli' => 1000,
                'harga_jual' => 2000,
                'stok' => 100,
                'min_stok' => 2,
                'satuan' => 'pcs',
                'is_active' => true,
            ]);

            app(SaleService::class)->createSale(
                [['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]],
                0,
                10000
            );
        }

        $data = app(ReportService::class)->getSalesReport(now()->toDateString(), now()->toDateString());

        $this->assertInstanceOf(LengthAwarePaginator::class, $data['items']);
        $this->assertSame(30, $data['items']->total());
        $this->assertSame(25, $data['items']->perPage());
        $this->assertSame(2, $data['items']->lastPage());
        $this->assertSame(30, $data['summary']['total_transactions']);
    }

    public function test_sales_report_can_return_all_items_for_pdf(): void
    {
        $user = User::create(['name' => 'Kasir', 'email' => 'kasir-rpt2@stockku.com', 'password' => 'password']);
        $this->actingAs($user);
        $category = Category::create(['name' => 'Kategori Rpt2', 'slug' => 'kategori-rpt2']);

        for ($i = 1; $i <= 30; $i++) {
            $product = Product::create([
                'category_id' => $category->id,
                'name' => 'Produk Rpt2 '.$i,
                'sku' => 'RPT2-'.$i,
                'harga_beli' => 1000,
                'harga_jual' => 2000,
                'stok' => 100,
                'min_stok' => 2,
                'satuan' => 'pcs',
                'is_active' => true,
            ]);

            app(SaleService::class)->createSale(
                [['product_id' => $product->id, 'qty' => 1, 'diskon' => 0]],
                0,
                10000
            );
        }

        $data = app(ReportService::class)->getSalesReport(now()->toDateString(), now()->toDateString(), null, null, false);

        $this->assertInstanceOf(Collection::class, $data['items']);
        $this->assertCount(30, $data['items']);
    }

    public function test_attendance_report_calculates_calendar_days_and_alpha_dynamically(): void
    {
        Role::firstOrCreate(['name' => 'kasir']);
        $user = User::create(['name' => 'Wahid Kasir', 'email' => 'wahid@stockku.com', 'password' => 'password']);
        $user->assignRole('kasir');

        $employee = Employee::create([
            'user_id' => $user->id,
            'nama' => 'Wahid Kasir',
            'jabatan' => 'Kasir',
            'tanggal_masuk' => '2026-10-01',
            'is_active' => true,
        ]);

        $this->travelTo(Carbon::parse('2026-10-28 12:00:00'));

        // Buat 4 hari hadir dalam rentang 1-28 Oktober
        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-10-05',
            'status' => 'hadir',
            'clock_in' => '08:00:00',
        ]);
        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-10-06',
            'status' => 'hadir',
            'clock_in' => '08:00:00',
        ]);
        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-10-07',
            'status' => 'hadir',
            'clock_in' => '08:00:00',
        ]);
        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-10-08',
            'status' => 'hadir',
            'clock_in' => '08:00:00',
        ]);

        $report = app(ReportService::class)->getAttendanceReport('2026-10-01', '2026-10-28', $employee->id);

        $this->assertCount(1, $report['rows']);
        $row = $report['rows'][0];

        $this->assertSame(28, $row['total_days']);
        $this->assertSame(4, $row['hadir']);
        $this->assertSame(24, $row['alpha']);
        $this->assertSame(14, $row['attendance_percentage']);
    }

    public function test_attendance_detail_returns_day_by_day_breakdown_and_route_works(): void
    {
        Role::firstOrCreate(['name' => 'admin']);
        Role::firstOrCreate(['name' => 'kasir']);

        $admin = User::create(['name' => 'Admin Owner', 'email' => 'admin-owner@stockku.com', 'password' => 'password']);
        $admin->assignRole('admin');

        $user = User::create(['name' => 'Wahid Detail', 'email' => 'wahid-detail@stockku.com', 'password' => 'password']);
        $user->assignRole('kasir');

        $employee = Employee::create([
            'user_id' => $user->id,
            'nama' => 'Wahid Detail',
            'jabatan' => 'Kasir',
            'tanggal_masuk' => '2026-10-01',
            'is_active' => true,
        ]);

        $this->travelTo(Carbon::parse('2026-10-28 12:00:00'));

        Attendance::create([
            'employee_id' => $employee->id,
            'tanggal' => '2026-10-28',
            'status' => 'hadir',
            'clock_in' => '08:00:00',
            'clock_out' => '17:00:00',
        ]);

        $detail = app(ReportService::class)->getEmployeeAttendanceDetail($employee, '2026-10-01', '2026-10-28');

        $this->assertSame(28, $detail['summary']['total_days']);
        $this->assertSame(1, $detail['summary']['hadir']);
        $this->assertSame(27, $detail['summary']['alpha']);
        $this->assertCount(28, $detail['days']);

        // Check route
        $response = $this->actingAs($admin)->get(route('reports.attendance.detail', [
            'employee' => $employee->id,
            'start_date' => '2026-10-01',
            'end_date' => '2026-10-28',
        ]));

        $response->assertOk();
        $response->assertSee('Detail Absensi Karyawan');
        $response->assertSee('Wahid Detail');
        $response->assertSee('Total Hari Kalender');
    }
}
