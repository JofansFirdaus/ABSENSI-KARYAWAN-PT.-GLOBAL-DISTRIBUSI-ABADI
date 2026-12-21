<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class PayrollController extends Controller
{
    public function index(): View
    {
        $payrollRecords = [
            [
                'name' => "Jofan's Firdaus",
                'period' => 'November 2026',
                'base_salary' => 5000000,
                'allowance' => 500000,
                'deduction' => 125000,
                'net_salary' => 5375000,
                'status' => 'Diproses',
            ],
            [
                'name' => 'Nabila Putri',
                'period' => 'November 2026',
                'base_salary' => 4800000,
                'allowance' => 650000,
                'deduction' => 100000,
                'net_salary' => 5350000,
                'status' => 'Dibayar',
            ],
            [
                'name' => 'Rizky Maulana',
                'period' => 'November 2026',
                'base_salary' => 4500000,
                'allowance' => 750000,
                'deduction' => 150000,
                'net_salary' => 5100000,
                'status' => 'Dibayar',
            ],
        ];
        $payrollTotal = collect($payrollRecords)->sum('net_salary');
        $pendingPayrollCount = collect($payrollRecords)->where('status', 'Diproses')->count();

        return view('payroll', compact('payrollRecords', 'payrollTotal', 'pendingPayrollCount'));
    }
}
