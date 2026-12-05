<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UserAccessTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser($role)
    {
        return User::forceCreate([
            'username'  => 'tester_' . uniqid(),
            'email'     => uniqid('tester_') . '@example.com',
            'password'  => bcrypt('secret'),
            'role'      => $role,
            'phone'     => 81234567890,
            'address'   => 'Jl. Testing No. 1',
            'gender'    => 'male',
            'dob'       => '2000-01-01',
            'join_date' => '2025-01-01',
            'job_type'  => 'full-time',
            'city'      => 'Surabaya',
            'age'       => 26,
        ]);
    }

    public function test_guest_is_redirected_to_login_on_user_search()
    {
        $this->get('/user/search?search=a')->assertRedirect('/login');
    }

    public function test_employee_cannot_search_users()
    {
        $employee = $this->makeUser('employee');

        $this->actingAs($employee)
            ->get('/user/search?search=a')
            ->assertStatus(403);
    }

    public function test_admin_can_search_users()
    {
        $admin = $this->makeUser('admin');

        $this->actingAs($admin)
            ->get('/user/search?search=a')
            ->assertStatus(200)
            ->assertViewIs('admin.user.index')
            ->assertViewHas('users');
    }
}
