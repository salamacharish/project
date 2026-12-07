<?php

namespace App\Http\Controllers;

use App\Models\Department;
use Illuminate\Http\Request;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::withCount('students')->orderBy('college')->paginate(10);

        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        return view('departments.create');
    }

    public function store(Request $request)
    {
        $data = $request->validate([
            'department_id' => ['required', 'string', 'max:50', 'unique:department,department_id'],
            'college' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        Department::create($data);

        return redirect()->route('departments.index')->with('success', 'Department added.');
    }

    public function show(Department $department)
    {
        $department->load('students.user');

        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        return view('departments.edit', compact('department'));
    }

    public function update(Request $request, Department $department)
    {
        $data = $request->validate([
            'college' => ['required', 'string', 'max:100'],
            'description' => ['nullable', 'string'],
        ]);

        $department->update($data);

        return redirect()->route('departments.index')->with('success', 'Department updated.');
    }

    public function destroy(Department $department)
    {
        if ($department->students()->exists()) {
            return back()->with('error', 'Cannot delete a department that still has students.');
        }

        $department->delete();

        return redirect()->route('departments.index')->with('success', 'Department deleted.');
    }
}
