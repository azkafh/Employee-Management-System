<?php

namespace App\Services;

use App\Advancepayment;
use App\Leave;

class ManagesalaryService
{
    const LEAVE_APPROVED = 1;

    public function getAdvancePayments($employeeId, $from, $to)
    {
        if (empty($to) && empty($from)) {
            return Advancepayment::where('employee_id', $employeeId)->get();
        }

        if (empty($to)) {
            return Advancepayment::where('date', $from)
                ->where('employee_id', $employeeId);
        }

        return Advancepayment::whereBetween('date', [$from, $to])
            ->where('employee_id', $employeeId)
            ->get();
    }

    public function getTotalAdvance($employeeId)
    {
        $total = Advancepayment::where('employee_id', $employeeId)->sum('amount');

        return (object) ['total' => $total];
    }

    public function countApprovedLeaves($employeeId)
    {
        return Leave::where('employee_id', $employeeId)
            ->where('is_approved', self::LEAVE_APPROVED)
            ->count();
    }
}
