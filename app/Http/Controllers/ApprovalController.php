<?php

namespace App\Http\Controllers;

use App\Models\Approval;
use App\Models\Request;
use Illuminate\Http\Request as HttpRequest;
use Illuminate\Support\Facades\Auth;

class ApprovalController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        // Get pending approvals for this user
        $pendingApprovals = Approval::where('approver_id', $user->id)
            ->where('status', 'pending')
            ->with(['request.user', 'request.workflow'])
            ->orderBy('created_at', 'desc')
            ->get();

        return view('approvals.index', compact('pendingApprovals'));
    }

    public function show(Approval $approval)
    {
        $user = Auth::user();

        // Check if user can view this approval
        if ($approval->approver_id !== $user->id) {
            abort(403, 'Unauthorized');
        }

        $approval->load(['request.user', 'request.workflow', 'request.approvals.approver']);

        return view('approvals.show', compact('approval'));
    }

    public function approve(HttpRequest $request, Approval $approval)
    {
        $user = Auth::user();

        // Check if user can approve this request
        if ($approval->approver_id !== $user->id || $approval->status !== 'pending') {
            abort(403, 'Unauthorized or already processed');
        }

        $request->validate([
            'comments' => 'nullable|string|max:1000',
        ]);

        // Update this approval
        $approval->update([
            'status' => 'approved',
            'comments' => $request->comments,
            'approved_at' => now(),
        ]);

        // Check if this is the final approval
        $this->processNextStep($approval->request);

        return redirect()->route('approvals.index')->with('success', 'Request approved successfully.');
    }

    public function reject(HttpRequest $request, Approval $approval)
    {
        $user = Auth::user();

        // Check if user can reject this request
        if ($approval->approver_id !== $user->id || $approval->status !== 'pending') {
            abort(403, 'Unauthorized or already processed');
        }

        $request->validate([
            'comments' => 'required|string|max:1000',
        ]);

        // Update this approval
        $approval->update([
            'status' => 'rejected',
            'comments' => $request->comments,
            'approved_at' => now(),
        ]);

        // Reject the entire request
        $approval->request->update(['status' => 'rejected']);

        // Mark all subsequent approvals as cancelled
        Approval::where('request_id', $approval->request_id)
            ->where('step_number', '>', $approval->step_number)
            ->update(['status' => 'rejected']);

        return redirect()->route('approvals.index')->with('success', 'Request rejected successfully.');
    }

    private function processNextStep(Request $requestModel)
    {
        $currentStep = $requestModel->approvals()
            ->where('status', 'approved')
            ->max('step_number');

        $nextStep = $currentStep + 1;

        // Check if there are more steps
        $nextApproval = $requestModel->approvals()
            ->where('step_number', $nextStep)
            ->first();

        if ($nextApproval) {
            // There are more steps, keep status as in_progress
            $requestModel->update(['status' => 'in_progress']);
        } else {
            // This was the final approval
            $requestModel->update(['status' => 'approved']);
        }
    }

    public function history()
    {
        $user = Auth::user();

        // Get all approvals processed by this user
        $processedApprovals = Approval::where('approver_id', $user->id)
            ->whereIn('status', ['approved', 'rejected'])
            ->with(['request.user', 'request.workflow'])
            ->orderBy('approved_at', 'desc')
            ->get();

        return view('approvals.history', compact('processedApprovals'));
    }
}
