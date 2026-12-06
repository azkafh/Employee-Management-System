<?php

namespace Tests\Unit;

use App\Services\PayrollCalculator;
use InvalidArgumentException;
use PHPUnit\Framework\TestCase;

class PayrollCalculatorTest extends TestCase
{
    /** @test */
    public function it_deducts_only_tax_when_no_leave_and_no_advance()
    {
        $result = (new PayrollCalculator(30, 0.01))->calculate(3000000, 0, 0);

        $this->assertEquals(30000, $result['tax_amount'], '', 0.01);
        $this->assertEquals(0, $result['leave_deduction'], '', 0.01);
        $this->assertEquals(2970000, $result['net_salary'], '', 0.01);
    }

    /** @test */
    public function it_applies_leave_tax_and_advance_together()
    {
        // 5.000.000 / 30 = 166.666,67 per hari; 2 hari cuti = 333.333,33
        $result = (new PayrollCalculator(30, 0.01))->calculate(5000000, 2, 800000);

        $this->assertEquals(333333.33, $result['leave_deduction'], '', 0.01);
        $this->assertEquals(50000, $result['tax_amount'], '', 0.01);
        $this->assertEquals(800000, $result['advance_deduction'], '', 0.01);
        $this->assertEquals(3816666.67, $result['net_salary'], '', 0.01);
    }

    /** @test */
    public function it_respects_custom_working_days_and_tax_rate()
    {
        // 5.200.000 / 26 = 200.000 per hari; 3 hari = 600.000; pajak 5% = 260.000
        $result = (new PayrollCalculator(26, 0.05))->calculate(5200000, 3, 0);

        $this->assertEquals(600000, $result['leave_deduction'], '', 0.01);
        $this->assertEquals(260000, $result['tax_amount'], '', 0.01);
        $this->assertEquals(4340000, $result['net_salary'], '', 0.01);
    }

    /** @test */
    public function it_rejects_negative_inputs()
    {
        $this->expectException(InvalidArgumentException::class);

        (new PayrollCalculator())->calculate(-1, 0, 0);
    }

    /** @test */
    public function it_rejects_zero_working_days()
    {
        $this->expectException(InvalidArgumentException::class);

        new PayrollCalculator(0, 0.01);
    }
}