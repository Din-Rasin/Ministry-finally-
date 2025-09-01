<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\DashboardController;
use App\Http\Controllers\DepartmentController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\WorkflowController;
use App\Http\Controllers\ApprovalController;
use App\Http\Controllers\RequestController;

// API Docs (Swagger UI)
Route::get('/api/docs', function () {
    return view('swagger');
})->name('api.docs');

Route::get('/', function () {
    if (Auth::check()) {
        return redirect()->route('dashboard');
    }
    return redirect()->route('login');
});

// Authentication Routes
Route::middleware(['guest'])->group(function () {
    Route::get('/login', [AuthController::class, 'showLoginForm'])->name('login');
    Route::post('/login', [AuthController::class, 'login']);
});
Route::post('/logout', [AuthController::class, 'logout'])->name('logout');

// Protected Routes
Route::middleware(['auth'])->group(function () {
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard');

    // Admin routes
    Route::middleware(['role:sys_admin'])->group(function () {
        Route::resource('/admin/users', UserController::class, ['as' => 'admin']);
        Route::resource('/admin/departments', DepartmentController::class, ['as' => 'admin']);
        Route::post('/admin/departments/{department}/assign-user', [DepartmentController::class, 'assignUser'])->name('admin.departments.assign-user');
        Route::delete('/admin/departments/{department}/remove-user/{user}', [DepartmentController::class, 'removeUser'])->name('admin.departments.remove-user');
        Route::resource('workflows', WorkflowController::class);
    });

    // Department admin routes
    Route::middleware(['role:dept_admin'])->group(function () {
        Route::resource('workflows', WorkflowController::class);
        Route::get('/dept-admin/workflow', [WorkflowController::class, 'index'])->name('dept-admin.workflow');
    });

    // Approver routes
    Route::middleware(['role:approver'])->group(function () {
        Route::get('/approvals', [ApprovalController::class, 'index'])->name('approvals.index');
        Route::get('/approvals/{approval}', [ApprovalController::class, 'show'])->name('approvals.show');
        Route::post('/approvals/{approval}/approve', [ApprovalController::class, 'approve'])->name('approvals.approve');
        Route::post('/approvals/{approval}/reject', [ApprovalController::class, 'reject'])->name('approvals.reject');
        Route::get('/approvals-history', [ApprovalController::class, 'history'])->name('approvals.history');
    });

    // User routes
    Route::resource('requests', RequestController::class);
});
