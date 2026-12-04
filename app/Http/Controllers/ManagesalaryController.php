<?php

namespace App\Http\Controllers;

use Brian2694\Toastr\Facades\Toastr;
use App\Advancepayment;
use App\Designation;
use App\Managesalary;
use App\Services\ManagesalaryService;
use App\User;
use Illuminate\Http\Request;

class ManagesalaryController extends Controller
{
    private $salaryService;

    public function __construct(ManagesalaryService $salaryService)
    {
        $this->middleware('auth');
        $this->salaryService = $salaryService;
    }

    public function index()
    {
        $users = User::all();
        return view('admin.managesalary.index', compact('users'));
    }

    public function detail(Request $request, $id)
    {
        $advance = $this->salaryService->getAdvancePayments(
            $id,
            $request->input('startdate'),
            $request->input('enddate')
        );

        $designation = Designation::find($id);
        if (!$designation) {
            return redirect(route('designation.create'));
        }

        $advancePayment  = $this->salaryService->getTotalAdvance($id);
        $designationType = $designation->designation_type;
        $user            = User::find($id);
        $salary          = $user->salary;
        $employeeName    = $designation->userss->username;
        $totalLeaves     = $this->salaryService->countApprovedLeaves($id);

        return view('admin.managesalary.detail', [
            'amt'            => $salary,
            'des'            => $designationType,
            'employee_name'  => $employeeName,
            'user'           => $user,
            'advance'        => $advance,
            'advancePayment' => $advancePayment,
            'total_leaves'   => $totalLeaves,
        ]);
    }

    public function salarylist()
    {
        $users = Managesalary::all();
        return view('admin.managesalary.salarylist', compact('users'));
    }

    public function store(Request $request)
    {
        $managesalary = new Managesalary();
        $managesalary->forceFill([
            'employee_name'    => $request->employee_name,
            'designation_type' => $request->employee_designation,
            'working_days'     => $request->working_days,
            'tax'              => $request->tax_deduction,
            'gross_salary'     => $request->gross_salary,
        ])->save();
        return redirect()->route('managesalary.salarylist');
    }

    public function makepayment()
    {
        return view('admin.managesalary.makepayment');
    }

    public function makeAdvance(Request $request)
    {
        $advancePayment = new Advancepayment();
        $advancePayment->forceFill([
            'employee_id' => $request->employee_id,
            'date'        => $request->date,
            'amount'      => $request->amount,
        ])->save();
        Toastr::success('Advance payment successfully done!', 'Success');
        return redirect()->route('managesalary.detail', $request->employee_id)
            ->with('msg', 'New record created successfully!');
    }

    public function search(Request $request)
    {
        return redirect()->route('managesalary.detail');
    }
}