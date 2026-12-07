<?php

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Database\Schema\Blueprint;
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
        $table->string('student_id', 50)->unique();
        $table->string('name', 100);
        $table->string('lastname', 100);
        $table->string('middlename', 100)->nullable();
        $table->string('department_id', 50);
        $table->foreign('department_id')->references('department_id')->on('department');
        $table->timestamps();
    });
});

function makeStudentManagementUser(string $name, string $email, string $role = 'student'): User
{
    return User::create([
        'name' => $name,
        'email' => $email,
        'password' => 'password',
        'role' => $role,
        'is_active' => true,
    ]);
}

function makeStudentManagementDepartment(): Department
{
    return Department::create([
        'department_id' => 'SCI',
        'college' => 'College of Science',
    ]);
}

function makeStudentManagementRecord(User $user, Department $department): Student
{
    return Student::create([
        'user_id' => $user->id,
        'student_id' => 'S-100',
        'name' => 'Real',
        'middlename' => 'Middle',
        'lastname' => 'Name',
        'department_id' => $department->department_id,
    ]);
}

test('create form lists available student accounts and preselects the requested account', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $availableUser = makeStudentManagementUser('Account Name', 'available@example.com');
    $profiledUser = makeStudentManagementUser('Profiled Account', 'profiled@example.com');
    $department = makeStudentManagementDepartment();
    makeStudentManagementRecord($profiledUser, $department);

    $response = $this->actingAs($admin)
        ->get(route('students.create', ['user_id' => $availableUser->id]));

    $response->assertOk()
        ->assertSee('name="user_id"', false)
        ->assertSee('value="'.$availableUser->id.'"', false)
        ->assertSee('selected>', false)
        ->assertSee('Account Name - available@example.com')
        ->assertDontSee('Profiled Account')
        ->assertDontSee('name="email"', false)
        ->assertDontSee('name="password"', false)
        ->assertSee('name="name"', false)
        ->assertSee('name="middlename"', false)
        ->assertSee('name="lastname"', false);
});

test('create form links to user management when no student accounts are available', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');

    $response = $this->actingAs($admin)->get(route('students.create'));

    $response->assertOk()
        ->assertSeeText('No student accounts without a profile.')
        ->assertSeeText('Create a user with the Student role first')
        ->assertSee(route('users.create'))
        ->assertDontSee('<form', false);
});

test('store links an existing student account without creating a user', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $studentAccount = makeStudentManagementUser('Account Name', 'student@example.com');
    $department = makeStudentManagementDepartment();

    $response = $this->actingAs($admin)->post(route('students.store'), [
        'user_id' => $studentAccount->id,
        'student_id' => 'S-200',
        'name' => 'Real',
        'middlename' => 'Middle',
        'lastname' => 'Name',
        'department_id' => $department->department_id,
    ]);

    $response->assertRedirectToRoute('students.index');
    $this->assertDatabaseHas('student', [
        'user_id' => $studentAccount->id,
        'student_id' => 'S-200',
        'name' => 'Real',
        'middlename' => 'Middle',
        'lastname' => 'Name',
        'department_id' => $department->department_id,
    ]);
    $this->assertDatabaseCount('users', 2);
});

test('store rejects a user account that does not have the student role', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $otherAdmin = makeStudentManagementUser('Other Admin', 'other-admin@example.com', 'admin');
    $department = makeStudentManagementDepartment();

    $response = $this->actingAs($admin)->post(route('students.store'), [
        'user_id' => $otherAdmin->id,
        'student_id' => 'S-200',
        'name' => 'Real',
        'lastname' => 'Name',
        'department_id' => $department->department_id,
    ]);

    $response->assertInvalid([
        'user_id' => 'The selected user must have the Student role.',
    ]);
    $this->assertDatabaseCount('student', 0);
    $this->assertDatabaseCount('users', 2);
});

test('update changes only the student record and keeps its linked account', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $linkedUser = makeStudentManagementUser('Account Name', 'student@example.com');
    $otherUser = makeStudentManagementUser('Other Account', 'other@example.com');
    $department = makeStudentManagementDepartment();
    $student = makeStudentManagementRecord($linkedUser, $department);

    $response = $this->actingAs($admin)->put(route('students.update', $student), [
        'user_id' => $otherUser->id,
        'student_id' => 'S-201',
        'name' => 'Updated',
        'middlename' => '',
        'lastname' => 'Student',
        'department_id' => $department->department_id,
        'email' => 'changed@example.com',
        'password' => 'changed-password',
    ]);

    $response->assertRedirectToRoute('students.index');
    $this->assertDatabaseHas('student', [
        'id' => $student->id,
        'user_id' => $linkedUser->id,
        'student_id' => 'S-201',
        'name' => 'Updated',
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $linkedUser->id,
        'name' => 'Account Name',
        'email' => 'student@example.com',
    ]);
    $this->assertDatabaseHas('users', [
        'id' => $otherUser->id,
        'name' => 'Other Account',
        'email' => 'other@example.com',
    ]);
});

test('deleting a student record keeps its user account', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $studentAccount = makeStudentManagementUser('Account Name', 'student@example.com');
    $department = makeStudentManagementDepartment();
    $student = makeStudentManagementRecord($studentAccount, $department);

    $response = $this->actingAs($admin)->delete(route('students.destroy', $student));

    $response->assertRedirectToRoute('students.index');
    $this->assertDatabaseMissing('student', ['id' => $student->id]);
    $this->assertModelExists($studentAccount);
});

test('deleting a user also deletes its student record', function () {
    $admin = makeStudentManagementUser('Administrator', 'admin@example.com', 'admin');
    $studentAccount = makeStudentManagementUser('Account Name', 'student@example.com');
    $department = makeStudentManagementDepartment();
    $student = makeStudentManagementRecord($studentAccount, $department);

    $response = $this->actingAs($admin)->delete(route('users.destroy', $studentAccount));

    $response->assertRedirectToRoute('users.index');
    $this->assertDatabaseMissing('student', ['id' => $student->id]);
    $this->assertDatabaseMissing('users', ['id' => $studentAccount->id]);
});
