<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class AuthRedirectTest extends TestCase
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

    public function test_logged_in_user_visiting_login_goes_to_dashboard()
    {
        $this->actingAs($this->makeUser('employee'))
            ->get('/login')
            ->assertRedirect(route('dashboard'));
    }

    public function test_logged_in_user_visiting_register_goes_to_dashboard()
    {
        $this->actingAs($this->makeUser('employee'))
            ->get('/register')
            ->assertRedirect(route('dashboard'));
    }

    public function test_home_route_goes_to_dashboard()
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/home')
            ->assertRedirect(route('dashboard'));
    }
}
