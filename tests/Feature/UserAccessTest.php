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

    public function adminOnlyRoutes()
    {
        return [
            'list'   => ['get',  '/user'],
            'create' => ['get',  '/user/create'],
            'store'  => ['post', '/user/store'],
            'edit'   => ['get',  '/user/edit/{id}'],
            'update' => ['post', '/user/update/{id}'],
            'delete' => ['get',  '/user/delete/{id}'],
            'search' => ['get',  '/user/search?search=a'],
        ];
    }

    public function test_guest_is_redirected_to_login_on_user_search()
    {
        $this->get('/user/search?search=a')->assertRedirect('/login');
    }

    /**
     * @dataProvider adminOnlyRoutes
     */
    public function test_employee_is_forbidden_on_admin_routes($method, $uri)
    {
        $employee = $this->makeUser('employee');
        $target   = $this->makeUser('admin');

        $this->actingAs($employee)
            ->call($method, str_replace('{id}', $target->id, $uri))
            ->assertStatus(403);

        $this->assertNotNull(User::find($target->id), 'an employee must never be able to delete a user');
    }

    public function test_admin_can_search_users()
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/user/search?search=a')
            ->assertStatus(200)
            ->assertViewIs('admin.user.index')
            ->assertViewHas('users');
    }

    public function test_admin_can_open_user_list_with_correct_title()
    {
        $response = $this->actingAs($this->makeUser('admin'))->get('/user');

        $response->assertStatus(200)->assertViewIs('admin.user.index');
        $this->assertEquals(0, substr_count($response->getContent(), 'Admin Manager'));
    }

    public function test_admin_can_open_create_user_page()
    {
        $this->actingAs($this->makeUser('admin'))
            ->get('/user/create')
            ->assertStatus(200);
    }
}
