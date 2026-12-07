<?php

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Schema;

beforeEach(function () {
    Schema::dropIfExists('student');
    Schema::dropIfExists('department');
    Schema::dropIfExists('users');

    Schema::create('users', function (Blueprint $table) {
        $table->id();
        $table->string('name');
        $table->string('email')->unique();
        $table->string('password');
        $table->boolean('is_active')->default(true);
        $table->string('role')->default('student');
        $table->timestamps();
    });

    Schema::create('department', function (Blueprint $table) {
        $table->id();
        $table->string('department_id', 50)->unique();
        $table->string('college', 100);
        $table->text('description')->nullable();
        $table->timestamps();
    });

    Schema::create('student', function (Blueprint $table) {
        $table->id();
        $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
        $table->string('student_id', 50)->nullable()->unique();
        $table->string('name', 100);
        $table->string('lastname', 100);
        $table->string('middlename', 100)->nullable();
        $table->string('department_id', 50)->nullable();
        $table->foreign('department_id')->references('department_id')->on('department');
        $table->timestamps();
    });
});

function makeStudentProfileUser(string $name, string $email, string $role = 'student'): User
{
    return User::create([
        'name' => $name,
        'email' => $email,
        'password' => 'password',
        'role' => $role,
        'is_active' => true,
    ]);
}

function makeStudentProfileDepartment(string $departmentId = 'SCI'): Department
{
    return Department::create([
        'department_id' => $departmentId,
        'college' => $departmentId === 'SCI' ? 'College of Science' : 'College of Engineering',
    ]);
}

function makeStudentProfileRecord(User $user, Department $department, string $studentId): Student
{
    return Student::create([
        'user_id' => $user->id,
        'student_id' => $studentId,
        'name' => 'Student',
        'middlename' => 'Middle',
        'lastname' => 'Name',
        'department_id' => $department->department_id,
    ]);
}

test('guests are redirected to login from the student dashboard and profile routes', function () {
    $this->get(route('student.dashboard'))
        ->assertRedirectToRoute('login');

    $this->get(route('student.profile.edit'))
        ->assertRedirectToRoute('login');

    $this->put(route('student.profile.update'), [])
        ->assertRedirectToRoute('login');

    $this->put(route('student.profile.password'), [])
        ->assertRedirectToRoute('login');
});

test('a student can view only their own profile', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');
    $otherUser = makeStudentProfileUser('Other Account', 'other@example.com');
    $department = makeStudentProfileDepartment();
    $student = makeStudentProfileRecord($user, $department, 'S-100');
    makeStudentProfileRecord($otherUser, $department, 'S-200');

    $response = $this->actingAs($user)->get(route('student.profile.edit'));

    $response->assertOk()
        ->assertViewIs('student.profile.edit')
        ->assertSee('S-100')
        ->assertSee('student@example.com')
        ->assertDontSee('S-200')
        ->assertDontSee('other@example.com');
});

test('a student dashboard shows their details and only student sidebar links', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');
    $department = makeStudentProfileDepartment();
    makeStudentProfileRecord($user, $department, 'S-100');

    $response = $this->actingAs($user)->get(route('student.dashboard'));

    $response->assertOk()
        ->assertViewIs('student.dashboard')
        ->assertSee('S-100')
        ->assertSee('College of Science')
        ->assertSee(route('student.profile.edit'))
        ->assertSee('class="nav-link active" href="'.route('student.dashboard').'"', false)
        ->assertSee('My Profile')
        ->assertDontSee('User Management')
        ->assertDontSee('Student Management');
});

test('admins retain the existing admin sidebar links', function () {
    $admin = makeStudentProfileUser('Admin Account', 'admin@example.com', 'admin');
    Route::get('/test/sidebar', fn () => view('partials.sidebar'))
        ->middleware('auth')
        ->name('test.sidebar');

    $this->actingAs($admin)
        ->get('/test/sidebar')
        ->assertSee('User Management')
        ->assertSee('Student Management')
        ->assertSee('Department')
        ->assertDontSee('My Profile');
});

test('non-students cannot access student dashboard or profile actions', function () {
    $admin = makeStudentProfileUser('Admin Account', 'admin@example.com', 'admin');

    $this->actingAs($admin)
        ->get(route('student.dashboard'))
        ->assertForbidden();

    $this->actingAs($admin)
        ->put(route('student.profile.update'), [])
        ->assertForbidden();
});

