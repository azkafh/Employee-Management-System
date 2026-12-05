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

            @php
                $paid = $my['payroll'] && $my['payroll']->status === \App\Payroll::STATUS_PAID;
            @endphp

            <div class="row">
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box {{ $my['on_leave_today'] ? 'bg-danger' : 'bg-success' }} text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-border-outside"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $my['on_leave_today'] ? 'Yes' : 'No' }}</h5>
                            <h6 class="text-white">On leave today</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box bg-warning text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-note-outline"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $my['pending_leaves'] }}</h5>
                            <h6 class="text-white">My pending leave requests</h6>
                        </div>
                    </div>
                </div>
                <div class="col-md-6 col-lg-4">
                    <div class="card card-hover">
                        <div class="box {{ $paid ? 'bg-success' : 'bg-cyan' }} text-center">
                            <h1 class="font-light text-white"><i class="mdi mdi-receipt"></i></h1>
                            <h5 class="m-b-0 m-t-5 text-white">{{ $paid ? 'Paid' : 'Not paid yet' }}</h5>
                            <h6 class="text-white">
                                Salary {{ $my['period'] }}
                                @if($paid && $my['payroll']->paid_at)
                                    ({{ $my['payroll']->paid_at->format('d M Y') }})
                                @endif
                            </h6>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row">
                <div class="col-md-12">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">My recent leave requests</h4>
                            <div class="table-responsive">
                                <table class="table table-striped">
                                    <thead>
                                        <tr><th>Leave type</th><th>From</th><th>To</th><th>Days</th><th>Status</th></tr>
                                    </thead>
                                    <tbody>
                                        @forelse($my['recent_leaves'] as $leave)
                                            <tr>
                                                <td>{{ $leave->leave_type }}</td>
                                                <td>{{ $leave->date_from }}</td>
                                                <td>{{ $leave->date_to }}</td>
                                                <td>{{ $leave->days }}</td>
                                                <td>
                                                    @if($leave->status === 'approved')
                                                        <span class="badge badge-success">Approved</span>
                                                    @elseif($leave->status === 'rejected')
                                                        <span class="badge badge-danger">Rejected</span>
                                                    @else
                                                        <span class="badge badge-warning">Pending</span>
                                                    @endif
                                                </td>
                                            </tr>
                                        @empty
                                            <tr><td colspan="5" class="text-center text-muted">You have no leave requests yet.</td></tr>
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