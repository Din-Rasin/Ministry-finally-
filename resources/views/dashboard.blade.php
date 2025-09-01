@extends('layouts.app')

@section('title', 'Dashboard · Ministry Workflow')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div class="animate-slide-in">
            <div class="flex items-center gap-3 mb-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-500 text-white shadow-lg">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Dashboard</h1>
            </div>
            <p class="text-gray-600">Welcome back, {{ $user->name }} · <span class="font-medium text-indigo-600">{{ ucfirst(str_replace('_', ' ', $role)) }}</span></p>
        </div>
    </div>

        @if($role === 'sys_admin')
            <!-- System Admin Dashboard -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.1s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Total Users</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $total_users }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.2s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Departments</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $total_departments }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-sky-600 to-sky-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.3s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Workflows</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $total_workflows }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-600 to-amber-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.4s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Total Requests</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $total_requests }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 lg:grid-cols-3 mb-6">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-purple-100">
                            <svg class="h-5 w-5 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Request Status</h3>
                    </div>
                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-3 rounded-lg bg-amber-50 border border-amber-100">
                            <div class="flex items-center gap-3">
                                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-amber-100">
                                    <svg class="h-4 w-4 text-amber-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-700">Pending</span>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-amber-100 px-3 py-1 text-sm font-semibold text-amber-800">{{ $pending_requests }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                            <div class="flex items-center gap-3">
                                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-emerald-100">
                                    <svg class="h-4 w-4 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-700">Approved</span>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-emerald-100 px-3 py-1 text-sm font-semibold text-emerald-800">{{ $approved_requests }}</span>
                        </div>
                        <div class="flex items-center justify-between p-3 rounded-lg bg-rose-50 border border-rose-100">
                            <div class="flex items-center gap-3">
                                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-rose-100">
                                    <svg class="h-4 w-4 text-rose-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </div>
                                <span class="font-medium text-gray-700">Rejected</span>
                            </div>
                            <span class="inline-flex items-center rounded-full bg-rose-100 px-3 py-1 text-sm font-semibold text-rose-800">{{ $rejected_requests }}</span>
                        </div>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-blue-100">
                            <svg class="h-5 w-5 text-blue-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Users by Role</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach($users_by_role as $role_name => $count)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors">
                                <span class="font-medium text-gray-700">{{ ucfirst(str_replace('_', ' ', $role_name)) }}</span>
                                <span class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-indigo-100 text-indigo-800 font-bold text-sm">{{ $count }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-green-100">
                            <svg class="h-5 w-5 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M18 9v3m0 0v3m0-3h3m-3 0h-3m-2-5a4 4 0 11-8 0 4 4 0 018 0zM3 20a6 6 0 0112 0v1H3v-1z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Recent Users</h3>
                    </div>
                    <div class="space-y-3">
                        @foreach($recent_users as $recent_user)
                            <div class="flex items-center justify-between p-3 rounded-lg bg-gray-50 hover:bg-gray-100 transition-colors">
                                <div class="flex items-center gap-3">
                                    <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-indigo-100">
                                        <span class="text-xs font-semibold text-indigo-600">{{ strtoupper(substr($recent_user->name, 0, 1)) }}</span>
                                    </div>
                                    <span class="font-medium text-gray-700">{{ $recent_user->name }}</span>
                                </div>
                                <span class="text-sm text-gray-500">{{ $recent_user->created_at->diffForHumans() }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>

            <div class="flex flex-wrap gap-4">
                <a href="{{ route('admin.users.index') }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-indigo-700 hover:to-indigo-600 transition-all duration-300 hover:scale-105">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197m13.5-9a2.5 2.5 0 11-5 0 2.5 2.5 0 015 0z" />
                    </svg>
                    Manage Users
                    <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
                <a href="{{ route('admin.departments.index') }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-emerald-700 hover:to-emerald-600 transition-all duration-300 hover:scale-105">
                    <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                    </svg>
                    Manage Departments
                    <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                    </svg>
                </a>
            </div>

        @elseif($role === 'dept_admin')
            <!-- Department Admin Dashboard -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-3 mb-8">
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.1s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 20h5v-2a3 3 0 00-5.356-1.857M17 20H7m10 0v-2c0-.656-.126-1.283-.356-1.857M7 20H2v-2a3 3 0 015.356-1.857M7 20v-2c0-.656.126-1.283.356-1.857m0 0a5.002 5.002 0 019.288 0M15 7a3 3 0 11-6 0 3 3 0 016 0zm6 3a2 2 0 11-4 0 2 2 0 014 0zM7 10a2 2 0 11-4 0 2 2 0 014 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Department Users</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $department_users->count() }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.2s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Total Requests</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $department_requests }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-sky-600 to-sky-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.3s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Pending Requests</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $pending_dept_requests }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mb-6">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <h3 class="text-sm font-semibold text-gray-700 mb-2">Department Workflows</h3>
                    <div class="text-3xl font-bold text-indigo-600 mb-4">{{ $department_workflows }}</div>
                    <a href="{{ route('workflows.index') }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-indigo-700 hover:to-indigo-600 transition-all duration-300 hover:scale-105">
                        <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                        Manage Workflows
                        <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                        </svg>
                    </a>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-emerald-100">
                            <svg class="h-5 w-5 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Recent Department Requests</h3>
                    </div>
                    <div class="space-y-3">
                        @forelse($dept_recent_requests as $request)
                            <div class="group flex items-center justify-between rounded-lg border border-gray-100 p-4 hover:bg-gray-50 hover:border-emerald-200 transition-all duration-200">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900 group-hover:text-emerald-600 transition-colors">{{ $request->title }}</div>
                                    <div class="text-sm text-gray-500 mt-1">
                                        <span class="font-medium">{{ $request->user->name }}</span> · {{ $request->created_at->diffForHumans() }}
                                    </div>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {{ $request->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($request->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    @if($request->status === 'approved')
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @elseif($request->status === 'rejected')
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @else
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @endif
                                    {{ ucfirst($request->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="mt-2 text-gray-500">No recent requests</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>

        @elseif($role === 'approver')
            <!-- Approver Dashboard -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-600 to-amber-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.1s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Pending Approvals</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $pending_approvals }}</div>
                        @if($pending_approvals > 0)
                            <a href="{{ route('approvals.index') }}" class="mt-4 inline-flex items-center gap-2 rounded-lg bg-white/20 px-4 py-2 text-sm font-medium text-white hover:bg-white/30 transition-colors">
                                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                Review Now
                            </a>
                        @endif
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.2s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Total Approvals</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $total_approvals }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.3s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Approved</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $approved_count }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-rose-600 to-rose-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.4s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Rejected</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $rejected_count }}</div>
                    </div>
                </div>
            </div>

            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow mb-8">
                <div class="flex items-center gap-3 mb-4">
                    <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-sky-100">
                        <svg class="h-5 w-5 text-sky-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Recent Approvals</h3>
                </div>
                <div class="space-y-3">
                    @forelse($recent_approvals as $approval)
                        <div class="group flex items-center justify-between rounded-lg border border-gray-100 p-4 hover:bg-gray-50 hover:border-sky-200 transition-all duration-200">
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900 group-hover:text-sky-600 transition-colors">{{ $approval->request->title }}</div>
                                <div class="text-sm text-gray-500 mt-1">
                                    <span class="font-medium">{{ $approval->request->user->name }}</span> · {{ $approval->request->workflow->department->name }} · {{ $approval->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {{ $approval->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($approval->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-gray-100 text-gray-800') }}">
                                @if($approval->status === 'approved')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @elseif($approval->status === 'rejected')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                @else
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                                {{ ucfirst($approval->status) }}
                            </span>
                        </div>
                    @empty
                        <div class="text-center py-8">
                            <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                            <p class="mt-2 text-gray-500">No recent approvals</p>
                        </div>
                    @endforelse
                </div>
            </div>

        @else
            <!-- Regular User Dashboard -->
            <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-4 mb-8">
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-indigo-600 to-indigo-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.1s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">My Requests</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $my_requests }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-amber-600 to-amber-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.2s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Pending</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $pending_requests }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-emerald-600 to-emerald-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.3s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Approved</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $approved_requests }}</div>
                    </div>
                </div>
                <div class="group relative overflow-hidden rounded-2xl bg-gradient-to-br from-rose-600 to-rose-500 p-6 text-white shadow-xl hover:shadow-2xl transition-all duration-300 hover:scale-105 animate-slide-in" style="animation-delay: 0.4s">
                    <div class="absolute inset-0 bg-black/10 opacity-0 group-hover:opacity-100 transition-opacity"></div>
                    <div class="relative">
                        <div class="flex items-center gap-3 mb-2">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-white/20">
                                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                </svg>
                            </div>
                            <div class="text-sm font-medium opacity-90">Rejected</div>
                        </div>
                        <div class="text-4xl font-bold">{{ $rejected_requests }}</div>
                    </div>
                </div>
            </div>

            <div class="grid grid-cols-1 gap-6 md:grid-cols-2 mb-6">
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <h3 class="text-sm font-semibold text-gray-700 mb-4">Quick Actions</h3>
                    <div class="flex flex-wrap gap-4">
                        <a href="{{ route('requests.create') }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-emerald-600 to-emerald-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-emerald-700 hover:to-emerald-600 transition-all duration-300 hover:scale-105">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Submit New Request
                            <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                        <a href="{{ route('requests.index') }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-indigo-600 to-indigo-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-indigo-700 hover:to-indigo-600 transition-all duration-300 hover:scale-105">
                            <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                            View All Requests
                            <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                            </svg>
                        </a>
                    </div>
                </div>
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-4">
                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100">
                            <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Recent Requests</h3>
                    </div>
                    <div class="space-y-3">
                        @forelse($my_recent_requests as $request)
                            <div class="group flex items-center justify-between rounded-lg border border-gray-100 p-4 hover:bg-gray-50 hover:border-indigo-200 transition-all duration-200">
                                <div class="flex-1">
                                    <div class="font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $request->title }}</div>
                                    <div class="text-sm text-gray-500 mt-1">{{ $request->created_at->diffForHumans() }}</div>
                                </div>
                                <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {{ $request->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($request->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                    @if($request->status === 'approved')
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @elseif($request->status === 'rejected')
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @else
                                        <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                        </svg>
                                    @endif
                                    {{ ucfirst($request->status) }}
                                </span>
                            </div>
                        @empty
                            <div class="text-center py-8">
                                <svg class="mx-auto h-12 w-12 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                                </svg>
                                <p class="mt-2 text-gray-500">No requests yet</p>
                            </div>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif

        <!-- Common Recent Activity Section -->
        @if(isset($recent_requests) && $recent_requests->count() > 0)
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow animate-slide-in" style="animation-delay: 0.6s">
                <div class="flex items-center gap-3 mb-4">
                    <div class="inline-flex h-8 w-8 items-center justify-center rounded-lg bg-indigo-100">
                        <svg class="h-5 w-5 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Recent System Activity</h3>
                </div>
                <div class="space-y-3">
                    @foreach($recent_requests as $request)
                        <div class="group flex items-center justify-between rounded-lg border border-gray-100 p-4 hover:bg-gray-50 hover:border-indigo-200 transition-all duration-200">
                            <div class="flex-1">
                                <div class="font-semibold text-gray-900 group-hover:text-indigo-600 transition-colors">{{ $request->title }}</div>
                                <div class="text-sm text-gray-500 mt-1">
                                    <span class="font-medium">{{ $request->user->name }}</span> · {{ $request->workflow->department->name }} · {{ $request->created_at->diffForHumans() }}
                                </div>
                            </div>
                            <span class="inline-flex items-center gap-1 rounded-full px-3 py-1 text-xs font-semibold {{ $request->status === 'approved' ? 'bg-emerald-100 text-emerald-800' : ($request->status === 'rejected' ? 'bg-rose-100 text-rose-800' : 'bg-amber-100 text-amber-800') }}">
                                @if($request->status === 'approved')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                    </svg>
                                @elseif($request->status === 'rejected')
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                @else
                                    <svg class="h-3 w-3" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                                    </svg>
                                @endif
                                {{ ucfirst($request->status) }}
                            </span>
                        </div>
                    @endforeach
                </div>
            </div>
        @endif
@endsection
