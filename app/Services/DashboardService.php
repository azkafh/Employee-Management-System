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
            'pending_leaves'  => $this->pendingLeavesQuery()->count(),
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

    public function employeeSummary(User $user)
    {
        $today = Carbon::today()->toDateString();
        $now   = Carbon::now();

        $recent = Leave::where('employee_id', $user->id)
            ->orderBy('date_from', 'desc')
            ->take(5)
            ->get()
            ->map(function ($leave) {
                $leave->status = self::leaveStatus($leave->is_approved);
                return $leave;
            });

        return [
            'on_leave_today' => Leave::approved()
                ->where('employee_id', $user->id)
                ->where('date_from', '<=', $today)
                ->where('date_to', '>=', $today)
                ->exists(),
            'pending_leaves' => $this->pendingLeavesQuery()->where('employee_id', $user->id)->count(),
            'recent_leaves'  => $recent,
            'payroll'        => Payroll::where('employee_id', $user->id)
                ->forPeriod($now->year, $now->month)
                ->first(),
            'period'         => $now->format('M Y'),
        ];
    }

    public static function leaveStatus($isApproved)
    {
        if ($isApproved === null) {
            return 'pending';
        }

        switch ((int) $isApproved) {
            case 1:  return 'approved';
            case 2:  return 'rejected';
            default: return 'pending';
        }
    }

    private function pendingLeavesQuery()
    {
        return Leave::where(function ($q) {
            $q->whereNull('is_approved')->orWhere('is_approved', 0);
        });
    }
}