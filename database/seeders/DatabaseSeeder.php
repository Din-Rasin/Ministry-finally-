<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Department;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create departments
        $itDept = Department::create([
            'name' => 'IT Department',
            'description' => 'Information Technology Department',
        ]);

        $salesDept = Department::create([
            'name' => 'Sales Department',
            'description' => 'Sales and Marketing Department',
        ]);

        // Create system admin
        $admin = User::create([
            'name' => 'System Admin',
            'email' => 'admin@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'sys_admin',
        ]);

        // Create department managers (dept_admin role)
        $itManager = User::create([
            'name' => 'IT Manager',
            'email' => 'it.manager@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'dept_admin',
            'department_id' => $itDept->id,
        ]);

        $salesManager = User::create([
            'name' => 'Sales Manager',
            'email' => 'sales.manager@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'dept_admin',
            'department_id' => $salesDept->id,
        ]);

        // Create team leaders (regular users with leadership roles)
        $itTeamLeader = User::create([
            'name' => 'IT Team Leader',
            'email' => 'it.leader@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $itDept->id,
        ]);

        $salesTeamLeader = User::create([
            'name' => 'Sales Team Leader',
            'email' => 'sales.leader@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $salesDept->id,
        ]);

        // Create approvers
        $hrManager = User::create([
            'name' => 'HR Manager',
            'email' => 'hr@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        $cfo = User::create([
            'name' => 'CFO',
            'email' => 'cfo@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        $ceo = User::create([
            'name' => 'CEO',
            'email' => 'ceo@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'approver',
        ]);

        // Create regular users
        User::create([
            'name' => 'John Doe',
            'email' => 'john@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $itDept->id,
        ]);

        User::create([
            'name' => 'Jane Smith',
            'email' => 'jane@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $salesDept->id,
        ]);

        // Create workflows for IT Department
        // IT Leave: Team Leader → HR Manager
        $itLeaveWorkflow = \App\Models\Workflow::create([
            'department_id' => $itDept->id,
            'type' => 'leave',
            'steps' => [$itTeamLeader->id, $hrManager->id], // Team Leader → HR Manager
            'created_by' => $itManager->id,
        ]);

        // IT Mission: Team Leader → CEO
        $itMissionWorkflow = \App\Models\Workflow::create([
            'department_id' => $itDept->id,
            'type' => 'mission',
            'steps' => [$itTeamLeader->id, $ceo->id], // Team Leader → CEO
            'created_by' => $itManager->id,
        ]);

        // Create workflows for Sales Department
        // Sales Leave: Team Leader → CFO → HR Manager
        $salesLeaveWorkflow = \App\Models\Workflow::create([
            'department_id' => $salesDept->id,
            'type' => 'leave',
            'steps' => [$salesTeamLeader->id, $cfo->id, $hrManager->id], // Team Leader → CFO → HR Manager
            'created_by' => $salesManager->id,
        ]);

        // Sales Mission: Team Leader → CFO → HR Manager → CEO
        $salesMissionWorkflow = \App\Models\Workflow::create([
            'department_id' => $salesDept->id,
            'type' => 'mission',
            'steps' => [$salesTeamLeader->id, $cfo->id, $hrManager->id, $ceo->id], // Team Leader → CFO → HR Manager → CEO
            'created_by' => $salesManager->id,
        ]);

        // Create sample requests to demonstrate the workflow
        $itLeaveRequest = \App\Models\Request::create([
            'title' => 'Annual Leave Request',
            'description' => 'Requesting 5 days annual leave from Dec 15-20, 2024 for family vacation',
            'type' => 'leave',
            'user_id' => $itTeamLeader->id,
            'workflow_id' => $itLeaveWorkflow->id,
            'status' => 'pending',
            'start_date' => '2024-12-15',
            'end_date' => '2024-12-20',
        ]);

        $salesMissionRequest = \App\Models\Request::create([
            'title' => 'Business Trip to Singapore',
            'description' => 'Client meeting and product demonstration in Singapore for Q1 2025',
            'type' => 'mission',
            'user_id' => $salesTeamLeader->id,
            'workflow_id' => $salesMissionWorkflow->id,
            'status' => 'pending',
            'start_date' => '2025-01-15',
            'end_date' => '2025-01-18',
        ]);

        $salesLeaveRequest = \App\Models\Request::create([
            'title' => 'Personal Leave Request',
            'description' => 'Requesting 3 days personal leave for medical appointment',
            'type' => 'leave',
            'user_id' => 9, // Jane Smith
            'workflow_id' => $salesLeaveWorkflow->id,
            'status' => 'pending',
            'start_date' => '2024-12-10',
            'end_date' => '2024-12-12',
        ]);

        // Create sample approvals to demonstrate workflow progress
        // IT Leave Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $itLeaveRequest->id,
            'approver_id' => $itTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Approved for team planning purposes. Coverage arranged.',
            'step_number' => 1,
        ]);

        // Sales Mission Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $salesMissionRequest->id,
            'approver_id' => $salesTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Important client meeting - approved for business development',
            'step_number' => 1,
        ]);

        // Sales Leave Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $salesLeaveRequest->id,
            'approver_id' => $salesTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Medical leave approved. Best wishes for recovery.',
            'step_number' => 1,
        ]);

        // Sales Leave Request - Step 2: CFO Approval
        \App\Models\Approval::create([
            'request_id' => $salesLeaveRequest->id,
            'approver_id' => $cfo->id,
            'status' => 'approved',
            'comments' => 'Approved. Ensure work coverage during absence.',
            'step_number' => 2,
        ]);

        // Add more departments
        $hrDept = Department::create([
            'name' => 'HR Department',
            'description' => 'Human Resources Department',
        ]);

        $financeDept = Department::create([
            'name' => 'Finance Department',
            'description' => 'Finance and Accounting Department',
        ]);

        // Add more users
        $hrManager = User::create([
            'name' => 'HR Manager',
            'email' => 'hr.manager@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'dept_admin',
            'department_id' => $hrDept->id,
        ]);

        $financeManager = User::create([
            'name' => 'Finance Manager',
            'email' => 'finance.manager@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'dept_admin',
            'department_id' => $financeDept->id,
        ]);

        $hrTeamLeader = User::create([
            'name' => 'HR Team Leader',
            'email' => 'hr.leader@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $hrDept->id,
        ]);

        $financeTeamLeader = User::create([
            'name' => 'Finance Team Leader',
            'email' => 'finance.leader@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $financeDept->id,
        ]);

        // More regular users
        User::create([
            'name' => 'Alice Johnson',
            'email' => 'alice@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $itDept->id,
        ]);

        User::create([
            'name' => 'Bob Wilson',
            'email' => 'bob@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $salesDept->id,
        ]);

        User::create([
            'name' => 'Charlie Brown',
            'email' => 'charlie@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $hrDept->id,
        ]);

        User::create([
            'name' => 'Diana Prince',
            'email' => 'diana@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $financeDept->id,
        ]);

        User::create([
            'name' => 'Eve Adams',
            'email' => 'eve@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $itDept->id,
        ]);

        User::create([
            'name' => 'Frank Miller',
            'email' => 'frank@ministry.com',
            'password' => Hash::make('password'),
            'role' => 'user',
            'department_id' => $salesDept->id,
        ]);

        // Add more workflows
        // HR Leave: Team Leader → HR Manager
        $hrLeaveWorkflow = \App\Models\Workflow::create([
            'department_id' => $hrDept->id,
            'type' => 'leave',
            'steps' => [$hrTeamLeader->id, $hrManager->id],
            'created_by' => $hrManager->id,
        ]);

        // Finance Mission: Team Leader → CFO
        $financeMissionWorkflow = \App\Models\Workflow::create([
            'department_id' => $financeDept->id,
            'type' => 'mission',
            'steps' => [$financeTeamLeader->id, $cfo->id],
            'created_by' => $financeManager->id,
        ]);

        // Add more requests
        $hrLeaveRequest = \App\Models\Request::create([
            'title' => 'Sick Leave Request',
            'description' => 'Requesting 2 days sick leave due to illness',
            'type' => 'leave',
            'user_id' => $hrTeamLeader->id,
            'workflow_id' => $hrLeaveWorkflow->id,
            'status' => 'pending',
            'start_date' => '2024-12-05',
            'end_date' => '2024-12-06',
        ]);

        $financeMissionRequest = \App\Models\Request::create([
            'title' => 'Conference Attendance',
            'description' => 'Attending finance conference in Bangkok',
            'type' => 'mission',
            'user_id' => $financeTeamLeader->id,
            'workflow_id' => $financeMissionWorkflow->id,
            'status' => 'pending',
            'start_date' => '2025-02-10',
            'end_date' => '2025-02-12',
        ]);

        $itMissionRequest2 = \App\Models\Request::create([
            'title' => 'Training Workshop',
            'description' => 'Attending cybersecurity training workshop',
            'type' => 'mission',
            'user_id' => 10, // Alice Johnson
            'workflow_id' => $itMissionWorkflow->id,
            'status' => 'pending',
            'start_date' => '2025-01-20',
            'end_date' => '2025-01-22',
        ]);

        $salesLeaveRequest2 = \App\Models\Request::create([
            'title' => 'Maternity Leave Request',
            'description' => 'Requesting maternity leave for 3 months',
            'type' => 'leave',
            'user_id' => 11, // Bob Wilson
            'workflow_id' => $salesLeaveWorkflow->id,
            'status' => 'pending',
            'start_date' => '2025-03-01',
            'end_date' => '2025-05-31',
        ]);

        $hrMissionRequest = \App\Models\Request::create([
            'title' => 'Recruitment Trip',
            'description' => 'Travel for campus recruitment at universities',
            'type' => 'mission',
            'user_id' => $hrTeamLeader->id,
            'workflow_id' => $hrLeaveWorkflow->id, // Note: Using leave workflow for simplicity, but should be mission
            'status' => 'pending',
            'start_date' => '2025-02-15',
            'end_date' => '2025-02-17',
        ]);

        // Add more approvals
        // HR Leave Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $hrLeaveRequest->id,
            'approver_id' => $hrTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Approved. Get well soon.',
            'step_number' => 1,
        ]);

        // Finance Mission Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $financeMissionRequest->id,
            'approver_id' => $financeTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Approved for professional development.',
            'step_number' => 1,
        ]);

        // IT Mission Request 2 - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $itMissionRequest2->id,
            'approver_id' => $itTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Important training - approved.',
            'step_number' => 1,
        ]);

        // Sales Leave Request 2 - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $salesLeaveRequest2->id,
            'approver_id' => $salesTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Congratulations on the new addition to the family.',
            'step_number' => 1,
        ]);

        // HR Mission Request - Step 1: Team Leader Approval
        \App\Models\Approval::create([
            'request_id' => $hrMissionRequest->id,
            'approver_id' => $hrTeamLeader->id,
            'status' => 'approved',
            'comments' => 'Approved for recruitment activities.',
            'step_number' => 1,
        ]);
    }
}
