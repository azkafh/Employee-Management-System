<?php

namespace App\Policies;

use App\Leave;
use App\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class LeavePolicy
{
    use HandlesAuthorization;

    // Siapa yang boleh mengelola cuti (approve/reject/markPaid).
    // SESUAIKAN dengan sistem role-mu.
    private function isManager(User $user): bool
    {
        return $user->role === 'admin';
    }

    // Apakah cuti ini milik user tsb. SESUAIKAN relasinya.
    private function isOwner(User $user, Leave $leave): bool
    {
        return $user->employee_id !== null
            && $user->employee_id === $leave->employee_id;
    }

    // Lihat daftar cuti: semua user login boleh (controller yang memfilter).
    public function viewAny(User $user): bool
    {
        return true;
    }

    // Lihat satu cuti: pemilik atau manager.
    public function view(User $user, Leave $leave): bool
    {
        return $this->isOwner($user, $leave) || $this->isManager($user);
    }

    // Ajukan cuti.
    public function create(User $user): bool
    {
        return $user->employee_id !== null;
    }

    // Setujui: manager, status masih pending, bukan cuti sendiri.
    public function approve(User $user, Leave $leave): bool
    {
        return $this->isManager($user)
            && $leave->status === Leave::STATUS_PENDING
            && ! $this->isOwner($user, $leave);
    }

    // Tolak: aturan sama dengan approve.
    public function reject(User $user, Leave $leave): bool
    {
        return $this->approve($user, $leave);
    }

    // Tandai berbayar/tidak: manager, dan cuti sudah approved.
    public function markPaid(User $user, Leave $leave): bool
    {
        return $this->isManager($user)
            && $leave->status === Leave::STATUS_APPROVED;
    }
}