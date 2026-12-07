<?php

namespace App\Http\Controllers;

use App\Designation;
use App\Http\Requests\StoreAdvanceRequest;
use App\Http\Requests\StorePayrollRequest;
use App\Advancepayment;
use App\Payroll;
use App\Services\ManagesalaryService;
use App\Services\PayrollService;
use App\User;
use Brian2694\Toastr\Facades\Toastr;
use Carbon\Carbon;
use DomainException;
use Illuminate\Http\Request;

class ManagesalaryController extends Controller
{
    private $salaryService;
    private $payrollService;

    public function __construct(ManagesalaryService $salaryService, PayrollService $payrollService)
    {
        $this->middleware(['auth', 'can:isAdmin']);
        $this->salaryService  = $salaryService;
        $this->payrollService = $payrollService;
    }

    public function index()
    {
        $now = Carbon::now();

        return view('admin.managesalary.index', [
            'users'    => User::all(),
            'payrolls' => Payroll::forPeriod($now->year, $now->month)->get()->keyBy('employee_id'),
            'period'   => $now->format('M Y'),
        ]);
    }

    public function detail(Request $request, $id)
    {
        $user = User::findOrFail($id);

        $designation = Designation::where('employee_id', $id)->first();
        if (!$designation) {
            return redirect(route('designation.create'));
        }

        list($year, $month) = $this->resolvePeriod($request->input('period'));

        return view('admin.managesalary.detail', [
            'user'          => $user,
            'employee_name' => $user->username,
            'des'           => $designation->designation_type,
            'period'        => sprintf('%04d-%02d', $year, $month),
            'result'        => $this->payrollService->calculateFor($user, $year, $month),
            'payroll'       => Payroll::where('employee_id', $id)->forPeriod($year, $month)->first(),
            'advance'       => $this->salaryService->getAdvancePayments(
                $id,
                $request->input('startdate'),
                $request->input('enddate')
            ),
        ]);
    }

    public function salarylist()
    {
        $payrolls = Payroll::with(['employee', 'designation'])
            ->orderBy('period_year', 'desc')
            ->orderBy('period_month', 'desc')
            ->orderBy('id', 'desc')
            ->get();

        return view('admin.managesalary.salarylist', compact('payrolls'));
    }

    public function store(StorePayrollRequest $request)
    {
        $employee = User::findOrFail($request->employee_id);
        list($year, $month) = $this->resolvePeriod($request->period);

        try {
            $payroll = $this->payrollService->generate($employee, $year, $month);
        } catch (DomainException $e) {
            Toastr::error($e->getMessage(), 'Error');
            return redirect()->route('managesalary.detail', [$employee->id, 'period' => $request->period]);
        }

        Toastr::success('Payroll generated!', 'Success');
        return redirect()->route('managesalary.payslip', $payroll->id);
    }

    public function payslip($id)
    {
        $payroll = Payroll::with(['employee', 'designation'])->findOrFail($id);
        return view('admin.managesalary.payslip', compact('payroll'));
    }

    public function markPaid($id)
    {
        $payroll = Payroll::findOrFail($id);
        $this->payrollService->markPaid($payroll);

        Toastr::success('Payroll marked as paid.', 'Success');
        return redirect()->route('managesalary.payslip', $payroll->id);
    }

    public function makeAdvance(StoreAdvanceRequest $request)
    {
        Advancepayment::create($request->validated());

        Toastr::success('Advance payment successfully done!', 'Success');
        return redirect()->route('managesalary.detail', $request->employee_id);
    }

    private function resolvePeriod($value)
    {
        if (!preg_match('/^(\d{4})-(0[1-9]|1[0-2])$/', (string) $value, $m)) {
            $now = Carbon::now();
            return [$now->year, $now->month];
        }

        return [(int) $m[1], (int) $m[2]];
    }
}