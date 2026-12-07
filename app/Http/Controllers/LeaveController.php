<?php

namespace App\Http\Controllers;

use App\Leave;
use Illuminate\Http\Request;
use App\Http\Requests\StoreLeaveRequest;
use Brian2694\Toastr\Facades\Toastr;
use Illuminate\Support\Facades\Auth;

class LeaveController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    public function index(Request $request)
    {
        $this->authorize('viewAny', Leave::class);

        $user    = Auth::user();
        $filters = $request->only(['search', 'status', 'from', 'to']);

        $query = Leave::with(['employee', 'approver'])->latest('id');

        // Admin melihat semua, karyawan hanya cutinya sendiri
        if ($user->role !== 'admin') {
            $query->forEmployee($user->id);
        }

        if (!empty($filters['search'])) {
            $term = $filters['search'];
            $query->where(function ($q) use ($term) {
                $q->where('leave_type', 'LIKE', "%{$term}%")
                  ->orWhereHas('employee', function ($e) use ($term) {
                      $e->where('name', 'LIKE', "%{$term}%");
                  });
            });
        }

        $query->withStatus($filters['status'] ?? null);

        // Cuti yang bersinggungan dengan rentang tanggal filter
        if (!empty($filters['from'])) {
            $query->whereDate('date_to', '>=', $filters['from']);
        }
        if (!empty($filters['to'])) {
            $query->whereDate('date_from', '<=', $filters['to']);
        }

        $leaves = $query->paginate(10)->appends($filters);

        return view('admin.leave.index', compact('leaves', 'user', 'filters'));
    }

    public function create()
    {
        $this->authorize('create', Leave::class);

        return view('admin.leave.create');
    }

    public function store(StoreLeaveRequest $request)
    {
        $this->authorize('create', Leave::class);

        $leave = new Leave([
            'employee_id' => Auth::id(),
            'leave_type'  => $request->leave_type,
            'date_from'   => $request->date_from,
            'date_to'     => $request->date_to,
            'days'        => $request->leaveDays(),
            'reason'      => $request->reason,
        ]);
        $leave->status = Leave::STATUS_PENDING; // tidak fillable, diset eksplisit
        $leave->save();

        Toastr::success('Leave successfully requested to HR!', 'Success');

        return redirect()->route('leave');
    }

    public function approve(Request $request, Leave $leave)
    {
        $this->authorize('approve', $leave);

        $data = $request->validate([
            'is_paid' => 'required|boolean',
        ]);

        $leave->approve(Auth::user(), $data['is_paid']);

        Toastr::success('Leave approved.', 'Success');

        return redirect()->back();
    }

    public function reject(Request $request, Leave $leave)
    {
        $this->authorize('reject', $leave);

        $data = $request->validate([
            'rejection_reason' => 'required|string|max:500',
        ]);

        $leave->reject(Auth::user(), $data['rejection_reason']);

        Toastr::success('Leave rejected.', 'Success');

        return redirect()->back();
    }

    public function markPaid(Request $request, Leave $leave)
    {
        $this->authorize('markPaid', $leave);

        $data = $request->validate([
            'is_paid' => 'required|boolean',
        ]);

        $leave->is_paid = (bool) $data['is_paid'];
        $leave->save();

        Toastr::success('Paid status updated.', 'Success');

        return redirect()->back();
    }
}