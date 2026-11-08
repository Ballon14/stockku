<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Holiday;
use App\Models\Role;
use App\Models\Setting;
use App\Models\User;
use App\Services\AttendanceService;
use App\Services\ReportService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class HolidayTest extends TestCase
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

    public function test_admin_can_view_holidays_page()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('holidays.index'))
            ->assertStatus(200)
            ->assertSee('Hari Libur Operasional')
            ->assertSee('Hari Libur Rutin Mingguan');
    }

    public function test_non_admin_cannot_view_holidays_page()
    {
        $user = $this->createEmployeeUser();

        $this->actingAs($user)
            ->get(route('holidays.index'))
            ->assertStatus(403);
    }

    public function test_admin_can_update_weekly_holidays()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('holidays.update-weekly'), [
                'weekly_holidays' => ['0', '6'], // Minggu & Sabtu
            ])
            ->assertRedirect(route('holidays.index'));

        $this->assertEquals(['0', '6'], Setting::get('weekly_holidays'));
    }

    public function test_admin_can_create_specific_holiday()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('holidays.store'), [
                'date' => '2026-08-17',
                'name' => 'Hari Kemerdekaan RI',
            ])
            ->assertRedirect(route('holidays.index'));

        $this->assertDatabaseHas('holidays', [
            'date' => '2026-08-17',
            'name' => 'Hari Kemerdekaan RI',
        ]);
    }

    public function test_cannot_create_duplicate_holiday_date()
    {
        $admin = $this->createAdminUser();

        Holiday::create([
            'date' => '2026-12-25',
            'name' => 'Hari Raya Natal',
        ]);

        $this->actingAs($admin)
            ->post(route('holidays.store'), [
                'date' => '2026-12-25',
                'name' => 'Hari Natal Kedua',
            ])
            ->assertSessionHasErrors(['date']);
    }

    public function test_admin_can_delete_holiday()
    {
        $admin = $this->createAdminUser();

        $holiday = Holiday::create([
            'date' => '2026-05-01',
            'name' => 'Hari Buruh',
        ]);

        $this->actingAs($admin)
            ->delete(route('holidays.destroy', $holiday))
            ->assertRedirect(route('holidays.index'));

        $this->assertDatabaseMissing('holidays', ['id' => $holiday->id]);
    }

    public function test_is_holiday_detects_weekly_and_specific_holidays()
    {
        Setting::set('weekly_holidays', ['0']); // Minggu libur

        // 2026-11-15 adalah hari Minggu
        $sunday = Carbon::parse('2026-11-15');
        $this->assertTrue(Holiday::isHoliday($sunday));
        $this->assertStringContainsString('Minggu', Holiday::getHolidayReason($sunday));

        // 2026-11-16 adalah hari Senin (bukan libur rutin)
        $monday = Carbon::parse('2026-11-16');
        $this->assertFalse(Holiday::isHoliday($monday));

        // Daftarkan hari Senin tsb sebagai libur khusus
        Holiday::create([
            'date' => '2026-11-16',
            'name' => 'Libur Toko Khusus',
        ]);

        $this->assertTrue(Holiday::isHoliday($monday));
        $this->assertEquals('Libur Toko Khusus', Holiday::getHolidayReason($monday));
    }

    public function test_holiday_is_not_counted_as_alpha_in_attendance_report()
    {
        $user = $this->createEmployeeUser();
        $employee = $user->employee;

        // Set 2026-11-01 sebagai hari libur khusus
        Holiday::create([
            'date' => '2026-11-01',
            'name' => 'Hari Libur Uji Coba',
        ]);

        Setting::set('weekly_holidays', []); // Tidak ada libur mingguan untuk isolasi tes

        $reportService = app(ReportService::class);
        $result = $reportService->getEmployeeAttendanceDetail($employee, '2026-11-01', '2026-11-01');

        $this->assertEquals(1, $result['summary']['libur']);
        $this->assertEquals(0, $result['summary']['alpha']);
        $this->assertEquals('libur', $result['days'][0]['status']);
        $this->assertEquals('Hari Libur Uji Coba', $result['days'][0]['keterangan']);
    }

    public function test_today_summary_counts_holiday_correctly()
    {
        $user = $this->createEmployeeUser();
        $today = Carbon::today()->toDateString();

        // Tandai hari ini sebagai libur khusus
        Holiday::create([
            'date' => $today,
            'name' => 'Toko Libur Hari Ini',
        ]);

        $attendanceService = app(AttendanceService::class);
        $summary = $attendanceService->getTodaySummary();

        $this->assertTrue($summary['is_holiday']);
        $this->assertEquals('Toko Libur Hari Ini', $summary['holiday_reason']);
        $this->assertEquals(1, $summary['libur']);
        $this->assertEquals(0, $summary['tidak_hadir']);
    }

    public function test_clock_page_shows_holiday_banner()
    {
        $user = $this->createEmployeeUser();
        $today = Carbon::today()->toDateString();

        Holiday::create([
            'date' => $today,
            'name' => 'Pesta Libur Nasional',
        ]);

        $this->actingAs($user)
            ->get(route('attendance.clock'))
            ->assertStatus(200)
            ->assertSee('Hari Ini Libur: Pesta Libur Nasional')
            ->assertSee('Karyawan tidak perlu melakukan presensi (Clock-In)');
    }
}
