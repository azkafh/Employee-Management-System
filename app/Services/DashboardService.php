<?php

namespace App\Services;

use App\Advancepayment;
use App\Designation;
use App\Leave;
use App\Payroll;
use App\User;
use Carbon\Carbon;

class DashboardService
{
    public function summary()
    {
        $today = Carbon::today()->toDateString();

        $onLeave = Leave::with('users')
            ->approved()
            ->where('date_from', '<=', $today)
            ->where('date_to', '>=', $today)
            ->orderBy('date_to')
            ->get();

        return [
            'employees'       => User::count(),
            'designations'    => Designation::distinct()->count('designation_type'),
            'approved_leaves' => Leave::approved()->count(),
            'pending_leaves'  => Leave::whereNull('is_approved')->count(),
            'on_leave'        => $onLeave,
            'on_leave_count'  => $onLeave->unique('employee_id')->count(),
        ];
    }

    public function payrollSummary()
    {
        $now = Carbon::now();

        return [
            'period'        => $now->format('M Y'),
            'payroll_paid'  => Payroll::forPeriod($now->year, $now->month)
                                    ->where('status', Payroll::STATUS_PAID)->count(),
            'payroll_draft' => Payroll::forPeriod($now->year, $now->month)
                                    ->where('status', Payroll::STATUS_DRAFT)->count(),
            'advance_total' => (float) Advancepayment::whereYear('date', $now->year)
                                    ->whereMonth('date', $now->month)->sum('amount'),
        ];
    }
}