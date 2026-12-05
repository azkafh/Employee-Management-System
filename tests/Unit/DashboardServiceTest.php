<?php

namespace Tests\Unit;

use App\Advancepayment;
use App\Leave;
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

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new DashboardService();

        $this->employee = User::forceCreate([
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

    private function makeLeave($from, $to, $approved)
    {
        return Leave::forceCreate([
            'employee_id' => $this->employee->id,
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
    public function it_counts_pending_leaves()
    {
        $before = $this->service->summary()['pending_leaves'];

        $this->makeLeave('2026-12-20', '2026-12-21', null);

        $this->assertEquals($before + 1, $this->service->summary()['pending_leaves']);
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
}