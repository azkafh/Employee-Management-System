<?php

namespace Tests\Unit;

use Tests\TestCase;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use App\Services\ManagesalaryService;
use App\Advancepayment;
use App\Leave;
use App\User;

class ManagesalaryServiceTest extends TestCase
{
    use DatabaseTransactions;

    protected $service;
    protected $employee;

    protected function setUp(): void
    {
        parent::setUp();
        $this->service = new ManagesalaryService();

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

    private function makeAdvance($date, $amount)
    {
        return Advancepayment::forceCreate([
            'employee_id' => $this->employee->id,
            'date'        => $date,
            'amount'      => $amount,
        ]);
    }

    private function makeLeave($type, $from, $to, $days, $reason, $approved)
    {
        return Leave::forceCreate([
            'employee_id' => $this->employee->id,
            'leave_type'  => $type,
            'date_from'   => $from,
            'date_to'     => $to,
            'days'        => $days,
            'reason'      => $reason,
            'is_approved' => $approved,
        ]);
    }

    /** @test */
    public function it_calculates_total_advance_payment_correctly()
    {
        $this->makeAdvance('2026-11-10', 500000);
        $this->makeAdvance('2026-11-15', 300000);

        $result = $this->service->getTotalAdvance($this->employee->id);

        $this->assertEquals(800000, $result->total);
    }

    /** @test */
    public function it_returns_all_advance_payments_without_date_filter()
    {
        $this->makeAdvance('2026-11-10', 500000);
        $this->makeAdvance('2026-11-15', 300000);

        $payments = $this->service->getAdvancePayments($this->employee->id, null, null);

        $this->assertCount(2, $payments);
    }

    /** @test */
    public function it_filters_advance_payments_by_date_range()
    {
        $this->makeAdvance('2026-11-10', 500000);
        $this->makeAdvance('2026-11-15', 300000);

        $filtered = $this->service->getAdvancePayments($this->employee->id, '2026-11-12', '2026-11-16');

        $this->assertCount(1, $filtered);
        $this->assertEquals(300000, $filtered->first()->amount);
    }

    /** @test */
    public function it_counts_only_approved_leaves()
    {
        $this->makeLeave('Sick Leave', '2026-11-01', '2026-11-02', 2, 'Demam', 1);
        $this->makeLeave('Casual Leave', '2026-11-05', '2026-11-05', 1, 'Urusan keluarga', 0);

        $approvedCount = $this->service->countApprovedLeaves($this->employee->id);

        $this->assertEquals(1, $approvedCount);
    }
}