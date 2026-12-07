<?php

namespace App\Http\Requests;

use App\Leave;
use Carbon\Carbon;
use Illuminate\Foundation\Http\FormRequest;

class StoreLeaveRequest extends FormRequest
{
    /** Batas rentang tanggal sebagai pengaman input tidak masuk akal */
    const MAX_RANGE_DAYS = 90;

    /**
     * Otorisasi per-role diperketat di Step 4 (LeavePolicy).
     */
    public function authorize()
    {
        return auth()->check();
    }

    /**
     * Catatan: "days" sengaja TIDAK divalidasi / dipercaya dari input.
     * Nilainya dihitung server lewat leaveDays().
     */
    public function rules()
    {
        return [
            'leave_type' => 'required|string|max:100',
            'date_from'  => 'required|date|after_or_equal:today',
            'date_to'    => 'required|date|after_or_equal:date_from',
            'reason'     => 'required|string|max:1000',
        ];
    }

    public function attributes()
    {
        return [
            'leave_type' => 'leave type',
            'date_from'  => 'start date',
            'date_to'    => 'end date',
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            // Cek lanjutan hanya jika kedua tanggal sudah valid
            if ($validator->errors()->hasAny(['date_from', 'date_to'])) {
                return;
            }

            $from = $this->dateFrom();
            $to   = $this->dateTo();

            if ($from->diffInDays($to) > self::MAX_RANGE_DAYS) {
                $validator->errors()->add(
                    'date_to',
                    'The leave range may not be longer than ' . self::MAX_RANGE_DAYS . ' days.'
                );
                return;
            }

            if (Leave::countWorkdays($from, $to) < 1) {
                $validator->errors()->add(
                    'date_to',
                    'The selected range has no working days (Monday to Friday).'
                );
                return;
            }

            if ($this->overlapsExistingLeave($from, $to)) {
                $validator->errors()->add(
                    'date_from',
                    'You already have a pending or approved leave that overlaps these dates.'
                );
            }
        });
    }

    /**
     * Jumlah hari kerja (Senin-Jumat) yang akan disimpan ke kolom "days".
     */
    public function leaveDays()
    {
        return Leave::countWorkdays($this->dateFrom(), $this->dateTo());
    }

    private function dateFrom()
    {
        return Carbon::parse($this->input('date_from'))->startOfDay();
    }

    private function dateTo()
    {
        return Carbon::parse($this->input('date_to'))->startOfDay();
    }

    private function overlapsExistingLeave(Carbon $from, Carbon $to)
    {
        return Leave::forEmployee(auth()->id())
            ->whereIn('status', [Leave::STATUS_PENDING, Leave::STATUS_APPROVED])
            ->where('date_from', '<=', $to->toDateString())
            ->where('date_to', '>=', $from->toDateString())
            ->exists();
    }
}