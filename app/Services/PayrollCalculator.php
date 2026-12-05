<?php

namespace App\Services;

use InvalidArgumentException;

class PayrollCalculator
{
    private $workingDays;
    private $taxRate;

    public function __construct($workingDays = 30, $taxRate = 0.01)
    {
        if ($workingDays <= 0) {
            throw new InvalidArgumentException('Working days must be greater than zero.');
        }
        if ($taxRate < 0 || $taxRate > 1) {
            throw new InvalidArgumentException('Tax rate must be between 0 and 1.');
        }

        $this->workingDays = (int) $workingDays;
        $this->taxRate     = (float) $taxRate;
    }

    public function calculate($baseSalary, $leaveDays, $advanceTotal)
    {
        foreach (['baseSalary' => $baseSalary, 'leaveDays' => $leaveDays, 'advanceTotal' => $advanceTotal] as $name => $value) {
            if (!is_numeric($value) || $value < 0) {
                throw new InvalidArgumentException("$name must be a non-negative number.");
            }
        }

        $baseSalary   = (float) $baseSalary;
        $leaveDays    = (float) $leaveDays;
        $advanceTotal = (float) $advanceTotal;

        $perDayRate     = $baseSalary / $this->workingDays;
        $leaveDeduction = round($perDayRate * $leaveDays, 2);
        $taxAmount      = round($baseSalary * $this->taxRate, 2);
        $netSalary      = round($baseSalary - $leaveDeduction - $taxAmount - $advanceTotal, 2);

        return [
            'base_salary'       => round($baseSalary, 2),
            'leave_days'        => $leaveDays,
            'leave_deduction'   => $leaveDeduction,
            'tax_rate'          => $this->taxRate,
            'tax_amount'        => $taxAmount,
            'advance_deduction' => round($advanceTotal, 2),
            'net_salary'        => $netSalary,
        ];
    }
}