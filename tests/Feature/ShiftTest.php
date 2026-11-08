<?php

namespace Tests\Feature;

use App\Models\Employee;
use App\Models\Shift;
use App\Models\User;
use Spatie\Permission\Models\Role;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class ShiftTest extends TestCase
{
    use RefreshDatabase;

    private function createAdminUser(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('admin'));
        Employee::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'jabatan' => 'Owner',
            'no_kontak' => '08123456789',
            'tanggal_masuk' => '2024-01-01',
        ]);
        return $user;
    }

    private function createEmployeeUser(): User
    {
        $user = User::factory()->create();
        $user->assignRole(Role::findOrCreate('karyawan'));
        Employee::create([
            'user_id' => $user->id,
            'nama' => $user->name,
            'jabatan' => 'Staff',
            'no_kontak' => '08123456789',
            'tanggal_masuk' => '2024-01-01',
        ]);
        return $user;
    }

    public function test_admin_can_view_shifts_page()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->get(route('shifts.index'))
            ->assertOk();
    }

    public function test_karyawan_cannot_view_shifts_page()
    {
        $user = $this->createEmployeeUser();

        $this->actingAs($user)
            ->get(route('shifts.index'))
            ->assertForbidden();
    }

    public function test_admin_can_create_shift()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('shifts.store'), [
                'name' => 'Shift Pagi',
                'start_time' => '08:00',
                'end_time' => '17:00',
            ])->assertRedirect(route('shifts.index'));

        $this->assertDatabaseHas('shifts', [
            'name' => 'Shift Pagi',
        ]);
    }

    public function test_clock_in_requires_shift()
    {
        $user = $this->createEmployeeUser();

        Shift::create([
            'name' => 'Shift Pagi',
            'start_time' => '08:00',
            'end_time' => '17:00',
        ]);

        // Missing shift_id
        $this->actingAs($user)
            ->post(route('attendance.clock-in'))
            ->assertSessionHasErrors('shift_id');
            
        // With shift_id
        $this->actingAs($user)
            ->post(route('attendance.clock-in'), ['shift_id' => 1])
            ->assertRedirect(route('attendance.clock'));

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $user->employee->id,
            'shift_id' => 1,
            'status' => 'hadir',
        ]);
    }

    public function test_admin_can_create_longshift()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('shifts.store'), [
                'name' => 'Shift Full Day',
                'start_time' => '08:00',
                'end_time' => '22:00',
                'is_longshift' => '1',
            ])->assertRedirect(route('shifts.index'));

        $this->assertDatabaseHas('shifts', [
            'name' => 'Shift Full Day',
            'is_longshift' => 1,
        ]);
    }

    public function test_admin_can_update_shift_to_longshift()
    {
        $admin = $this->createAdminUser();

        $shift = Shift::create([
            'name' => 'Shift Normal',
            'start_time' => '08:00',
            'end_time' => '16:00',
            'is_longshift' => false,
        ]);

        $this->actingAs($admin)
            ->put(route('shifts.update', $shift), [
                'name' => 'Shift Normal Jadi Long',
                'start_time' => '08:00',
                'end_time' => '22:00',
                'is_longshift' => '1',
            ])->assertRedirect(route('shifts.index'));

        $shift->refresh();
        $this->assertSame('Shift Normal Jadi Long', $shift->name);
        $this->assertTrue($shift->is_longshift);
    }

    public function test_clock_in_with_longshift_records_correctly()
    {
        $user = $this->createEmployeeUser();

        $shift = Shift::create([
            'name' => 'Long Shift Akhir Pekan',
            'start_time' => '09:00',
            'end_time' => '23:00',
            'is_longshift' => true,
        ]);

        $this->actingAs($user)
            ->post(route('attendance.clock-in'), ['shift_id' => $shift->id])
            ->assertRedirect(route('attendance.clock'));

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $user->employee->id,
            'shift_id' => $shift->id,
            'status' => 'hadir',
        ]);

        $attendance = \App\Models\Attendance::where('employee_id', $user->employee->id)->first();
        $this->assertTrue($attendance->shift->is_longshift);
    }

    public function test_admin_can_create_holiday_shift()
    {
        $admin = $this->createAdminUser();

        $this->actingAs($admin)
            ->post(route('shifts.store'), [
                'name' => 'Shift Khusus Libur',
                'start_time' => '10:00',
                'end_time' => '18:00',
                'is_holiday' => '1',
            ])->assertRedirect(route('shifts.index'));

        $this->assertDatabaseHas('shifts', [
            'name' => 'Shift Khusus Libur',
            'is_holiday' => 1,
        ]);
    }

    public function test_admin_can_update_shift_to_holiday()
    {
        $admin = $this->createAdminUser();

        $shift = Shift::create([
            'name' => 'Shift Reguler Menjadi Libur',
            'start_time' => '09:00',
            'end_time' => '17:00',
            'is_holiday' => false,
        ]);

        $this->actingAs($admin)
            ->put(route('shifts.update', $shift), [
                'name' => 'Shift Reguler Menjadi Libur Updated',
                'start_time' => '09:00',
                'end_time' => '17:00',
                'is_holiday' => '1',
            ])->assertRedirect(route('shifts.index'));

        $shift->refresh();
        $this->assertSame('Shift Reguler Menjadi Libur Updated', $shift->name);
        $this->assertTrue($shift->is_holiday);
    }

    public function test_clock_in_with_holiday_shift_records_correctly()
    {
        $user = $this->createEmployeeUser();

        $shift = Shift::create([
            'name' => 'Shift Hari Raya',
            'start_time' => '10:00',
            'end_time' => '18:00',
            'is_holiday' => true,
        ]);

        $this->actingAs($user)
            ->post(route('attendance.clock-in'), ['shift_id' => $shift->id])
            ->assertRedirect(route('attendance.clock'));

        $this->assertDatabaseHas('attendances', [
            'employee_id' => $user->employee->id,
            'shift_id' => $shift->id,
            'status' => 'hadir',
        ]);

        $attendance = \App\Models\Attendance::where('employee_id', $user->employee->id)->first();
        $this->assertTrue($attendance->shift->is_holiday);
    }
}
