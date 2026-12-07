<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class ChangePasswordTest extends TestCase
{
    use DatabaseTransactions;

    private function makeEmployee()
    {
        return User::forceCreate([
            'username'  => 'tester_' . uniqid(),
            'email'     => uniqid('tester_') . '@example.com',
            'password'  => bcrypt('oldpass123'),
            'role'      => 'employee',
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

    public function test_guest_cannot_change_password()
    {
        $this->post('/update-password', [])->assertRedirect('/login');
    }

    public function test_change_password_page_loads()
    {
        $this->actingAs($this->makeEmployee())
            ->get('/change-password')
            ->assertStatus(200);
    }

    public function test_user_can_change_password()
    {
        $user = $this->makeEmployee();

        $this->actingAs($user)
            ->post('/update-password', [
                'current_password'          => 'oldpass123',
                'new_password'              => 'newpass456',
                'new_password_confirmation' => 'newpass456',
            ])
            ->assertRedirect(route('change.password'))
            ->assertSessionHasNoErrors();

        $this->assertTrue(Hash::check('newpass456', $user->fresh()->password));
    }

    public function test_wrong_current_password_is_rejected()
    {
        $user = $this->makeEmployee();

        $this->actingAs($user)
            ->post('/update-password', [
                'current_password'          => 'not-my-password',
                'new_password'              => 'newpass456',
                'new_password_confirmation' => 'newpass456',
            ])
            ->assertSessionHasErrors('current_password');

        $this->assertTrue(Hash::check('oldpass123', $user->fresh()->password));
    }

    public function test_new_password_must_be_at_least_8_characters()
    {
        $this->actingAs($this->makeEmployee())
            ->post('/update-password', [
                'current_password'          => 'oldpass123',
                'new_password'              => 'short',
                'new_password_confirmation' => 'short',
            ])
            ->assertSessionHasErrors('new_password');
    }

    public function test_new_password_confirmation_must_match()
    {
        $this->actingAs($this->makeEmployee())
            ->post('/update-password', [
                'current_password'          => 'oldpass123',
                'new_password'              => 'newpass456',
                'new_password_confirmation' => 'different789',
            ])
            ->assertSessionHasErrors('new_password');
    }

    public function test_new_password_must_differ_from_current()
    {
        $this->actingAs($this->makeEmployee())
            ->post('/update-password', [
                'current_password'          => 'oldpass123',
                'new_password'              => 'oldpass123',
                'new_password_confirmation' => 'oldpass123',
            ])
            ->assertSessionHasErrors('new_password');
    }
}
