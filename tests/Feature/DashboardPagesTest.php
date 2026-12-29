<?php

namespace Tests\Feature;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Providers\AppServiceProvider;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\URL;
use Tests\TestCase;

class DashboardPagesTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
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
            ->assertSee('leaflet/1.9.4', false)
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
        $this->post('/attendance/check-in', [
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-selfie'),
            'latitude' => '-6.2383',
            'longitude' => '106.9756',
        ])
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
            ->assertSee('action="' . route('attendance.store') . '"', false)
            ->assertSee('method="POST"', false)
            ->assertSee('name="_token"', false)
            ->assertSee('type="submit"', false)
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

    public function test_apps_script_app_is_embedded_on_the_domain_route()
    {
        config(['apps_script.url' => 'https://script.google.com/macros/s/test-deployment/exec']);

        $this->get('/absensi-gda')
            ->assertOk()
            ->assertSee('https://script.google.com/macros/s/test-deployment/exec', false)
            ->assertSee('window.location.replace', false)
            ->assertSee('Buka Absensi GDA', false)
            ->assertSee('Absensi GDA', false);

        $this->get('/apps-script')
            ->assertRedirect('/absensi-gda');
    }

    public function test_apps_script_url_and_camera_modal_are_configured()
    {
        $this->assertSame(
            'https://script.google.com/macros/s/AKfycbxdtK52Gpe7pnK9fo9oD2k0rVTdJ-zAdAZSoi0CpieshfZCeEXzrCkypURKQtIKQPg6qw/exec',
            config('apps_script.url')
        );

        $this->get('/')
            ->assertOk()
            ->assertSee('z-index: 9999;', false)
            ->assertSee('z-index: 1;', false)
            ->assertSee('autoplay playsinline muted', false);
    }

    public function test_production_domain_routes_force_https_urls()
    {
        $this->app['env'] = 'local';
        config(['app.url' => 'http://ptglobaldistribusiabadi.my.id']);
        URL::forceScheme('http');

        (new AppServiceProvider($this->app))->boot();

        $this->assertStringStartsWith(
            'https://',
            route('attendance.check-out')
        );

        URL::forceScheme(null);
    }

    public function test_admin_can_approve_and_reject_leave_requests()
    {
        $approvedRequest = LeaveRequest::create([
            'session_key' => 'dashboard-test-session',
            'type' => 'cuti',
            'start_date' => now()->addDay(),
            'end_date' => now()->addDay(),
            'reason' => 'Keperluan keluarga',
            'status' => 'pending',
        ]);
        $rejectedRequest = LeaveRequest::create([
            'session_key' => 'dashboard-test-session',
            'type' => 'izin',
            'start_date' => now()->addDays(2),
            'end_date' => now()->addDays(2),
            'reason' => 'Pemeriksaan kesehatan',
            'status' => 'pending',
        ]);

        $this->get('/admin/requests')
            ->assertOk()
            ->assertSee('Approval pengajuan')
            ->assertSee('Keperluan keluarga');

        $this->post('/admin/requests/' . $approvedRequest->id . '/approve')
            ->assertRedirect('/admin/requests')
            ->assertSessionHas('success');
        $this->post('/admin/requests/' . $rejectedRequest->id . '/reject')
            ->assertRedirect('/admin/requests')
            ->assertSessionHas('success');

        $this->assertDatabaseHas('leave_requests', [
            'id' => $approvedRequest->id,
            'status' => 'approved',
        ]);
        $this->assertDatabaseHas('leave_requests', [
            'id' => $rejectedRequest->id,
            'status' => 'rejected',
        ]);
    }
}
