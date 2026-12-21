<?php

namespace Tests\Feature;

use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class DashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        $this->withSession(['attendance_session_key' => 'dashboard-test-session']);
    }

    public function test_dashboard_statistics_are_calculated_from_saved_records()
    {
        Attendance::create([
            'session_key' => 'dashboard-test-session',
            'work_date' => now()->toDateString(),
            'check_in_at' => now()->startOfDay()->addHours(8)->addMinutes(15),
            'check_out_at' => null,
        ]);

        $response = $this->get('/');

        $response->assertOk()
            ->assertViewHas('daysPresent', 1)
            ->assertViewHas('lateCount', 1)
            ->assertSee('location-map', false)
            ->assertSee('leaflet@1.9.4', false)
            ->assertViewHas('totalWorkdays', function ($totalWorkdays) {
                return $totalWorkdays > 0;
            });
    }

    public function test_schedule_page_shows_working_days_from_the_database()
    {
        $this->get('/schedule')
            ->assertOk()
            ->assertSee('Jadwal kerja')
            ->assertSee('Jadwal karyawan')
            ->assertSee("Jofan's Firdaus")
            ->assertSee('08:00–17:00')
            ->assertSee('Libur');
    }

    public function test_payroll_and_team_pages_show_dummy_tables()
    {
        $this->get('/payroll')
            ->assertOk()
            ->assertSee('Rincian penggajian')
            ->assertSee('Rp 5.375.000')
            ->assertSee('data contoh');

        $this->get('/team')
            ->assertOk()
            ->assertSee('Daftar anggota tim')
            ->assertSee("Jofan's Firdaus")
            ->assertSee('jofan.firdaus@example.test');
    }

    public function test_manual_attendance_form_saves_times_and_shows_success_notice()
    {
        $this->post('/attendance/check-in')
            ->assertRedirect('/');

        $attendanceData = [
            'session_key' => 'dashboard-test-session',
            'work_date' => now()->toDateString(),
            'check_in_at' => '08:15',
            'check_out_at' => '17:05',
        ];

        $this->post('/attendance', $attendanceData)
            ->assertRedirect('/')
            ->assertSessionHas('success', 'Data absensi berhasil disimpan.');

        $attendance = Attendance::where('session_key', 'dashboard-test-session')->firstOrFail();
        $this->assertDatabaseCount('attendances', 1);
        $this->assertSame('08:15', $attendance->check_in_at->format('H:i'));
        $this->assertSame('17:05', $attendance->check_out_at->format('H:i'));

        $this->get('/')
            ->assertOk()
            ->assertSee('Data absensi berhasil disimpan.')
            ->assertSee('notice-success', false);
    }

    public function test_employee_can_submit_a_leave_request()
    {
        $startDate = now()->addDay()->toDateString();

        $this->post('/requests', [
            'type' => 'cuti',
            'start_date' => $startDate,
            'end_date' => $startDate,
            'reason' => 'Keperluan keluarga',
        ])
            ->assertRedirect('/requests')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'session_key' => 'dashboard-test-session',
            'type' => 'cuti',
            'status' => 'pending',
        ]);

        $this->get('/requests')
            ->assertOk()
            ->assertSee('Keperluan keluarga')
            ->assertSee('Contoh pengajuan tim');
    }
}
