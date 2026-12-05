<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

class DropSalariesAndManagesalariesTables extends Migration
{
    public function up()
    {
        Schema::dropIfExists('salaries');
        Schema::dropIfExists('managesalaries');
    }

    public function down()
    {
        Schema::create('salaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->unsignedBigInteger('employee_id');
            $table->bigInteger('salary_amount');
            $table->foreign('employee_id')->references('id')->on('users');
            $table->timestamps();
        });

        Schema::create('managesalaries', function (Blueprint $table) {
            $table->bigIncrements('id');
            $table->string('employee_name');
            $table->string('designation_type');
            $table->string('working_days');
            $table->string('tax');
            $table->string('gross_salary');
            $table->timestamps();
        });
    }
}