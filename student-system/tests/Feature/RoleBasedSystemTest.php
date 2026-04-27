<?php

namespace Tests\Feature;

use App\Models\Student;
use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoleBasedSystemTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_account_is_seeded_with_expected_credentials(): void
    {
        $this->seed(DatabaseSeeder::class);

        $admin = User::where('username', 'admin')->first();

        $this->assertNotNull($admin);
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(auth()->getProvider()->validateCredentials($admin, [
            'password' => '@admin143',
        ]));
    }

    public function test_admin_created_students_receive_generated_student_ids(): void
    {
        $firstStudent = Student::create([
            'first_name' => 'Ana',
            'last_name' => 'Santos',
            'age' => 19,
            'course' => 'BSIT',
        ]);

        $secondStudent = Student::create([
            'first_name' => 'Ben',
            'last_name' => 'Reyes',
            'age' => 20,
            'course' => 'BSCS',
        ]);

        $this->assertSame('20260001', $firstStudent->student_id);
        $this->assertSame('20260002', $secondStudent->student_id);
    }

    public function test_student_can_only_sign_up_if_student_record_exists(): void
    {
        $existingStudent = Student::create([
            'first_name' => 'Cara',
            'last_name' => 'Lopez',
            'age' => 18,
            'course' => 'BSIT',
        ]);

        $successResponse = $this->post('/signup', [
            'student_id' => $existingStudent->student_id,
            'password' => 'secret12',
            'password_confirmation' => 'secret12',
        ]);

        $successResponse->assertRedirect('/login');
        $this->assertDatabaseHas('users', [
            'username' => $existingStudent->student_id,
            'role' => 'student',
            'student_id' => $existingStudent->id,
        ]);

        $invalidResponse = $this->from('/signup')->post('/signup', [
            'student_id' => '20269999',
            'password' => 'secret12',
            'password_confirmation' => 'secret12',
        ]);

        $invalidResponse->assertRedirect('/signup');
        $invalidResponse->assertSessionHasErrors('student_id');
        $this->assertDatabaseMissing('users', [
            'username' => '20269999',
        ]);
    }

    public function test_login_redirects_by_role_and_protects_role_routes(): void
    {
        $this->seed(DatabaseSeeder::class);

        $student = Student::create([
            'first_name' => 'Dina',
            'last_name' => 'Mora',
            'age' => 21,
            'course' => 'BSIS',
        ]);

        $studentUser = User::create([
            'name' => 'Dina Mora',
            'username' => $student->student_id,
            'password' => 'secret12',
            'role' => 'student',
            'student_id' => $student->id,
        ]);

        $adminLogin = $this->post('/login', [
            'username' => 'admin',
            'password' => '@admin143',
        ]);
        $adminLogin->assertRedirect('/dashboard');

        $this->actingAs($studentUser);
        $this->get('/dashboard')->assertForbidden();
        $this->get('/student/dashboard')->assertOk();
    }
}
