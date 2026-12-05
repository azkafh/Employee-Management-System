@extends('admin.layout.master')
@section('content')

    <style type="text/css">
        #startDate, #startTime, #search {
            width:30%;
            float: left;
        }
        /*#date,#amount{*/
            /*width: 30%;*/
            /*float: right;*/
        /*}*/
    </style>

    <style>
        @media print  {
            .page-breadcrumb{
                display: none;
            }
            .sidebar-nav{
                display: none;
            }
            .no-print {
                display: none;
            }
            .text-center{
                display: none;
            }
            .advance-pay{
                display: none;
            }
            .managesalary{
                display: none;
            }
            dl.employeedetails{
                border: 1px solid red;
                padding: 35px 70px 50px;
            }
            table.advancepayment{
                border: 1px solid red;
                padding: 35px 70px 50px;
            }
        }
    </style>
    @include('admin.includes.sidebar')

    <div class="page-wrapper">
        @if ($errors->any())
            <div class="alert alert-danger">
                <ul>
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif



        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">
                    <h4 class="page-title">Salary management</h4>
                    <div class="ml-auto text-right">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href=" ">Manage salary</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">
            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <form action="{{route('managesalary.detail',$user->id)}}" method="GET" class="form-horizontal no-print">
                            <div class="card-body">
                                <h4 class="card-title">Search</h4>
                                <div class="form-group">
                                    <strong>Payroll period</strong>
                                    <input type="month" name="period" value="{{ $period }}" class="form-control" style="width:30%;">
                                </div>
                                <div class="form-group">
                                    <!-- Date Picker -->
                                    <div class="input-group date " id="startDate">
                                        <strong>From</strong>
                                        <input type='date' value="{{request()->startdate}}" name="startdate" class="form-control" />
                                    </div>
                                    <!-- Time Picker -->
                                    <div class="input-group date" id="startTime">
                                        <strong>To</strong>
                                        <input type='date' value="{{request()->enddate}}" name="enddate" class="form-control" />
                                    </div>
                                    <div class="input-group date" id="search">
                                        <button type="submit" class="btn btn-success">Search</button>
                                        <a href="{{route('managesalary.detail',$user->id)}}" class="btn btn-md btn-danger">Clear</a>
                                    </div>
                                </div>
                            </div>
                            <br><br>
                        </form>
                    </div>
                </div>
            </div>

            <div class="row no-print">
                <div class="col-12">
                    {{--<a href="" id="pdffile" target="-_blank" class="btn btn-default"><i class="fa fa-print"></i>Print </a>--}}
                    <button class="btn btn-danger" onclick="pdf()"><i class="fa fa-print"></i> Print</button>
                </div>
            </div>

            <div class="row ">
                <div class="col-md-6">
                    <div class="card">
                        <form action="{{ route('managesalary.store') }}" method="post" class="form-horizontal">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{ $user->id }}">
                            <input type="hidden" name="period" value="{{ $period }}">

                            <h4 class="card-title managesalary">Manage salary ({{ $period }})</h4>
                            <dl class="row employeedetails">
                                <dt class="col-sm-5">Employee name:</dt>
                                <dd class="col-sm-7"><strong>{{ $employee_name }}</strong></dd>

                                <dt class="col-sm-5">Employee designation:</dt>
                                <dd class="col-sm-7">{{ $des }}</dd>

                                <dt class="col-sm-5">Base salary:</dt>
                                <dd class="col-sm-7">{{ number_format($result['base_salary'], 2) }}</dd>

                                <dt class="col-sm-5">Leave ({{ $result['leave_days'] }} days):</dt>
                                <dd class="col-sm-7">- {{ number_format($result['leave_deduction'], 2) }}</dd>

                                <dt class="col-sm-5">Tax ({{ $result['tax_rate'] * 100 }}%):</dt>
                                <dd class="col-sm-7">- {{ number_format($result['tax_amount'], 2) }}</dd>

                                <dt class="col-sm-5">Advance payment:</dt>
                                <dd class="col-sm-7">- {{ number_format($result['advance_deduction'], 2) }}</dd>

                                <dt class="col-sm-5">Net salary:</dt>
                                <dd class="col-sm-7"><strong>{{ number_format($result['net_salary'], 2) }}</strong></dd>
                            </dl>
                            <hr>
                            
                            <div class="border-top no-print">
                                <div class="card-body">
                                    @if($payroll && $payroll->status === \App\Payroll::STATUS_PAID)
                                        <span class="badge badge-success">Paid</span>
                                        <a href="{{ route('managesalary.payslip', $payroll->id) }}" class="btn btn-md btn-dark">View payslip</a>
                                    @else
                                        <button type="submit" class="btn btn-dark">
                                            {{ $payroll ? 'Regenerate payroll' : 'Generate payroll' }}
                                        </button>
                                        @if($payroll)
                                            <a href="{{ route('managesalary.payslip', $payroll->id) }}" class="btn btn-md btn-dark">View draft payslip</a>
                                        @endif
                                    @endif
                                    <a href="{{ route('managesalary') }}" class="btn btn-md btn-danger">Back</a>
                                </div>
                            </div>
                        </form>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="card">
                        @foreach($errors->all() as $e)
                        <div class="alert alert-danger m-2">{{ $e }}</div>
                        @endforeach


                        <form action="{{route('managesalary.makeadvance')}}" method="post" class="form-horizontal advance-pay">
                            @csrf
                            <input type="hidden" name="employee_id" value="{{$user->id}}">
                            <div class="card-body">
                                <h4 class="card-title">Advance payment</h4>
                                <div class="form-group row">
                                    <label for="fname" class="col-sm-3 text-right control-label col-form-label">Date</label>
                                    <div class="col-sm-5">
                                        <input type="date" name="date" id="date" class="form-control">
                                    </div>
                                </div>
                                <div class="form-group row">
                                    <label for="lname" class="col-sm-3 text-right control-label col-form-label">Amount</label>
                                    <div class="col-sm-5">
                                        <input type="text" name="amount" id="amount" placeholder="Enter amount" />
                                    </div>
                                </div>
                            </div>

                            <div class="border-top">
                                <div class="card-body">
                                    <button type="submit" class="btn btn-dark">Add</button>
                                    {{--<a href="#" class="btn btn-md btn-danger">Back</a>--}}
                                </div>
                            </div>
                            <hr><hr>
                        </form>
                        <div class="card-body">
                            <h5 class="card-title">Advance payment lists</h5><hr/>
                            <table id="advance-payment" class="display advancepayment" style="width:100%">
                                <thead>
                                <tr>
                                    <th>S.N</th>
                                    <th>Date</th>
                                    <th>Amount(RS)</th>
                                    <th class="no-print">Action</th>
                                </tr>
                                </thead>
                                <tbody>
                                @foreach($advance as $advances)
                                <tr>
                                    <td>{{ $loop->index + 1 }}</td>
                                    <td>{{ $advances->date }}</td>
                                    <td>{{ $advances->amount }}</td>
                                    <td class="no-print">Edit</td>
                                </tr>
                                @endforeach
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>

            {{--datatable--}}
            <script>
                $(document).ready(function() {
                    $('#advance-payment').DataTable();
                });
            </script>

            {{--Start-For printing the screen--}}
            <script>
                function pdf() {
                    window.print();
                }
            </script>

            {{--End-For printing the screen--}}

        <footer class="footer text-center">
            All Rights Reserved by Khoz Informatics Pvt. Ltd. Designed and Developed by <a href="https://khozinfo.com/">Khozinfo</a>.
        </footer>

    </div>

@endsection