<?php

namespace Tests\Unit;

use App\Advancepayment;
use App\Leave;
use App\Payroll;
use App\Services\DashboardService;
use App\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class DashboardServiceTest extends TestCase
{
    use DatabaseTransactions;

    protected $service;
    protected $employee;

    private function makeUser()
    {
        return User::forceCreate([
            'username'  => 'tester_' . uniqid(),
            'email'     => uniqid('tester_') . '@example.com',
            'password'  => bcrypt('secret'),
            'role'      => 'employee',
            'salary'    => 5000000,
            'phone'     => 81234567890,
            'address'   => 'Jl. Testing No. 1',
            'gender'    => 'male',
            'dob'       => '2000-01-01',
            'join_date' => '2025-01-01',
            'job_type'  => 'full-time',
            'city'      => 'Surabaya',
            'age'       => 26,
        ]);
    }

    protected function setUp(): void
    {
        parent::setUp();
        $this->service  = new DashboardService();
        $this->employee = $this->makeUser();
    }

    private function makeLeave($from, $to, $approved, $employeeId = null)
    {
        return Leave::forceCreate([
            'employee_id' => $employeeId ?: $this->employee->id,
            'leave_type'  => 'Annual Leave',
            'date_from'   => $from,
            'date_to'     => $to,
            'days'        => 1,
            'reason'      => 'Testing',
            'is_approved' => $approved,
        ]);
    }

    /** @test */
    public function it_counts_only_approved_leaves_covering_today_as_on_leave()
    {
        $yesterday = Carbon::yesterday()->toDateString();
        $tomorrow  = Carbon::tomorrow()->toDateString();
        $before    = $this->service->summary()['on_leave_count'];

        $this->makeLeave('2020-01-01', '2020-01-02', 1);
        $this->makeLeave($yesterday, $tomorrow, null);
        $this->assertEquals($before, $this->service->summary()['on_leave_count']);

        $this->makeLeave($yesterday, $tomorrow, 1);
        $this->assertEquals($before + 1, $this->service->summary()['on_leave_count']);
    }

    /** @test */
    public function it_counts_pending_leaves_with_null_or_zero_but_not_rejected()
    {
        $before = $this->service->summary()['pending_leaves'];

        $this->makeLeave('2026-12-20', '2026-12-21', null);
        $this->makeLeave('2026-12-22', '2026-12-23', 0);
        $this->makeLeave('2026-12-24', '2026-12-25', 2);

        $this->assertEquals($before + 2, $this->service->summary()['pending_leaves']);
    }

    /** @test */
    public function it_sums_advance_payments_of_the_current_month_only()
    {
        $now    = Carbon::now();
        $before = $this->service->payrollSummary()['advance_total'];

        Advancepayment::forceCreate([
            'employee_id' => $this->employee->id,
            'date'        => $now->copy()->startOfMonth()->toDateString(),
            'amount'      => 400000,
        ]);
        Advancepayment::forceCreate([
            'employee_id' => $this->employee->id,
            'date'        => $now->copy()->startOfMonth()->subMonths(2)->toDateString(),
            'amount'      => 999999,
        ]);

        $this->assertEquals($before + 400000, $this->service->payrollSummary()['advance_total']);
    }

    /** @test */
    public function employee_summary_contains_only_the_employees_own_leaves()
    {
        $other = $this->makeUser();
        $today = Carbon::today()->toDateString();

        $this->makeLeave($today, $today, 1);
        $this->makeLeave($today, $today, 1, $other->id);

        $my = $this->service->employeeSummary($this->employee);

        $this->assertTrue($my['on_leave_today']);
        $this->assertCount(1, $my['recent_leaves']);
        $this->assertEquals($this->employee->id, $my['recent_leaves']->first()->employee_id);
    }

    /** @test */
    public function it_maps_the_leave_status_codes_used_by_the_leave_module()
    {
        $this->makeLeave('2026-12-01', '2026-12-01', 1);
        $this->makeLeave('2026-12-02', '2026-12-02', 2);
        $this->makeLeave('2026-12-03', '2026-12-03', null);
        $this->makeLeave('2026-12-04', '2026-12-04', 0);

        $statuses = $this->service->employeeSummary($this->employee)['recent_leaves']
            ->pluck('status', 'date_from')->all();

        $this->assertEquals('approved', $statuses['2026-12-01']);
        $this->assertEquals('rejected', $statuses['2026-12-02']);
        $this->assertEquals('pending',  $statuses['2026-12-03']);
        $this->assertEquals('pending',  $statuses['2026-12-04']);
    }

    /** @test */
    public function it_reports_the_employees_payroll_for_the_current_month()
    {
        $now = Carbon::now();
        $this->assertNull($this->service->employeeSummary($this->employee)['payroll']);

        Payroll::forceCreate([
            'employee_id'  => $this->employee->id,
            'period_year'  => $now->year,
            'period_month' => $now->month,
            'base_salary'  => 5000000,
            'tax_rate'     => 0.01,
            'tax_amount'   => 50000,
            'net_salary'   => 4950000,
            'status'       => Payroll::STATUS_PAID,
            'paid_at'      => $now,
        ]);

        $payroll = $this->service->employeeSummary($this->employee)['payroll'];

        $this->assertEquals(Payroll::STATUS_PAID, $payroll->status);
    }
}