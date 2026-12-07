<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\Student;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StudentController extends Controller
{
    public function index()
    {
        $students = Student::with(['user', 'department'])->latest()->paginate(10);

        return view('students.index', compact('students'));
    }

    public function create(Request $request)
    {
        $users = User::where('role', 'student')
            ->whereDoesntHave('student')
            ->orderBy('name')
            ->get();

        $departments = Department::orderBy('college')->get();

        return view('students.create', [
            'users' => $users,
            'departments' => $departments,
            'preselectedUserId' => $request->query('user_id'),
        ]);
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'user_id' => ['required', 'exists:users,id', 'unique:student,user_id'],
            'student_id' => ['required', 'string', 'max:50', 'unique:student,student_id'],
            'name' => ['required', 'string', 'max:100'],
            'middlename' => ['nullable', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'department_id' => ['required', 'exists:department,department_id'],
        ]);

        $user = User::find($data['user_id']);
        if ($user->role !== 'student') {
            return back()->withErrors(['user_id' => 'The selected user must have the Student role.'])->withInput();
        }

        Student::create([
            'user_id' => $data['user_id'],
            'student_id' => $data['student_id'],
            'name' => $data['name'],
            'middlename' => $data['middlename'],
            'lastname' => $data['lastname'],
            'department_id' => $data['department_id'],
        ]);

        return redirect()->route('students.index')->with('success', 'Student record linked.');
    }

    public function edit(Student $student)
    {
        $departments = Department::orderBy('college')->get();

        return view('students.edit', [
            'student' => $student->load('user'),
            'departments' => $departments,
        ]);
    }

    public function update(Request $request, Student $student)
    {
        $data = $request->validate([
            'student_id' => ['required', 'string', 'max:50', Rule::unique('student', 'student_id')->ignore($student->id)],
            'name' => ['required', 'string', 'max:100'],
            'middlename' => ['nullable', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'department_id' => ['required', 'exists:department,department_id'],
        ]);

        $student->update([
            'student_id' => $data['student_id'],
            'name' => $data['name'],
            'middlename' => $data['middlename'],
            'lastname' => $data['lastname'],
            'department_id' => $data['department_id'],
        ]);

        return redirect()->route('students.index')->with('success', 'Student record updated.');
    }

    public function destroy(Student $student)
    {
        $student->delete();

        return redirect()->route('students.index')->with('success', 'Student record deleted.');
    }
}
