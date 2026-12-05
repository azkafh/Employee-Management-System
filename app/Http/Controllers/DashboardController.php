<?php

namespace App\Http\Controllers;

use App\Services\DashboardService;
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
        $stats   = $this->dashboard->summary();
        $payroll = Gate::allows('isAdmin') ? $this->dashboard->payrollSummary() : null;

        return view('admin.dashboard.index', compact('stats', 'payroll'));
    }
}