@extends('admin.layout.master')

@section('content')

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
                    <h4 class="page-title">Manage salary</h4>
                    <div class="ml-auto text-right">
                        <nav aria-label="breadcrumb">
                            <ol class="breadcrumb">
                                <li class="breadcrumb-item"><a href="{{route('dashboard')}}">Home</a></li>
                                <li class="breadcrumb-item active" aria-current="page"><a href="{{route('managesalary')}}">Manage salary</a></li>
                            </ol>
                        </nav>
                    </div>
                </div>
            </div>
        </div>
        <div class="container-fluid">
            <div class="row">
                <div class="col-md-10">
                    <div class="card">
                        <div class="card-body">
                            <h4 class="card-title">Employee salary overview</h4>
                            <div class="table-responsive">
                                <table class="table table-striped table-bordered">
                                    <thead>
                                        <tr>
                                            <th>S.N.</th>
                                            <th>Employee name</th>
                                            <th>Salary</th>
                                            <th>Payroll {{ $period }}</th>
                                            <th>Action</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($users as $user)
                                            @php $payroll = $payrolls->get($user->id); @endphp
                                            <tr>
                                                <td>{{ $loop->iteration }}</td>
                                                <td>{{ $user->username }}</td>
                                                <td>{{ $user->salary ? number_format($user->salary, 2) : '-' }}</td>
                                                <td>
                                                    @if($payroll && $payroll->status === \App\Payroll::STATUS_PAID)
                                                        <span class="badge badge-success">Paid</span>
                                                    @elseif($payroll)
                                                        <span class="badge badge-warning">Draft</span>
                                                    @else
                                                        <span class="badge badge-secondary">Not generated</span>
                                                    @endif
                                                </td>
                                                <td>
                                                    @if($user->salary)
                                                        <a href="{{ route('managesalary.detail', $user->id) }}" class="btn btn-sm btn-warning">Payment</a>
                                                    @else
                                                        <a href="{{ route('user.edit', $user->id) }}" class="btn btn-sm btn-secondary">Set salary</a>
                                                    @endif
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <footer class="footer text-center">
            All Rights Reserved by Khoz Informatics Pvt. Ltd. Designed and Developed by <a href="https://khozinfo.com/">Khozinfo</a>.
        </footer>
    </div>

@endsection
