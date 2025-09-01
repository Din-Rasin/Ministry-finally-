<?php

namespace App\Http\Controllers;

use App\Models\Request;
use App\Models\Workflow;
use App\Models\Approval;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class RequestController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        if ($user->role === 'sys_admin') {
            $requests = Request::with(['user', 'workflow'])->get();
        } elseif ($user->role === 'dept_admin') {
            $requests = Request::whereHas('user', function($query) use ($user) {
                $query->where('department_id', $user->department_id);
            })->with(['user', 'workflow'])->get();
        } else {
            $requests = Request::where('user_id', $user->id)
                ->with(['user', 'workflow'])
                ->get();
        }

        return view('requests.index', compact('requests'));
    }

    public function create()
    {
        $user = Auth::user();

        // Get workflows available for the user's department
        $workflows = Workflow::where('department_id', $user->department_id)
            ->with('department')
            ->get();

        return view('requests.create', compact('workflows'));
    }

    public function store(HttpRequest $request)
    {
        $user = Auth::user();

        $request->validate([
            'type' => 'required|in:leave,mission',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'workflow_id' => 'required|exists:workflows,id',
        ]);

        // Verify the workflow belongs to user's department
        $workflow = Workflow::find($request->workflow_id);
        if ($workflow->department_id !== $user->department_id) {
            return back()->withErrors(['workflow_id' => 'Invalid workflow selected.']);
        }

        // Create the request
        $newRequest = Request::create([
            'user_id' => $user->id,
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'workflow_id' => $request->workflow_id,
            'status' => 'pending',
        ]);

        // Create approval records for each step in the workflow
        $this->createApprovalChain($newRequest, $workflow);

        return redirect()->route('requests.index')->with('success', 'Request submitted successfully.');
    }

    public function show(Request $request)
    {
        $user = Auth::user();

        // Check if user can view this request
        if ($user->role !== 'sys_admin' &&
            $user->role !== 'dept_admin' &&
            $request->user_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $request->load(['user', 'workflow', 'approvals.approver']);
        return view('requests.show', compact('request'));
    }

    public function edit(Request $request)
    {
        $user = Auth::user();

        // Only allow editing if request is still pending and user owns it
        if ($request->user_id !== $user->id || $request->status !== 'pending') {
            abort(403, 'Cannot edit this request.');
        }

        $workflows = Workflow::where('department_id', $user->department_id)
            ->with('department')
            ->get();

        return view('requests.edit', compact('request', 'workflows'));
    }

    public function update(HttpRequest $request, Request $requestModel)
    {
        $user = Auth::user();

        // Only allow updating if request is still pending and user owns it
        if ($requestModel->user_id !== $user->id || $requestModel->status !== 'pending') {
            abort(403, 'Cannot update this request.');
        }

        $request->validate([
            'type' => 'required|in:leave,mission',
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'start_date' => 'required|date|after_or_equal:today',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'workflow_id' => 'required|exists:workflows,id',
        ]);

        // Verify the workflow belongs to user's department
        $workflow = Workflow::find($request->workflow_id);
        if ($workflow->department_id !== $user->department_id) {
            return back()->withErrors(['workflow_id' => 'Invalid workflow selected.']);
        }

        $requestModel->update([
            'type' => $request->type,
            'title' => $request->title,
            'description' => $request->description,
            'start_date' => $request->start_date,
            'end_date' => $request->end_date,
            'workflow_id' => $request->workflow_id,
        ]);

        // Delete existing approvals and create new ones
        $requestModel->approvals()->delete();
        $this->createApprovalChain($requestModel, $workflow);

        return redirect()->route('requests.index')->with('success', 'Request updated successfully.');
    }

    public function destroy(Request $request)
    {
        $user = Auth::user();

        // Only allow deletion if request is still pending and user owns it
        if ($request->user_id !== $user->id || $request->status !== 'pending') {
            abort(403, 'Cannot delete this request.');
        }

        $request->delete();

        return redirect()->route('requests.index')->with('success', 'Request deleted successfully.');
    }

    private function createApprovalChain(Request $request, Workflow $workflow)
    {
        foreach ($workflow->steps as $stepNumber => $approverId) {
            Approval::create([
                'request_id' => $request->id,
                'approver_id' => $approverId,
                'step_number' => $stepNumber + 1,
                'status' => 'pending',
            ]);
        }
    }
}
