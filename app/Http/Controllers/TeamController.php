<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class TeamController extends Controller
{
    public function index(): View
    {
        $teamMembers = [
            [
                'name' => "Jofan's Firdaus",
                'email' => 'jofan.firdaus@example.test',
                'department' => 'Operasional',
                'position' => 'Staf',
                'attendance_status' => 'Hadir',
                'employment_status' => 'Aktif',
            ],
            [
                'name' => 'Nabila Putri',
                'email' => 'nabila.putri@example.test',
                'department' => 'Administrasi',
                'position' => 'Koordinator',
                'attendance_status' => 'Cuti',
                'employment_status' => 'Aktif',
            ],
            [
                'name' => 'Rizky Maulana',
                'email' => 'rizky.maulana@example.test',
                'department' => 'Gudang',
                'position' => 'Staf',
                'attendance_status' => 'Terlambat',
                'employment_status' => 'Aktif',
            ],
            [
                'name' => 'Dina Pratiwi',
                'email' => 'dina.pratiwi@example.test',
                'department' => 'Keuangan',
                'position' => 'Staf',
                'attendance_status' => 'Belum absen',
                'employment_status' => 'Aktif',
            ],
        ];
        $activeMembers = count(array_filter($teamMembers, function ($member) {
            return $member['employment_status'] === 'Aktif';
        }));
        $presentMembers = count(array_filter($teamMembers, function ($member) {
            return $member['attendance_status'] === 'Hadir';
        }));

        return view('team', compact('teamMembers', 'activeMembers', 'presentMembers'));
    }
}
