@extends('admin.layout.master')

@section('content')

    <div class="page-wrapper">

        <div class="page-breadcrumb">
            <div class="row">
                <div class="col-12 d-flex no-block align-items-center">
                    <h4 class="page-title">Dashboard</h4>
                    <div class="ml-auto text-right">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page">Dashboard</li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>

        <div class="container-fluid">

            <div class="row">
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover">
                        <div class="box bg-success text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-chart-areaspline"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $stats['employees'] }}</h5>
                            <h6 class="text-white">Total employees</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover">
                        <div class="box bg-warning text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-collage"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $stats['approved_leaves'] }}</h5>
                            <h6 class="text-white">Total leaves (approved)</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover">
                        <div class="box bg-danger text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-border-outside"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $stats['on_leave_count'] }}</h5>
                            <h6 class="text-white">On leave today</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-3">
                    <div class="card card-hover">
                        <div class="box bg-cyan text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-view-dashboard"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $stats['designations'] }}</h5>
                            <h6 class="text-white">Designation types</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box bg-warning text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-note-outline"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $stats['pending_leaves'] }}</h5>
                            <h6 class="text-white">Pending leave requests</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box bg-success text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-receipt"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $payroll['payroll_paid'] }} paid / {{ $payroll['payroll_draft'] }} draft</h5>
                            <h6 class="text-white">Payroll {{ $payroll['period'] }}</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box bg-danger text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-cash-multiple"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ number_format($payroll['advance_total'], 2) }}</h5>
                            <h6 class="text-white">Advance payments {{ $payroll['period'] }}</h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">On leave today</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr><th>Employee</th><th>Leave type</th><th>From</th><th>To</th></tr>
                                    </thead>
                                    <tbody>
                                        @forelse($stats['on_leave'] as $leave)
                                            <tr>
                                                <td>{{ optional($leave->users)->username }}</td>
                                                <td>{{ $leave->leave_type }}</td>
                                                <td>{{ $leave->date_from }}</td>
                                                <td>{{ $leave->date_to }}</td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="4" class="text-center text-muted">Nobody is on leave today.</td></tr>
                                        @endforelse
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            @include('admin.dashboard._calendar')

        </div>

        <footer class="footer text-center">
            All Rights Reserved by Khoz Informatics Pvt. Ltd. Designed and Developed by <a href="https://khozinfo.com/">Khozinfo</a>.
        </footer>

    </div>

@endsection