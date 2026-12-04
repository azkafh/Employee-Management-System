<?php

return [
    ['label' => 'Dashboard',            'icon' => 'mdi mdi-view-dashboard',  'route' => 'dashboard',                'active' => 'dashboard'],
    ['label' => 'User Management',      'icon' => 'mdi mdi-account-multiple','route' => 'user',                     'active' => 'user*',         'can' => 'isAdmin'],
    ['label' => 'Designation',          'icon' => 'mdi mdi-note-outline',    'route' => 'designation',              'active' => 'designation*',  'can' => 'isAdmin'],
    ['label' => 'Department',           'icon' => 'mdi mdi-note-outline',    'route' => 'department',               'active' => 'department*',   'can' => 'isAdmin'],
    ['label' => 'Salary',               'icon' => 'mdi mdi-note-plus',       'route' => 'salary',                   'active' => 'salary*',       'can' => 'isAdmin'],
    ['label' => 'Apply Leave',          'icon' => 'mdi mdi-note-plus',       'route' => 'leave.create',             'active' => 'leave.create',  'can' => 'isEmployee'],
    ['label' => 'Leave List',           'icon' => 'mdi mdi-note-outline',    'route' => 'leave',                    'active' => 'leave'],
    ['label' => 'Employee Salary List', 'icon' => 'mdi mdi-cash-multiple',   'route' => 'managesalary.salarylist',  'active' => 'managesalary*', 'can' => 'isAdmin'],
    ['label' => 'Calendar',             'icon' => 'mdi mdi-calendar-check',  'route' => 'calendar',                 'active' => 'calendar*'],
    ['label' => 'My Profile',           'icon' => 'mdi mdi-account',         'route' => 'profile',                  'active' => 'profile'],
];