<?php

namespace App\Http\Controllers;

use App\Models\WorkSchedule;
use Illuminate\View\View;

class ScheduleController extends Controller
{
    public function index(): View
    {
        $dayNames = [
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
        ];
        $savedSchedules = WorkSchedule::all()->keyBy('day_of_week');
        $weekSchedules = collect([1, 2, 3, 4, 5, 6, 0])->map(function ($day) use ($dayNames, $savedSchedules) {
            $schedule = $savedSchedules->get($day);

            return [
                'day' => $dayNames[$day],
                'is_working' => $schedule ? $schedule->is_working : false,
                'start_time' => $schedule ? substr($schedule->start_time, 0, 5) : null,
                'end_time' => $schedule ? substr($schedule->end_time, 0, 5) : null,
            ];
        });
        $workingDayCount = $weekSchedules->where('is_working', true)->count();
        $sampleShiftRows = [
            ['name' => "Jofan's Firdaus", 'department' => 'Operasional', 'days' => 'Senin–Jumat', 'hours' => '08:00–17:00', 'status' => 'Aktif'],
            ['name' => 'Nabila Putri', 'department' => 'Administrasi', 'days' => 'Senin–Jumat', 'hours' => '09:00–18:00', 'status' => 'Aktif'],
            ['name' => 'Rizky Maulana', 'department' => 'Gudang', 'days' => 'Senin–Sabtu', 'hours' => '08:00–16:00', 'status' => 'Aktif'],
        ];

        return view('schedule', compact('weekSchedules', 'workingDayCount', 'sampleShiftRows'));
    }
}
