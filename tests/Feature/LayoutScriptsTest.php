<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Tests\TestCase;

class LayoutScriptsTest extends TestCase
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

    private function assertScriptsLoadedOnce($html)
    {
        $this->assertEquals(1, substr_count($html, 'assets/libs/jquery/dist/jquery.min.js'), 'jQuery must load exactly once');
        $this->assertEquals(1, substr_count($html, 'bootstrap/dist/js/bootstrap.min.js'), 'Bootstrap JS must load exactly once');
        $this->assertEquals(1, substr_count($html, 'dist/js/custom.min.js'), 'custom.min.js must load exactly once');
        $this->assertEquals(0, substr_count($html, 'cdn.jsdelivr.net/jquery'), 'no second jQuery from jsdelivr');
        $this->assertEquals(0, substr_count($html, 'ajax/libs/jquery/'), 'no second jQuery from cdnjs');
        $this->assertEquals(0, substr_count($html, 'code.jquery.com'), 'no second jQuery from code.jquery.com');
        $this->assertEquals(0, substr_count($html, 'cdn.bootcss.com'), 'no dead http bootcss links');
    }

    public function test_admin_dashboard_loads_scripts_once()
    {
        $html = $this->actingAs($this->makeUser('admin'))->get('/dashboard')->getContent();
        $this->assertScriptsLoadedOnce($html);
    }

    public function test_employee_dashboard_loads_scripts_once()
    {
        $html = $this->actingAs($this->makeUser('employee'))->get('/dashboard')->getContent();
        $this->assertScriptsLoadedOnce($html);
    }

    public function test_leave_create_page_loads_scripts_once()
    {
        $html = $this->actingAs($this->makeUser('employee'))->get('/leave/create')->getContent();
        $this->assertScriptsLoadedOnce($html);
    }

    public function test_profile_page_loads_scripts_once()
    {
        $html = $this->actingAs($this->makeUser('admin'))->get('/profile')->getContent();
        $this->assertScriptsLoadedOnce($html);
    }

    public function test_user_list_page_loads_scripts_once()
    {
        $html = $this->actingAs($this->makeUser('admin'))->get('/user')->getContent();
        $this->assertScriptsLoadedOnce($html);
    }
}
