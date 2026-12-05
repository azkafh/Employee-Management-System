<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class RegisterTest extends TestCase
{
    use DatabaseTransactions;

    private function validData(array $override = [])
    {
        return array_merge([
            'username'              => 'newuser' . uniqid(),
            'first_name'            => 'New',
            'last_name'             => 'User',
            'email'                 => uniqid('new_') . '@example.com',
            'password'              => 'secret123',
            'password_confirmation' => 'secret123',
            'phone'                 => '81234567890',
            'address'               => 'Jl. Testing No. 1',
            'gender'                => 'male',
            'dob'                   => '2000-01-01',
            'join_date'             => '2025-01-01',
            'job_type'              => 'full-time',
            'city'                  => 'Surabaya',
            'age'                   => 26,
        ], $override);
    }

    public function test_valid_registration_creates_employee_and_goes_to_dashboard()
    {
        $data = $this->validData();

        $this->post('/register', $data)->assertRedirect(route('dashboard'));

        $this->assertDatabaseHas('users', ['email' => $data['email'], 'role' => 'employee']);
    }

    public function test_cannot_register_as_admin()
    {
        $data = $this->validData(['role' => 'admin']);

        $this->post('/register', $data);

        $this->assertDatabaseHas('users', ['email' => $data['email'], 'role' => 'employee']);
    }

    public function test_password_confirmation_must_match()
    {
        $this->post('/register', $this->validData(['password_confirmation' => 'different']))
            ->assertSessionHasErrors('password');
    }

    public function test_password_must_be_at_least_8_characters()
    {
        $this->post('/register', $this->validData(['password' => 'short', 'password_confirmation' => 'short']))
            ->assertSessionHasErrors('password');
    }

    public function test_phone_must_be_digits()
    {
        $this->post('/register', $this->validData(['phone' => 'abc123']))
            ->assertSessionHasErrors('phone');
    }

    public function test_dob_cannot_be_in_the_future()
    {
        $this->post('/register', $this->validData(['dob' => '2999-01-01']))
            ->assertSessionHasErrors('dob');
    }

    public function test_email_must_be_unique()
    {
        $existing = User::first();

        $this->post('/register', $this->validData(['email' => $existing->email]))
            ->assertSessionHasErrors('email');
    }
}
