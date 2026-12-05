<?php

namespace App;

use Carbon\Carbon;
use Illuminate\Database\Eloquent\Model;

class Payroll extends Model
{
    const STATUS_DRAFT = 'draft';
    const STATUS_PAID  = 'paid';

    protected $fillable = [
        'employee_id', 'period_year', 'period_month',
        'base_salary', 'leave_days', 'leave_deduction',
        'tax_rate', 'tax_amount', 'advance_deduction',
        'net_salary', 'status', 'paid_at',
    ];

    protected $casts = [
        'paid_at' => 'datetime',
    ];

    public function employee()
    {
        return $this->belongsTo('App\User', 'employee_id');
    }

    public function scopeForPeriod($query, $year, $month)
    {
        return $query->where('period_year', $year)->where('period_month', $month);
    }

    public function designation()
    {
        return $this->hasOne('App\Designation', 'employee_id', 'employee_id');
    }
    
    public function getPeriodLabelAttribute()
    {
        return Carbon::create($this->period_year, $this->period_month, 1)->format('M Y');
    }
}