<?php

namespace Tests\Feature;

use App\Models\Attendance;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class AttendanceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();

        Storage::fake('public');
        $this->withSession(['attendance_session_key' => 'attendance-test-session']);
    }

    public function test_employee_can_check_in_and_check_out_once_per_day()
    {
        $this->get('/')
            ->assertOk()
            ->assertSee('Dashboard Absensi')
            ->assertSee('Absen masuk');

        $this->post('/attendance/check-in', $this->attendanceEvidence())
            ->assertRedirect('/')
            ->assertSessionHas('success', function ($message) {
                return preg_match('/Absen masuk berhasil dicatat pukul \d{2}:\d{2} WIB\./', $message) === 1;
            });

        $this->assertDatabaseCount('attendances', 1);
        $this->assertNotNull(Attendance::first()->check_in_at);
        Storage::disk('public')->assertExists(Attendance::first()->photo_in);

        $this->get('/')
            ->assertOk()
            ->assertSee('Sudah absen masuk')
            ->assertSee('Absen pulang');

        $this->post('/attendance/check-in', $this->attendanceEvidence())
            ->assertRedirect('/')
            ->assertSessionHas('error');
        $this->assertDatabaseCount('attendances', 1);

        $this->post('/attendance/check-out', $this->attendanceEvidence())
            ->assertRedirect('/')
            ->assertSessionHas('success', function ($message) {
                return preg_match('/Absen pulang berhasil dicatat pukul \d{2}:\d{2} WIB\./', $message) === 1;
            });

        $this->assertNotNull(Attendance::first()->refresh()->check_out_at);
        Storage::disk('public')->assertExists(Attendance::first()->photo_out);

        $this->get('/')
            ->assertOk()
            ->assertSee('Absensi hari ini selesai');

        $this->post('/attendance/check-out', $this->attendanceEvidence())
            ->assertRedirect('/')
            ->assertSessionHas('error');
        $this->assertDatabaseCount('attendances', 1);
    }

    public function test_employee_cannot_check_out_before_checking_in()
    {
        $this->post('/attendance/check-out')
            ->assertRedirect('/')
            ->assertSessionHas('error');

        $this->assertDatabaseCount('attendances', 0);
    }

    protected function attendanceEvidence(): array
    {
        return [
            'photo' => 'data:image/jpeg;base64,' . base64_encode('test-selfie'),
            'latitude' => '-6.2383',
            'longitude' => '106.9756',
        ];
    }
}
