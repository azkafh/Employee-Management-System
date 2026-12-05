<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreAdvanceRequest extends FormRequest
{
    public function authorize()
    {
        return $this->user() && $this->user()->role === 'admin';
    }

    public function rules()
    {
        return [
            'employee_id' => 'required|exists:users,id',
            'date'        => 'required|date',
            'amount'      => 'required|numeric|min:1',
        ];
    }
}