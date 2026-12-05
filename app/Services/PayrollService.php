<?php

namespace App\Services;

use App\Payroll;
use App\User;
use DomainException;

class PayrollService
{
    private $salaryService;
    private $calculator;

    public function __construct(ManagesalaryService $salaryService)
    {
        $this->salaryService = $salaryService;
        $this->calculator    = new PayrollCalculator(
            config('payroll.working_days'),
            config('payroll.tax_rate')
        );
    }

    public function calculateFor(User $employee, $year, $month)
    {
        return $this->calculator->calculate(
            $employee->salary ?: 0,
            $this->salaryService->countApprovedLeaves($employee->id, $year, $month),
            $this->salaryService->getTotalAdvance($employee->id, $year, $month)->total
        );
    }

    public function generate(User $employee, $year, $month)
    {
        if ((float) $employee->salary <= 0) {
            throw new DomainException('Employee has no salary set. Set it in User Management first.');
        }

        $payroll = Payroll::where('employee_id', $employee->id)->forPeriod($year, $month)->first();

        if ($payroll && $payroll->status === Payroll::STATUS_PAID) {
            throw new DomainException('Payroll for this period has already been paid.');
        }

        $result = $this->calculateFor($employee, $year, $month);

        $payroll = $payroll ?: new Payroll([
            'employee_id'  => $employee->id,
            'period_year'  => $year,
            'period_month' => $month,
        ]);

        $payroll->fill($result + ['status' => Payroll::STATUS_DRAFT])->save();

        return $payroll;
    }

    public function markPaid(Payroll $payroll)
    {
        if ($payroll->status !== Payroll::STATUS_PAID) {
            $payroll->status  = Payroll::STATUS_PAID;
            $payroll->paid_at = now();
            $payroll->save();
        }

        return $payroll;
    }
}