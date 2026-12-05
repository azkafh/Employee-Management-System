<?php

namespace App;

use Illuminate\Database\Eloquent\Model;

class Advancepayment extends Model
{
    protected $fillable = ['employee_id', 'date', 'amount'];

    public function employees()
    {
        return $this->belongsTo('App\User', 'employee_id');
    }
}