test('a student can update their profile without changing another student', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');
    $otherUser = makeStudentProfileUser('Other Account', 'other@example.com');
    $department = makeStudentProfileDepartment();
    $otherDepartment = makeStudentProfileDepartment('ENG');
    $student = makeStudentProfileRecord($user, $department, 'S-100');
    $otherStudent = makeStudentProfileRecord($otherUser, $otherDepartment, 'S-200');

    $response = $this->actingAs($user)->put(route('student.profile.update'), [
        'user_name' => 'Updated Account',
        'email' => 'student@example.com',
        'student_id' => 'S-101',
        'student_name' => 'Updated',
        'middlename' => '',
        'lastname' => 'Student',
        'department_id' => 'ENG',
        'user_id' => $otherUser->id,
        'id' => $otherStudent->id,
    ]);

    $response->assertRedirectToRoute('student.profile.edit')
        ->assertSessionHas('success', 'Profile updated successfully.');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Updated Account',
        'email' => 'student@example.com',
    ]);
    $this->assertDatabaseHas('student', [
        'id' => $student->id,
        'user_id' => $user->id,
        'student_id' => 'S-101',
        'name' => 'Updated',
        'middlename' => null,
        'lastname' => 'Student',
        'department_id' => 'ENG',
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $otherUser->id,
        'name' => 'Other Account',
        'email' => 'other@example.com',
    ]);
    $this->assertDatabaseHas('student', [
        'id' => $otherStudent->id,
        'user_id' => $otherUser->id,
        'student_id' => 'S-200',
        'name' => 'Student',
        'department_id' => 'ENG',
    ]);
});

test('a student cannot update another students profile by id', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');
    $otherUser = makeStudentProfileUser('Other Account', 'other@example.com');
    $department = makeStudentProfileDepartment();
    $student = makeStudentProfileRecord($user, $department, 'S-100');
    $otherStudent = makeStudentProfileRecord($otherUser, $department, 'S-200');

    $this->actingAs($user)
        ->put('/student/profile/'.$otherStudent->id, [
            'user_name' => 'Compromised Account',
            'email' => 'compromised@example.com',
            'student_id' => 'S-300',
            'student_name' => 'Compromised',
            'lastname' => 'Student',
            'department_id' => 'SCI',
        ])
        ->assertNotFound();

    $this->assertDatabaseHas('student', [
        'id' => $student->id,
        'user_id' => $user->id,
        'student_id' => 'S-100',
    ]);
    $this->assertDatabaseHas('student', [
        'id' => $otherStudent->id,
        'user_id' => $otherUser->id,
        'student_id' => 'S-200',
        'name' => 'Student',
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $otherUser->id,
        'name' => 'Other Account',
        'email' => 'other@example.com',
    ]);
});

test('invalid profile data returns field errors without saving changes', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');
    $otherUser = makeStudentProfileUser('Other Account', 'other@example.com');
    $department = makeStudentProfileDepartment();
    $student = makeStudentProfileRecord($user, $department, 'S-100');
    makeStudentProfileRecord($otherUser, $department, 'S-200');

    $response = $this->actingAs($user)->put(route('student.profile.update'), [
        'user_name' => 'Updated Account',
        'email' => 'other@example.com',
        'student_id' => 'S-200',
        'student_name' => '',
        'middlename' => '',
        'lastname' => 'Student',
        'department_id' => 'MISSING',
    ]);

    $response->assertInvalid([
        'email' => 'The email has already been taken.',
        'student_id' => 'The student id has already been taken.',
        'student_name' => 'The student name field is required.',
        'department_id' => 'The selected department id is invalid.',
    ])->assertSessionHas('_old_input.email', 'other@example.com');

    $this->assertDatabaseHas('users', [
        'id' => $user->id,
        'name' => 'Student Account',
        'email' => 'student@example.com',
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $otherUser->id,
        'name' => 'Other Account',
        'email' => 'other@example.com',
    ]);
    $this->assertDatabaseHas('student', [
        'id' => $student->id,
        'student_id' => 'S-100',
        'name' => 'Student',
        'department_id' => 'SCI',
    ]);
});

test('a student can update their password after confirming the current password', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');

    $response = $this->actingAs($user)->put(route('student.profile.password'), [
        'current_password' => 'password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertRedirectToRoute('student.profile.edit')
        ->assertSessionHas('success', 'Password updated successfully.');

    expect(Hash::check('new-password', $user->fresh()->password))->toBeTrue();
});

test('a student cannot change their password with an incorrect current password', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');

    $response = $this->actingAs($user)->put(route('student.profile.password'), [
        'current_password' => 'wrong-password',
        'password' => 'new-password',
        'password_confirmation' => 'new-password',
    ]);

    $response->assertInvalid(['current_password']);

    expect(Hash::check('password', $user->fresh()->password))->toBeTrue();
});

test('student login redirects to the student dashboard', function () {
    $user = makeStudentProfileUser('Student Account', 'student@example.com');

    $this->post(route('process_login'), [
        'email' => $user->email,
        'password' => 'password',
    ])->assertRedirectToRoute('student.dashboard');
});
