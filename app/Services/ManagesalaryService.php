<?php

namespace App\Services;

use App\Advancepayment;
use App\Leave;

class ManagesalaryService
{
    public function getAdvancePayments($employeeId, $from = null, $to = null)
    {
        $query = Advancepayment::where('employee_id', $employeeId);

        if (!empty($from)) {
            $query->whereDate('date', '>=', $from);
        }

        if (!empty($to)) {
            $query->whereDate('date', '<=', $to);
        }

        return $query->orderBy('date')->get();
    }

    public function getTotalAdvance($employeeId)
    {
        $total = Advancepayment::where('employee_id', $employeeId)->sum('amount');

        return (object) ['total' => $total];
    }

    public function countApprovedLeaves($employeeId)
    {
        return (int) Leave::approved()
            ->where('employee_id', $employeeId)
            ->sum('days');
    }
}