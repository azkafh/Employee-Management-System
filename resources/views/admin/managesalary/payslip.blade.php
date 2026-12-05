@extends('admin.layout.master')

@section('content')

    <style>
        @media print {
            .page-breadcrumb, .sidebar-nav, .no-print, .footer {
                display: none !important;
            }
        }
    </style>

    <div id="main-wrapper">

    @include('admin.includes.sidebar')

        <div class="page-wrapper">

            <div class="page-breadcrumb">
                <div class="row">
                    <div class="col-12 d-flex no-block align-items-center">
                        <h4 class="page-title">Payslip</h4>
                        <div class="ml-auto text-right">
                            <nav aria-label="breadcrumb">
                                <ol class="breadcrumb">
                                    <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Home</a></li>
                                    <li class="breadcrumb-item active" aria-current="page">
                                        <a href="{{ route('managesalary.salarylist') }}">Payroll list</a>
                                    </li>
                                </ol>
                            </nav>
                        </div>
                    </div>
                </div>
            </div>

            <div class="container-fluid">

                <div class="row no-print mb-3">
                    <div class="col-12">
                        <a href="{{ route('managesalary.salarylist') }}" class="btn btn-dark">Back</a>
                        <button class="btn btn-danger" onclick="window.print()"><i class="fa fa-print"></i> Print</button>

                        @if($payroll->status !== \App\Payroll::STATUS_PAID)
                            <form action="{{ route('managesalary.pay', $payroll->id) }}" method="post" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success">Mark as paid</button>
                            </form>
                        @endif
                    </div>
                </div>

                <div class="card">
                    <div class="card-body">
                        <h3 class="text-danger"><b>Payslip</b> &mdash; {{ $payroll->period_label }}</h3>

                        <dl class="row">
                            <dt class="col-sm-3">Employee name:</dt>
                            <dd class="col-sm-9">{{ optional($payroll->employee)->username }}</dd>

                            <dt class="col-sm-3">Designation:</dt>
                            <dd class="col-sm-9">{{ optional($payroll->designation)->designation_type }}</dd>

                            <dt class="col-sm-3">Status:</dt>
                            <dd class="col-sm-9">
                                @if($payroll->status === \App\Payroll::STATUS_PAID)
                                    <span class="badge badge-success">Paid</span>
                                    {{ optional($payroll->paid_at)->format('d M Y H:i') }}
                                @else
                                    <span class="badge badge-warning">Draft</span>
                                @endif
                            </dd>
                        </dl>

                        <table class="table table-bordered">
                            <tbody>
                                <tr><td>Base salary</td><td class="text-right">{{ number_format($payroll->base_salary, 2) }}</td></tr>
                                <tr><td>Leave deduction ({{ $payroll->leave_days }} days)</td><td class="text-right">- {{ number_format($payroll->leave_deduction, 2) }}</td></tr>
                                <tr><td>Tax ({{ $payroll->tax_rate * 100 }}%)</td><td class="text-right">- {{ number_format($payroll->tax_amount, 2) }}</td></tr>
                                <tr><td>Advance payment</td><td class="text-right">- {{ number_format($payroll->advance_deduction, 2) }}</td></tr>
                                <tr><th>Net salary</th><th class="text-right">{{ number_format($payroll->net_salary, 2) }}</th></tr>
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <footer class="footer text-center">
                All Rights Reserved by Khoz Informatics Pvt. Ltd. Designed and Developed by <a href="https://khozinfo.com/">Khozinfo</a>.
            </footer>
        </div>
    </div>

@endsection