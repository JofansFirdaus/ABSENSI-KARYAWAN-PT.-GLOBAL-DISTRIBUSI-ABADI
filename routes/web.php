<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\LeaveRequestController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ScheduleController;
use App\Http\Controllers\TeamController;

Route::get('/', [AttendanceController::class, 'index'])->name('attendance.index');
Route::post('/attendance/check-in', [AttendanceController::class, 'checkIn'])->name('attendance.check-in');
Route::post('/attendance/check-out', [AttendanceController::class, 'checkOut'])->name('attendance.check-out');
Route::post('/attendance', [AttendanceController::class, 'store'])->name('attendance.store');
Route::put('/attendance/{id}', [AttendanceController::class, 'update'])->name('attendance.update');
Route::delete('/attendance/{id}', [AttendanceController::class, 'destroy'])->name('attendance.destroy');
Route::get('/schedule', [ScheduleController::class, 'index'])->name('schedule.index');
Route::get('/requests', [LeaveRequestController::class, 'index'])->name('requests.index');
Route::post('/requests', [LeaveRequestController::class, 'store'])->name('requests.store');
Route::get('/payroll', [PayrollController::class, 'index'])->name('payroll.index');
Route::get('/team', [TeamController::class, 'index'])->name('team.index');