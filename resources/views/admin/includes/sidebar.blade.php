@php
    // Kembalikan URL route kalau ada, kalau tidak pakai "#"
    $r = fn ($name) => \Illuminate\Support\Facades\Route::has($name) ? route($name) : '#';

    // Tandai menu aktif
    $active = fn ($patterns) => request()->routeIs($patterns) ? 'selected' : '';
    $activeLink = fn ($patterns) => request()->routeIs($patterns) ? 'active' : '';
@endphp

{{-- Topbar (navbar) --}}
@include('admin.components.navbar')

{{-- Sidebar --}}
<aside class="left-sidebar" data-sidebarbg="skin5">
    <div class="scroll-sidebar">
        <nav class="sidebar-nav">
            <ul id="sidebarnav" class="p-t-30">

                {{-- Dashboard --}}
                <li class="sidebar-item {{ $active('dashboard') }}">
                    <a class="sidebar-link waves-effect waves-dark {{ $activeLink('dashboard') }}"
                       href="{{ $r('dashboard') }}" aria-expanded="false">
                        <i class="mdi mdi-view-dashboard"></i>
                        <span class="hide-menu">Dashboard</span>
                    </a>
                </li>

                {{-- Leave (dengan submenu) --}}
                <li class="sidebar-item {{ $active('leave*') }}">
                    <a class="sidebar-link has-arrow waves-effect waves-dark" href="javascript:void(0)"
                       aria-expanded="false">
                        <i class="mdi mdi-calendar-check"></i>
                        <span class="hide-menu">Leave</span>
                    </a>
                    <ul aria-expanded="false" class="collapse first-level">
                        <li class="sidebar-item">
                            <a href="{{ $r('leave.index') }}" class="sidebar-link">
                                <i class="mdi mdi-format-list-bulleted"></i>
                                <span class="hide-menu">Leave Requests</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ $r('leave.create') }}" class="sidebar-link">
                                <i class="mdi mdi-plus-circle-outline"></i>
                                <span class="hide-menu">Apply Leave</span>
                            </a>
                        </li>
                        <li class="sidebar-item">
                            <a href="{{ $r('leave-type.index') }}" class="sidebar-link">
                                <i class="mdi mdi-tag-outline"></i>
                                <span class="hide-menu">Leave Types</span>
                            </a>
                        </li>
                    </ul>
                </li>

                {{-- Employees --}}
                <li class="sidebar-item {{ $active('employee*') }}">
                    <a class="sidebar-link waves-effect waves-dark" href="{{ $r('employee.index') }}"
                       aria-expanded="false">
                        <i class="mdi mdi-account-multiple"></i>
                        <span class="hide-menu">Employees</span>
                    </a>
                </li>

                {{-- Departments --}}
                <li class="sidebar-item {{ $active('department*') }}">
                    <a class="sidebar-link waves-effect waves-dark" href="{{ $r('department.index') }}"
                       aria-expanded="false">
                        <i class="mdi mdi-domain"></i>
                        <span class="hide-menu">Departments</span>
                    </a>
                </li>

                {{-- Salary --}}
                <li class="sidebar-item {{ $active('salary*') }}">
                    <a class="sidebar-link waves-effect waves-dark" href="{{ $r('salary.index') }}"
                       aria-expanded="false">
                        <i class="mdi mdi-cash-multiple"></i>
                        <span class="hide-menu">Salary</span>
                    </a>
                </li>

                {{-- Profile --}}
                <li class="sidebar-item {{ $active('profile') }}">
                    <a class="sidebar-link waves-effect waves-dark {{ $activeLink('profile') }}"
                       href="{{ $r('profile') }}" aria-expanded="false">
                        <i class="mdi mdi-account-circle"></i>
                        <span class="hide-menu">My Profile</span>
                    </a>
                </li>

                {{-- Logout --}}
                <li class="sidebar-item">
                    <a class="sidebar-link waves-effect waves-dark" href="javascript:void(0)"
                       onclick="event.preventDefault();document.getElementById('logout-form').submit();"
                       aria-expanded="false">
                        <i class="mdi mdi-power"></i>
                        <span class="hide-menu">Logout</span>
                    </a>
                </li>

            </ul>
        </nav>
    </div>