<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class DashboardController extends Controller
{
    public function index()
    {
        $user = Auth::user();

        $data = [
            'user' => $user,
            'role' => $user->role,
        ];

        // Common data for all users
        $data['recent_requests'] = \App\Models\Request::with(['user', 'workflow'])
            ->orderBy('created_at', 'desc')
            ->take(5)
            ->get();

        // Add role-specific data
        switch ($user->role) {
            case 'sys_admin':
                $data = array_merge($data, $this->getSystemAdminData());
                break;
            case 'dept_admin':
                $data = array_merge($data, $this->getDepartmentAdminData($user));
                break;
            case 'approver':
                $data = array_merge($data, $this->getApproverData($user));
                break;
            default:
                $data = array_merge($data, $this->getUserData($user));
                break;
        }

        return view('dashboard', $data);
    }

    private function getSystemAdminData()
    {
        return [
            'total_users' => \App\Models\User::count(),
            'total_departments' => \App\Models\Department::count(),
            'total_workflows' => \App\Models\Workflow::count(),
            'total_requests' => \App\Models\Request::count(),
            'pending_requests' => \App\Models\Request::where('status', 'pending')->count(),
            'approved_requests' => \App\Models\Request::where('status', 'approved')->count(),
            'rejected_requests' => \App\Models\Request::where('status', 'rejected')->count(),
            'users_by_role' => \App\Models\User::selectRaw('role, COUNT(*) as count')
                ->groupBy('role')
                ->pluck('count', 'role'),
            'recent_users' => \App\Models\User::orderBy('created_at', 'desc')->take(5)->get(),
        ];
    }

    private function getDepartmentAdminData($user)
    {
        $departmentUsers = \App\Models\User::where('department_id', $user->department_id)->get();

        return [
            'department_users' => $departmentUsers,
            'department_requests' => \App\Models\Request::whereHas('user', function($q) use ($user) {
                $q->where('department_id', $user->department_id);
            })->count(),
            'pending_dept_requests' => \App\Models\Request::whereHas('user', function($q) use ($user) {
                $q->where('department_id', $user->department_id);
            })->where('status', 'pending')->count(),
            'department_workflows' => \App\Models\Workflow::where('department_id', $user->department_id)->count(),
            'dept_recent_requests' => \App\Models\Request::whereHas('user', function($q) use ($user) {
                $q->where('department_id', $user->department_id);
            })->with(['user', 'workflow'])->orderBy('created_at', 'desc')->take(5)->get(),
        ];
    }

    private function getApproverData($user)
    {
        return [
            'pending_approvals' => \App\Models\Approval::where('approver_id', $user->id)
                ->where('status', 'pending')->count(),
            'total_approvals' => \App\Models\Approval::where('approver_id', $user->id)->count(),
            'approved_count' => \App\Models\Approval::where('approver_id', $user->id)
                ->where('status', 'approved')->count(),
            'rejected_count' => \App\Models\Approval::where('approver_id', $user->id)
                ->where('status', 'rejected')->count(),
            'recent_approvals' => \App\Models\Approval::where('approver_id', $user->id)
                ->with(['request.user', 'request.workflow'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get(),
        ];
    }

    private function getUserData($user)
    {
        return [
            'my_requests' => \App\Models\Request::where('user_id', $user->id)->count(),
            'pending_requests' => \App\Models\Request::where('user_id', $user->id)
                ->where('status', 'pending')->count(),
            'approved_requests' => \App\Models\Request::where('user_id', $user->id)
                ->where('status', 'approved')->count(),
            'rejected_requests' => \App\Models\Request::where('user_id', $user->id)
                ->where('status', 'rejected')->count(),
            'my_recent_requests' => \App\Models\Request::where('user_id', $user->id)
                ->with(['workflow'])
                ->orderBy('created_at', 'desc')
                ->take(5)
                ->get(),
        ];
    }
}
