<?php

namespace App\Http\Controllers;

use App\Models\Attendance;
use App\Models\LeaveRequest;
use App\Models\WorkSchedule;
use Carbon\Carbon;
use Carbon\CarbonPeriod;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AttendanceController extends Controller
{
    protected function sessionKey(): string
    {
        $ip = request()->ip() ?? 'local';

        return session('attendance_session_key', 'guest-' . $ip);
    }

    public function index(): View
    {
        $sessionKey = $this->sessionKey();
        $today = Carbon::today();
        $attendance = Attendance::where('session_key', $sessionKey)
            ->whereDate('work_date', $today->toDateString())
            ->first();

        $attendanceRecords = Attendance::latest('work_date')
            ->get();

        $recentAttendances = $attendanceRecords->take(10);
        $editingAttendance = Attendance::find(request()->query('edit'));
        $workingDays = WorkSchedule::where('is_working', true)
            ->pluck('day_of_week')
            ->map(function ($day) {
                return (int) $day;
            })
            ->all();
        $totalWorkdays = 0;
        $date = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();

        while ($date->lte($monthEnd)) {
            if (in_array($date->dayOfWeek, $workingDays, true)) {
                $totalWorkdays++;
            }

            $date->addDay();
        }

        $monthlyAttendances = Attendance::where('session_key', $sessionKey)
            ->whereBetween('work_date', [
                $today->copy()->startOfMonth()->toDateString(),
                $today->copy()->endOfMonth()->toDateString(),
            ]);
        $daysPresent = (clone $monthlyAttendances)
            ->whereNotNull('check_in_at')
            ->distinct()
            ->count('work_date');
        $lateCount = (clone $monthlyAttendances)
            ->whereNotNull('check_in_at')
            ->whereTime('check_in_at', '>', config('attendance.shift_start_time'))
            ->count();

        $approvedLeaveRequests = LeaveRequest::where('session_key', $sessionKey)
            ->where('status', 'approved')
            ->whereYear('start_date', $today->year)
            ->get(['start_date', 'end_date']);
        $usedLeaveDays = $approvedLeaveRequests->sum(function ($leaveRequest) use ($workingDays) {
            $leaveDays = 0;

            foreach (CarbonPeriod::create($leaveRequest->start_date, $leaveRequest->end_date) as $leaveDate) {
                if (in_array($leaveDate->dayOfWeek, $workingDays, true)) {
                    $leaveDays++;
                }
            }

            return $leaveDays;
        });
        $remainingLeaveDays = max(0, config('attendance.annual_leave_days') - $usedLeaveDays);

        return view('attendance', compact(
            'attendance',
            'recentAttendances',
            'attendanceRecords',
            'editingAttendance',
            'totalWorkdays',
            'daysPresent',
            'lateCount',
            'remainingLeaveDays'
        ));
    }

    public function checkIn(Request $request): RedirectResponse
    {
        $sessionKey = $this->sessionKey();
        $today = Carbon::today();

        $attendance = Attendance::where('session_key', $sessionKey)
            ->whereDate('work_date', $today)
            ->first();

        if ($attendance && $attendance->check_in_at) {
            return redirect()->route('attendance.index')->with('error', 'Anda sudah absen masuk hari ini.');
        }

        $validated = $this->validateAttendanceEvidence($request);
        $photoPath = $this->storeAttendancePhoto($validated['photo'], $sessionKey, 'in');
        $attendanceData = [
            'check_in_at' => now(),
            'check_out_at' => null,
            'photo_in' => $photoPath,
            'latitude_in' => $validated['latitude'],
            'longitude_in' => $validated['longitude'],
        ];

        if ($attendance) {
            $attendance->update($attendanceData);
        } else {
            Attendance::create(array_merge($attendanceData, [
                'session_key' => $sessionKey,
                'work_date' => $today->toDateString(),
            ]));
        }

        return redirect()->route('attendance.index')->with(
            'success',
            'Absen masuk berhasil dicatat pukul ' . now()->format('H:i') . ' WIB.'
        );
    }

    public function checkOut(Request $request): RedirectResponse
    {
        $sessionKey = $this->sessionKey();
        $today = Carbon::today();

        $attendance = Attendance::where('session_key', $sessionKey)
            ->whereDate('work_date', $today)
            ->first();

        if (!$attendance || !$attendance->check_in_at) {
            return redirect()->route('attendance.index')->with('error', 'Anda belum absen masuk hari ini.');
        }

        if ($attendance->check_out_at) {
            return redirect()->route('attendance.index')->with('error', 'Anda sudah absen pulang hari ini.');
        }

        $validated = $this->validateAttendanceEvidence($request);
        $photoPath = $this->storeAttendancePhoto($validated['photo'], $sessionKey, 'out');
        $attendance->update([
            'check_out_at' => now(),
            'photo_out' => $photoPath,
            'latitude_out' => $validated['latitude'],
            'longitude_out' => $validated['longitude'],
        ]);

        return redirect()->route('attendance.index')->with(
            'success',
            'Absen pulang berhasil dicatat pukul ' . now()->format('H:i') . ' WIB.'
        );
    }

    public function checkOutViaGet(): RedirectResponse
    {
        return redirect()->route('attendance.index')->with(
            'error',
            'Absen pulang harus dilakukan melalui tombol Absen pulang.'
        );
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'session_key' => 'required|string|max:64',
            'work_date' => 'required|date',
            'check_in_at' => 'required|date_format:H:i',
            'check_out_at' => 'nullable|date_format:H:i',
        ]);

        $checkInAt = Carbon::parse($validated['work_date'] . ' ' . $validated['check_in_at'])->toDateTimeString();
        $checkOutAt = !empty($validated['check_out_at'])
            ? Carbon::parse($validated['work_date'] . ' ' . $validated['check_out_at'])->toDateTimeString()
            : null;

        $attendanceData = [
            'check_in_at' => $checkInAt,
            'check_out_at' => $checkOutAt,
        ];
        $attendance = Attendance::where('session_key', $validated['session_key'])
            ->whereDate('work_date', $validated['work_date'])
            ->first();

        if ($attendance) {
            $attendance->update($attendanceData);
        } else {
            Attendance::create(array_merge($attendanceData, [
                'session_key' => $validated['session_key'],
                'work_date' => $validated['work_date'],
            ]));
        }

        return redirect()->back()->with('success', 'Data absensi berhasil disimpan.');
    }

    public function update(Request $request, $id): RedirectResponse
    {
        $attendance = Attendance::findOrFail($id);

        $validated = $request->validate([
            'session_key' => 'required|string|max:64',
            'work_date' => 'required|date',
            'check_in_at' => 'required|date_format:H:i',
            'check_out_at' => 'nullable|date_format:H:i',
        ]);

        $checkInAt = Carbon::parse($validated['work_date'] . ' ' . $validated['check_in_at'])->toDateTimeString();
        $checkOutAt = !empty($validated['check_out_at'])
            ? Carbon::parse($validated['work_date'] . ' ' . $validated['check_out_at'])->toDateTimeString()
            : null;

        $attendance->update([
            'session_key' => $validated['session_key'],
            'work_date' => $validated['work_date'],
            'check_in_at' => $checkInAt,
            'check_out_at' => $checkOutAt,
        ]);

        return redirect()->back()->with('success', 'Data absensi berhasil diperbarui.');
    }

    public function destroy($id): RedirectResponse
    {
        Attendance::findOrFail($id)->delete();

        return redirect()->back()->with('success', 'Data absensi berhasil dihapus.');
    }

    protected function validateAttendanceEvidence(Request $request): array
    {
        $validated = $request->validate([
            'photo' => ['required', 'string', 'max:7000000', 'regex:/^data:image\/jpeg;base64,/'],
            'latitude' => ['required', 'numeric', 'between:-90,90'],
            'longitude' => ['required', 'numeric', 'between:-180,180'],
        ]);

        if (base64_decode(substr($validated['photo'], strlen('data:image/jpeg;base64,')), true) === false) {
            throw ValidationException::withMessages([
                'photo' => 'Data selfie tidak valid.',
            ]);
        }

        return $validated;
    }

    protected function storeAttendancePhoto(string $photo, string $sessionKey, string $type): string
    {
        $encodedPhoto = substr($photo, strlen('data:image/jpeg;base64,'));
        $photoData = base64_decode($encodedPhoto, true);
        $path = 'attendance/' . Str::slug($sessionKey) . '/' . $type . '-' . now()->format('Y-m-d-His') . '-' . Str::uuid() . '.jpg';

        if ($photoData === false || !Storage::disk('public')->put($path, $photoData)) {
            throw ValidationException::withMessages([
                'photo' => 'Foto selfie gagal disimpan. Silakan coba lagi.',
            ]);
        }

        return $path;
    }
}