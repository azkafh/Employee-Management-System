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

    public function getTotalAdvance($employeeId, $year = null, $month = null)
    {
        $query = Advancepayment::where('employee_id', $employeeId);
        
        if ($year && $month) {
            $query->whereYear('date', $year)->whereMonth('date', $month);
        }
        
        return (object) ['total' => $query->sum('amount')];
    }
    
    public function countApprovedLeaves($employeeId, $year = null, $month = null)
    {
        $query = Leave::approved()->where('employee_id', $employeeId);
        
        if ($year && $month) {
            $query->whereYear('date_from', $year)->whereMonth('date_from', $month);
        }
        
        return (int) $query->sum('days');
    }
}