<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Department;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Auth;

class UserController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Only sys_admin can view all users
        if ($user->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $users = User::with(['department'])->get();
        $departments = Department::all();

        return view('admin.users.index', compact('users', 'departments'));
    }

    public function create()
    {
        $user = Auth::user();

        // Only sys_admin can create users
        if ($user->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $departments = Department::all();

        return view('admin.users.create', compact('departments'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        // Only sys_admin can create users
        if ($user->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:8|confirmed',
            'role' => 'required|in:sys_admin,dept_admin,approver,user',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => $request->role,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('admin.users')->with('success', 'User created successfully.');
    }

    public function show(User $user)
    {
        $currentUser = Auth::user();

        // Only sys_admin can view user details
        if ($currentUser->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $user->load(['department', 'requests.workflow', 'approvals.request']);

        return view('admin.users.show', compact('user'));
    }

    public function edit(User $user)
    {
        $currentUser = Auth::user();

        // Only sys_admin can edit users
        if ($currentUser->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $departments = Department::all();

        return view('admin.users.edit', compact('user', 'departments'));
    }

    public function update(Request $request, User $user)
    {
        $currentUser = Auth::user();

        // Only sys_admin can update users
        if ($currentUser->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users,email,' . $user->id,
            'role' => 'required|in:sys_admin,dept_admin,approver,user',
            'department_id' => 'nullable|exists:departments,id',
        ]);

        $user->update([
            'name' => $request->name,
            'email' => $request->email,
            'role' => $request->role,
            'department_id' => $request->department_id,
        ]);

        return redirect()->route('admin.users')->with('success', 'User updated successfully.');
    }

    public function destroy(User $user)
    {
        $currentUser = Auth::user();

        // Only sys_admin can delete users
        if ($currentUser->role !== 'sys_admin') {
            abort(403, 'Unauthorized');
        }

        // Prevent deleting self
        if ($user->id === $currentUser->id) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete your own account.');
        }

        // Check if user has pending requests
        if ($user->requests()->where('status', 'pending')->count() > 0) {
            return redirect()->route('admin.users')->with('error', 'Cannot delete user with pending requests.');
        }

        $user->delete();

        return redirect()->route('admin.users')->with('success', 'User deleted successfully.');
    }
}
