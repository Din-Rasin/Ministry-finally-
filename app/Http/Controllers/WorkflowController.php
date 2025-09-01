<?php

namespace App\Http\Controllers;

use App\Models\Workflow;
use App\Models\Department;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class WorkflowController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'sys_admin') {
            $workflows = Workflow::with(['department', 'creator'])->get();
        } elseif ($user->role === 'dept_admin') {
            $workflows = Workflow::where('department_id', $user->department_id)
                ->with(['department', 'creator'])
                ->get();
        } else {
            $workflows = collect(); // Empty collection for other roles
        }

        return view('workflows.index', compact('workflows'));
    }

    public function create()
    {
        $user = Auth::user();

        if ($user->role === 'sys_admin') {
            $departments = Department::all();
        } elseif ($user->role === 'dept_admin') {
            $departments = Department::where('id', $user->department_id)->get();
        } else {
            abort(403, 'Unauthorized');
        }

        $approvers = User::whereIn('role', ['approver', 'dept_admin', 'sys_admin'])->get();

        return view('workflows.create', compact('departments', 'approvers'));
    }

    public function store(Request $request)
    {
        $user = Auth::user();

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'type' => 'required|in:leave,mission',
            'approvers' => 'required|array|min:1',
            'approvers.*' => 'exists:users,id',
        ]);

        // Check if user can create workflow for this department
        if ($user->role !== 'sys_admin' && $user->department_id != $request->department_id) {
            abort(403, 'Unauthorized');
        }

        // Check if workflow already exists for this department and type
        $existingWorkflow = Workflow::where('department_id', $request->department_id)
            ->where('type', $request->type)
            ->first();

        if ($existingWorkflow) {
            return back()->withErrors(['type' => 'A workflow already exists for this department and request type.']);
        }

        Workflow::create([
            'department_id' => $request->department_id,
            'type' => $request->type,
            'steps' => $request->approvers, // Array of approver IDs in order
            'created_by' => $user->id,
        ]);

        return redirect()->route('workflows.index')->with('success', 'Workflow created successfully.');
    }

    public function show(Workflow $workflow)
    {
        $user = Auth::user();

        // Check if user can view this workflow
        if ($user->role !== 'sys_admin' && $workflow->department_id != $user->department_id) {
            abort(403, 'Unauthorized');
        }

        $workflow->load(['department', 'creator', 'requests']);
        $approvers = User::whereIn('id', $workflow->steps)->get()->keyBy('id');

        return view('workflows.show', compact('workflow', 'approvers'));
    }

    public function edit(Workflow $workflow)
    {
        $user = Auth::user();

        // Check if user can edit this workflow
        if ($user->role !== 'sys_admin' && $workflow->department_id != $user->department_id) {
            abort(403, 'Unauthorized');
        }

        if ($user->role === 'sys_admin') {
            $departments = Department::all();
        } else {
            $departments = Department::where('id', $user->department_id)->get();
        }

        $approvers = User::whereIn('role', ['approver', 'dept_admin', 'sys_admin'])->get();

        return view('workflows.edit', compact('workflow', 'departments', 'approvers'));
    }

    public function update(Request $request, Workflow $workflow)
    {
        $user = Auth::user();

        // Check if user can update this workflow
        if ($user->role !== 'sys_admin' && $workflow->department_id != $user->department_id) {
            abort(403, 'Unauthorized');
        }

        $request->validate([
            'department_id' => 'required|exists:departments,id',
            'type' => 'required|in:leave,mission',
            'approvers' => 'required|array|min:1',
            'approvers.*' => 'exists:users,id',
        ]);

        // Check if user can update workflow for this department
        if ($user->role !== 'sys_admin' && $user->department_id != $request->department_id) {
            abort(403, 'Unauthorized');
        }

        // Check if another workflow exists for this department and type (excluding current)
        $existingWorkflow = Workflow::where('department_id', $request->department_id)
            ->where('type', $request->type)
            ->where('id', '!=', $workflow->id)
            ->first();

        if ($existingWorkflow) {
            return back()->withErrors(['type' => 'A workflow already exists for this department and request type.']);
        }

        $workflow->update([
            'department_id' => $request->department_id,
            'type' => $request->type,
            'steps' => $request->approvers,
        ]);

        return redirect()->route('workflows.index')->with('success', 'Workflow updated successfully.');
    }

    public function destroy(Workflow $workflow)
    {
        $user = Auth::user();

        // Check if user can delete this workflow
        if ($user->role !== 'sys_admin' && $workflow->department_id != $user->department_id) {
            abort(403, 'Unauthorized');
        }

        // Check if workflow has pending requests
        if ($workflow->requests()->where('status', 'pending')->count() > 0) {
            return redirect()->back()->with('error', 'Cannot delete workflow with pending requests.');
        }

        $workflow->delete();

        return redirect()->route('workflows.index')->with('success', 'Workflow deleted successfully.');
    }
}
