<?php

namespace Tests\Feature;

use App\User;
use Illuminate\Foundation\Testing\DatabaseTransactions;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class UserCrudTest extends TestCase
{
    use DatabaseTransactions;

    private function makeUser($role, array $override = [])
    {
        return User::forceCreate(array_merge([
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
        ], $override));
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

    public function test_admin_can_create_user_with_hashed_password_and_own_join_date()
    {
        $admin = $this->makeUser('admin');
        $data  = $this->formData();

        $this->actingAs($admin)
            ->post('/user/store', $data)
            ->assertRedirect(route('user'));

        $this->assertDatabaseHas('users', [
            'email'     => $data['email'],
            'role'      => 'employee',
            'join_date' => '2024-02-02',
            'dob'       => '1999-05-05',
        ]);

        $created = User::where('email', $data['email'])->first();
        $this->assertTrue(Hash::check('secret123', $created->password));
    }

    public function test_create_requires_password()
    {
        $this->actingAs($this->makeUser('admin'))
            ->post('/user/store', $this->formData(['password' => '']))
            ->assertSessionHasErrors('password');
    }

    public function test_create_rejects_duplicate_email()
    {
        $existing = $this->makeUser('employee');

        $this->actingAs($this->makeUser('admin'))
            ->post('/user/store', $this->formData(['email' => $existing->email]))
            ->assertSessionHasErrors('email');
    }

    public function test_create_rejects_invalid_role()
    {
        $this->actingAs($this->makeUser('admin'))
            ->post('/user/store', $this->formData(['role' => 'superadmin']))
            ->assertSessionHasErrors('role');
    }

    public function test_create_rejects_non_image_upload()
    {
        $this->actingAs($this->makeUser('admin'))
            ->post('/user/store', $this->formData([
                'image' => UploadedFile::fake()->create('shell.php', 10),
            ]))
            ->assertSessionHasErrors('image');
    }

    public function test_employee_cannot_create_user()
    {
        $this->actingAs($this->makeUser('employee'))
            ->post('/user/store', $this->formData())
            ->assertStatus(403);
    }

    public function test_update_without_new_image_keeps_existing_image()
    {
        $admin  = $this->makeUser('admin');
        $target = $this->makeUser('employee', ['image' => 'keep.jpg']);

        $this->actingAs($admin)
            ->post('/user/update/' . $target->id, $this->formData(['email' => $target->email]))
            ->assertRedirect(route('user'));

        $this->assertDatabaseHas('users', ['id' => $target->id, 'image' => 'keep.jpg']);
    }

    public function test_update_allows_keeping_own_email()
    {
        $admin  = $this->makeUser('admin');
        $target = $this->makeUser('employee');

        $this->actingAs($admin)
            ->post('/user/update/' . $target->id, $this->formData(['email' => $target->email]))
            ->assertSessionHasNoErrors();
    }
}
