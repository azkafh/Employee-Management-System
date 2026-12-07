<?php

namespace App;

use Illuminate\Database\Eloquent\Model;
use Carbon\Carbon;

class Leave extends Model
{
    const STATUS_PENDING  = 'pending';
    const STATUS_APPROVED = 'approved';
    const STATUS_REJECTED = 'rejected';

    /**
     * Hanya data yang diisi karyawan saat mengajukan cuti.
     * status, is_paid, approved_by, approved_at, rejection_reason SENGAJA tidak
     * fillable: hanya boleh diubah lewat approve() / reject() di bawah.
     */
    protected $fillable = [
        'employee_id',
        'leave_type',
        'date_from',
        'date_to',
        'days',
        'reason',
    ];

    protected $dates = ['date_from', 'date_to', 'approved_at'];

    protected $casts = [
        'days'    => 'integer',
        'is_paid' => 'boolean', // NULL tetap NULL (belum diputuskan)
    ];

    protected $appends = ['status_label', 'status_badge', 'paid_label'];

    /* -----------------------------------------------------------------
     | Relations
     | ----------------------------------------------------------------- */

    public function employee()
    {
        return $this->belongsTo(User::class, 'employee_id');
    }

    public function approver()
    {
        return $this->belongsTo(User::class, 'approved_by');
    }

    /** @deprecated alias sementara, dipakai view lama; hapus setelah Step 7 */
    public function users()
    {
        return $this->employee();
    }

    /* -----------------------------------------------------------------
     | Scopes
     | ----------------------------------------------------------------- */

    public function scopePending($query)
    {
        return $query->where('status', self::STATUS_PENDING);
    }

    public function scopeApproved($query)
    {
        return $query->where('status', self::STATUS_APPROVED);
    }

    public function scopeRejected($query)
    {
        return $query->where('status', self::STATUS_REJECTED);
    }

    /** Cuti disetujui dan tidak berbayar (dipakai payroll nanti) */
    public function scopeUnpaid($query)
    {
        return $query->approved()->where('is_paid', false);
    }

    public function scopeForEmployee($query, $employeeId)
    {
        return $query->where('employee_id', $employeeId);
    }

    /** Filter opsional dari halaman index: kosong = abaikan */
    public function scopeWithStatus($query, $status)
    {
        return in_array($status, self::statuses(), true)
            ? $query->where('status', $status)
            : $query;
    }

    /* -----------------------------------------------------------------
     | Accessors
     | ----------------------------------------------------------------- */

    public function getStatusLabelAttribute()
    {
        return ucfirst($this->status);
    }

    /** Kelas badge Bootstrap 4 */
    public function getStatusBadgeAttribute()
    {
        switch ($this->status) {
            case self::STATUS_APPROVED:
                return 'badge-success';
            case self::STATUS_REJECTED:
                return 'badge-danger';
            default:
                return 'badge-warning';
        }
    }

    public function getPaidLabelAttribute()
    {
        if ($this->status !== self::STATUS_APPROVED) {
            return '-';
        }

        if ($this->is_paid === null) {
            return 'Needs review'; // data lama: approved tapi paid/unpaid belum diputuskan
        }

        return $this->is_paid ? 'Paid' : 'Unpaid';
    }

    /* -----------------------------------------------------------------
     | State helpers
     | ----------------------------------------------------------------- */

    public static function statuses()
    {
        return [self::STATUS_PENDING, self::STATUS_APPROVED, self::STATUS_REJECTED];
    }

    public function isPending()
    {
        return $this->status === self::STATUS_PENDING;
    }

    /**
     * Hitung hari kerja (Senin-Jumat) dari $from sampai $to, inklusif.
     */
    public static function countWorkdays(Carbon $from, Carbon $to)
    {
        $days = 0;

        for ($day = $from->copy()->startOfDay(); $day->lte($to); $day->addDay()) {
            if (!$day->isWeekend()) {
                $days++;
            }
        }

        return $days;
    }

    /**
     * Setujui cuti sekaligus tentukan paid/unpaid (satu aksi).
     */
    public function approve(User $admin, $isPaid)
    {
        $this->status           = self::STATUS_APPROVED;
        $this->is_paid          = (bool) $isPaid;
        $this->approved_by      = $admin->id;
        $this->approved_at      = now();
        $this->rejection_reason = null;

        return $this->save();
    }

    public function reject(User $admin, $reason = null)
    {
        $this->status           = self::STATUS_REJECTED;
        $this->is_paid          = null;
        $this->approved_by      = $admin->id;
        $this->approved_at      = now();
        $this->rejection_reason = $reason;

        return $this->save();
    }
}