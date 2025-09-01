<?php

namespace App\Http\Controllers;

use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DepartmentController extends Controller
{
    public function index()
    {
        $departments = Department::with(['users', 'manager'])->get();
        return view('departments.index', compact('departments'));
    }

    public function create()
    {
        $managers = User::whereIn('role', ['dept_admin', 'sys_admin'])->get();
        return view('departments.create', compact('managers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments',
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        Department::create($request->all());

        return redirect()->route('admin.departments.index')->with('success', 'Department created successfully.');
    }

    public function show(Department $department)
    {
        $department->load(['users', 'manager', 'workflows']);
        return view('departments.show', compact('department'));
    }

    public function edit(Department $department)
    {
        $managers = User::whereIn('role', ['dept_admin', 'sys_admin'])->get();
        return view('departments.edit', compact('department', 'managers'));
    }

    public function update(Request $request, Department $department)
    {
        $request->validate([
            'name' => 'required|string|max:255|unique:departments,name,' . $department->id,
            'description' => 'nullable|string',
            'manager_id' => 'nullable|exists:users,id',
        ]);

        $department->update($request->all());

        return redirect()->route('admin.departments.index')->with('success', 'Department updated successfully.');
    }

    public function destroy(Department $department)
    {
        // Check if department has users
        if ($department->users()->count() > 0) {
            return redirect()->route('admin.departments.index')->with('error', 'Cannot delete department with assigned users.');
        }

        $department->delete();

        return redirect()->route('admin.departments.index')->with('success', 'Department deleted successfully.');
    }

    public function assignUser(Request $request, Department $department)
    {
        $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($request->user_id);
        $user->update(['department_id' => $department->id]);

        return redirect()->back()->with('success', 'User assigned to department successfully.');
    }

    public function removeUser(Department $department, User $user)
    {
        if ($user->department_id === $department->id) {
            $user->update(['department_id' => null]);
        }

        return redirect()->back()->with('success', 'User removed from department successfully.');
    }
}
