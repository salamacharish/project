<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StudentProfileController extends Controller
{
    public function dashboard(): View
    {
        $student = Auth::user()->student()->with('department')->first();

        return view('student.dashboard', compact('student'));
    }

    public function edit(): View
    {
        $user = Auth::user();
        $student = $user->student()->with('department')->firstOrFail();
        $departments = Department::orderBy('college')->get();
        $displayName = implode(' ', array_filter([
            $student->name,
            $student->middlename,
            $student->lastname,
        ]));
        $avatarUrl = 'https://ui-avatars.com/api/?name=Student&background=4e73df&color=fff';

        return view('student.profile.edit', compact('user', 'student', 'departments', 'displayName', 'avatarUrl'));
    }

    public function update(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $student = $user->student()->firstOrFail();

        $data = $request->validate([
            'user_name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', Rule::unique('users', 'email')->ignore($user->getKey())],
            'student_id' => ['nullable', 'string', 'max:50', Rule::unique('student', 'student_id')->ignore($student->getKey())],
            'student_name' => ['required', 'string', 'max:100'],
            'middlename' => ['nullable', 'string', 'max:100'],
            'lastname' => ['required', 'string', 'max:100'],
            'department_id' => ['nullable', 'string', 'max:50', 'exists:department,department_id'],
        ]);

        DB::transaction(function () use ($user, $student, $data): void {
            $user->update([
                'name' => $data['user_name'],
                'email' => $data['email'],
            ]);

            $student->update([
                'student_id' => $data['student_id'],
                'name' => $data['student_name'],
                'middlename' => $data['middlename'],
                'lastname' => $data['lastname'],
                'department_id' => $data['department_id'],
            ]);
        });

        return redirect()->route('student.profile.edit')->with('success', 'Profile updated successfully.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        $user = Auth::user();
        $user->password = Hash::make($data['password']);
        $user->save();

        return redirect()->route('student.profile.edit')->with('success', 'Password updated successfully.');
    }
}
