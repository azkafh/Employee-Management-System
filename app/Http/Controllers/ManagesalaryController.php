<?php

namespace App\Http\Controllers;

use Brian2694\Toastr\Facades\Toastr;
use App\Http\Requests\StoreAdvanceRequest;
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
        $this->middleware(['auth', 'can:isAdmin']);
        $this->salaryService = $salaryService;
    }

    public function index()
    {
        $users = User::all();
        return view('admin.managesalary.index', compact('users'));
    }

    public function detail(Request $request, $id)
    {
        $user = User::findOrFail($id);
        
        $designation = Designation::where('employee_id', $id)->first();
        if (!$designation) {
            return redirect(route('designation.create'));
        }
        
        $advance = $this->salaryService->getAdvancePayments(
            $id,
            $request->input('startdate'),
            $request->input('enddate')
        );
        
        return view('admin.managesalary.detail', [
            'amt'            => $user->salary,
            'des'            => $designation->designation_type,
            'employee_name'  => $user->username,
            'user'           => $user,
            'advance'        => $advance,
            'advancePayment' => $this->salaryService->getTotalAdvance($id),
            'total_leaves'   => $this->salaryService->countApprovedLeaves($id),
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

    public function makeAdvance(StoreAdvanceRequest $request)
    {
        Advancepayment::create($request->validated());
        
        Toastr::success('Advance payment successfully done!', 'Success');
        return redirect()->route('managesalary.detail', $request->employee_id);
    }
}