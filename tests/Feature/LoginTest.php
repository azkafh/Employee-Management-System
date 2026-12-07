<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Auth\Notifications\ResetPassword;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Support\Facades\Notification;
use Tests\TestCase;

class LoginTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser($role = 'employee')
    {
        return User::forceCreate([
            'username'  => 'tester_' . uniqid(),
            'email'     => uniqid('tester_') . '@example.com',
            'password'  => bcrypt('secret123'),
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

    public function test_login_page_loads_for_guests()
    {
        $this->get('/login')->assertStatus(200);
    }

    public function test_valid_credentials_log_in_and_go_to_dashboard()
    {
        $user = $this->makeUser();

        $this->post('/login', ['email' => $user->email, 'password' => 'secret123'])
            ->assertRedirect(route('dashboard'));

        $this->assertAuthenticatedAs($user);
    }

    public function test_wrong_password_is_rejected()
    {
        $user = $this->makeUser();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'wrong-password'])
            ->assertRedirect('/login')
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_unknown_email_is_rejected()
    {
        $this->from('/login')
            ->post('/login', ['email' => 'nobody@example.com', 'password' => 'secret123'])
            ->assertSessionHasErrors('email');

        $this->assertGuest();
    }

    public function test_logout_ends_the_session_and_returns_to_login()
    {
        $this->actingAs($this->makeUser())
            ->post('/logout')
            ->assertRedirect(route('login'));

        $this->assertGuest();
    }

    public function test_lost_password_form_is_real()
    {
        $html = $this->get('/login')->getContent();

        $this->assertEquals(0, substr_count($html, 'index.html'), 'recover form must not post to index.html');
        $this->assertGreaterThanOrEqual(1, substr_count($html, route('password.email')), 'recover form must post to password.email');
    }

    public function test_reset_link_is_sent_to_a_registered_email()
    {
        Notification::fake();
        $user = $this->makeUser();

        $this->from('/login')
            ->post(route('password.email'), ['email' => $user->email])
            ->assertSessionHas('status');

        Notification::assertSentTo($user, ResetPassword::class);
    }

    public function test_login_page_has_remember_me_checkbox()
    {
        $html = $this->get('/login')->getContent();

        $this->assertGreaterThanOrEqual(1, substr_count($html, 'name="remember"'));
    }

    public function test_email_is_kept_after_a_failed_login()
    {
        $user = $this->makeUser();

        $this->from('/login')
            ->post('/login', ['email' => $user->email, 'password' => 'wrong-password']);

        $html = $this->get('/login')->getContent();

        $this->assertGreaterThanOrEqual(1, substr_count($html, 'value="' . $user->email . '"'));
    }
}
