<?php

namespace App\Http\Controllers;

use App\Models\LeaveRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class LeaveRequestController extends Controller
{
    protected function sessionKey(): string
    {
        $ip = request()->ip() ?? 'local';

        return session('attendance_session_key', 'guest-' . $ip);
    }

    public function index(): View
    {
        $sessionKey = $this->sessionKey();
        $leaveRequests = LeaveRequest::where('session_key', $sessionKey)
            ->latest()
            ->get();
        $usedLeaveDays = LeaveRequest::where('session_key', $sessionKey)
            ->where('status', 'approved')
            ->whereYear('start_date', now()->year)
            ->get(['start_date', 'end_date'])
            ->sum(function ($leaveRequest) {
                $workingDays = 0;
                $date = $leaveRequest->start_date->copy();

                while ($date->lte($leaveRequest->end_date)) {
                    if ($date->isWeekday()) {
                        $workingDays++;
                    }

                    $date->addDay();
                }

                return $workingDays;
            });
        $remainingLeaveDays = max(0, config('attendance.annual_leave_days') - $usedLeaveDays);
        $sampleRequests = [
            ['name' => 'Nabila Putri', 'type' => 'Cuti', 'dates' => '16–17 Nov 2026', 'reason' => 'Keperluan keluarga', 'status' => 'Menunggu'],
            ['name' => 'Rizky Maulana', 'type' => 'Izin', 'dates' => '12 Nov 2026', 'reason' => 'Pemeriksaan kesehatan', 'status' => 'Disetujui'],
            ['name' => 'Dina Pratiwi', 'type' => 'Cuti', 'dates' => '23 Nov 2026', 'reason' => 'Keperluan pribadi', 'status' => 'Ditolak'],
        ];

        return view('requests', compact('leaveRequests', 'remainingLeaveDays', 'sampleRequests'));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'type' => 'required|in:cuti,izin',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'required|string|max:1000',
        ]);

        LeaveRequest::create(array_merge($validated, [
            'session_key' => $this->sessionKey(),
            'status' => 'pending',
        ]));

        return redirect()->route('requests.index')->with('success', 'Pengajuan berhasil dikirim.');
    }

    public function adminIndex(): View
    {
        $leaveRequests = LeaveRequest::latest()->get();
        $pendingCount = $leaveRequests->where('status', 'pending')->count();
        $approvedCount = $leaveRequests->where('status', 'approved')->count();

        return view('admin-requests', compact('leaveRequests', 'pendingCount', 'approvedCount'));
    }

    public function approve(LeaveRequest $leaveRequest): RedirectResponse
    {
        return $this->updateStatus($leaveRequest, 'approved', 'Pengajuan berhasil disetujui.');
    }

    public function reject(LeaveRequest $leaveRequest): RedirectResponse
    {
        return $this->updateStatus($leaveRequest, 'rejected', 'Pengajuan berhasil ditolak.');
    }

    protected function updateStatus(LeaveRequest $leaveRequest, string $status, string $message): RedirectResponse
    {
        if ($leaveRequest->status !== 'pending') {
            return redirect()->route('admin.requests.index')->with(
                'error',
                'Pengajuan ini sudah diproses dan tidak dapat diubah.'
            );
        }

        $leaveRequest->update(['status' => $status]);

        return redirect()->route('admin.requests.index')->with('success', $message);
    }
}
