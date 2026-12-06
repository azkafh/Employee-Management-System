<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Gate;

class DashboardController extends Controller
{
    private $dashboard;

    public function __construct(DashboardService $dashboard)
    {
        $this->dashboard = $dashboard;
    }

    public function index()
    {
        if (Gate::allows('isAdmin')) {
            return view('admin.dashboard.index', [
                'stats'   => $this->dashboard->summary(),
                'payroll' => $this->dashboard->payrollSummary(),
            ]);
        }

        return view('admin.dashboard.employee', [
            'my' => $this->dashboard->employeeSummary(Auth::user()),
        ]);
    }
}