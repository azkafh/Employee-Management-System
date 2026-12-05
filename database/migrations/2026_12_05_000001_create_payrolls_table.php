<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class CreatePayrollsTable extends Migration
{
    public function up()
    {
        Schema::create('payrolls', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('employee_id');
            $table->unsignedSmallInteger('period_year');
            $table->unsignedTinyInteger('period_month');

            $table->decimal('base_salary', 15, 2);
            $table->unsignedInteger('leave_days')->default(0);
            $table->decimal('leave_deduction', 15, 2)->default(0);
            $table->decimal('tax_rate', 5, 4);
            $table->decimal('tax_amount', 15, 2)->default(0);
            $table->decimal('advance_deduction', 15, 2)->default(0);
            $table->decimal('net_salary', 15, 2);

            $table->string('status', 20)->default('draft');
            $table->timestamp('paid_at')->nullable();
            $table->timestamps();

            $table->foreign('employee_id')->references('id')->on('users');
            $table->unique(['employee_id', 'period_year', 'period_month']);
        });
    }

    public function down()
    {
        Schema::dropIfExists('payrolls');
    }
}