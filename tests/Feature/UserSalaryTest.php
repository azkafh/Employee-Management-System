<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class UserSalaryTest extends TestCase
{
    use DatabaseTransactions;

    private function makeAdmin()
    {
        return User::forceCreate([
            'username'  => 'admin_' . uniqid(),
            'email'     => uniqid('admin_') . '@example.com',
            'password'  => bcrypt('secret'),
            'role'      => 'admin',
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

    private function formData(array $override = [])
    {
        return array_merge([
            'username'  => 'newuser' . uniqid(),
            'fname'     => 'New',
            'lname'     => 'User',
            'email'     => uniqid('new_') . '@example.com',
            'role'      => 'employee',
            'password'  => 'secret123',
            'status'    => 1,
            'phone'     => '81234567890',
            'address'   => 'Jl. Testing No. 1',
            'gender'    => 'female',
            'dob'       => '1999-05-05',
            'join_date' => '2024-02-02',
            'job_type'  => 'full-time',
            'city'      => 'Surabaya',
            'age'       => 27,
        ], $override);
    }

    public function test_salary_is_saved_when_creating_a_user()
    {
        $data = $this->formData(['salary' => 5000000]);

        $this->actingAs($this->makeAdmin())
            ->post('/user/store', $data)
            ->assertRedirect(route('user'));

        $this->assertDatabaseHas('users', ['email' => $data['email'], 'salary' => 5000000]);
    }

    public function test_salary_is_optional_when_creating_a_user()
    {
        $data = $this->formData();

        $this->actingAs($this->makeAdmin())
            ->post('/user/store', $data)
            ->assertSessionHasNoErrors();

        $this->assertDatabaseHas('users', ['email' => $data['email'], 'salary' => null]);
    }

    public function test_negative_salary_is_rejected()
    {
        $this->actingAs($this->makeAdmin())
            ->post('/user/store', $this->formData(['salary' => -1]))
            ->assertSessionHasErrors('salary');
    }

    public function test_non_numeric_salary_is_rejected()
    {
        $this->actingAs($this->makeAdmin())
            ->post('/user/store', $this->formData(['salary' => 'abc']))
            ->assertSessionHasErrors('salary');
    }
}
