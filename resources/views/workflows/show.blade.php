@extends('layouts.app')

@section('title', 'Workflow Details · Ministry Workflow')

@section('content')
    <div class="mb-8 flex items-center justify-between">
        <div class="animate-slide-in">
            <div class="flex items-center gap-3 mb-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-indigo-600 to-indigo-500 text-white shadow-lg">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Workflow Details</h1>
            </div>
            <p class="text-gray-600">View workflow configuration and approval chain</p>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('workflows.edit', $workflow) }}" class="group inline-flex items-center gap-3 rounded-xl bg-gradient-to-r from-blue-600 to-blue-500 px-6 py-3 text-sm font-semibold text-white shadow-lg hover:shadow-xl hover:from-blue-700 hover:to-blue-600 transition-all duration-300 hover:scale-105">
                <svg class="h-5 w-5" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                </svg>
                Edit Workflow
                <svg class="h-4 w-4 group-hover:translate-x-1 transition-transform" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7" />
                </svg>
            </a>
            <a href="{{ route('workflows.index') }}" class="inline-flex items-center gap-2 px-6 py-3 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-indigo-500 transition-colors">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                </svg>
                Back to List
            </a>
        </div>
    </div>

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Main Content -->
        <div class="lg:col-span-2 space-y-8">
            <!-- Workflow Information -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center gap-3 mb-6">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-indigo-100">
                        <svg class="h-6 w-6 text-indigo-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700">Workflow Information</h3>
                </div>

                <div class="grid grid-cols-1 md:grid-cols-2 gap-6">
                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm font-medium text-gray-500">Department</span>
                            <div class="flex items-center gap-2">
                                <div class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-green-100">
                                    <svg class="h-3 w-3 text-green-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4" />
                                    </svg>
                                </div>
                                <span class="text-sm text-gray-900">{{ $workflow->department->name }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm font-medium text-gray-500">Request Type</span>
                            <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium
                                @if($workflow->type === 'leave') bg-blue-100 text-blue-800
                                @elseif($workflow->type === 'mission') bg-green-100 text-green-800
                                @else bg-gray-100 text-gray-800
                                @endif">
                                @if($workflow->type === 'leave')
                                    <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z" />
                                    </svg>
                                @elseif($workflow->type === 'mission')
                                    <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 12a9 9 0 01-9 9m9-9a9 9 0 00-9-9m9 9H3m9 9v-9m0 9c-1.657 0-3-4.03-3-9s1.343-9 3-9m0 18c1.657 0 3-4.03 3-9s-1.343-9-3-9" />
                                    </svg>
                                @endif
                                {{ ucfirst($workflow->type) }}
                            </span>
                        </div>
                    </div>

                    <div class="space-y-4">
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm font-medium text-gray-500">Created By</span>
                            <div class="flex items-center gap-2">
                                <div class="inline-flex h-6 w-6 items-center justify-center rounded-full bg-gray-100">
                                    <span class="text-xs font-semibold text-gray-600">{{ strtoupper(substr($workflow->creator->name, 0, 1)) }}</span>
                                </div>
                                <span class="text-sm text-gray-900">{{ $workflow->creator->name }}</span>
                            </div>
                        </div>
                        <div class="flex justify-between items-center py-2 border-b border-gray-100">
                            <span class="text-sm font-medium text-gray-500">Created</span>
                            <span class="text-sm text-gray-900">{{ $workflow->created_at->format('M j, Y \a\t g:i A') }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Approval Chain -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center gap-3 mb-6">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-purple-100">
                        <svg class="h-6 w-6 text-purple-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                        </svg>
                    </div>
                    <h3 class="text-xl font-semibold text-gray-700">Approval Chain</h3>
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-medium bg-purple-100 text-purple-800">
                        {{ count($workflow->steps) }} {{ Str::plural('step', count($workflow->steps)) }}
                    </span>
                </div>

                <div class="space-y-4">
                    @foreach($workflow->steps as $index => $approverId)
                        @php
                            $approver = $approvers[$approverId] ?? null;
                            $stepNumber = $index + 1;
                        @endphp
                        <div class="flex items-center gap-4 p-4 rounded-lg border border-gray-100 hover:bg-gray-50 transition-colors">
                            <div class="inline-flex h-10 w-10 items-center justify-center rounded-full bg-gradient-to-br from-purple-500 to-purple-400 text-white font-semibold">
                                {{ $stepNumber }}
                            </div>
                            <div class="flex-1">
                                @if($approver)
                                    <div class="flex items-center gap-3">
                                        <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-gradient-to-br from-indigo-500 to-indigo-400 text-white font-semibold text-sm">
                                            {{ strtoupper(substr($approver->name, 0, 1)) }}
                                        </div>
                                        <div>
                                            <div class="text-sm font-medium text-gray-900">{{ $approver->name }}</div>
                                            <div class="text-xs text-gray-500">{{ $approver->email }}</div>
                                        </div>
                                    </div>
                                    <div class="mt-1">
                                        <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium bg-gray-100 text-gray-800">
                                            {{ ucfirst(str_replace('_', ' ', $approver->role)) }}
                                        </span>
                                    </div>
                                @else
                                    <div class="text-sm text-red-600 font-medium">Approver not found</div>
                                    <div class="text-xs text-gray-500">ID: {{ $approverId }}</div>
                                @endif
                            </div>
                            @if($index < count($workflow->steps) - 1)
                                <div class="flex items-center justify-center">
                                    <svg class="h-5 w-5 text-gray-400" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3" />
                                    </svg>
                                </div>
                            @endif
                        </div>
                    @endforeach
                </div>
            </div>
        </div>

        <!-- Sidebar -->
        <div class="space-y-8">
            <!-- Statistics -->
            <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                <div class="flex items-center gap-3 mb-6">
                    <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-100">
                        <svg class="h-6 w-6 text-emerald-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z" />
                        </svg>
                    </div>
                    <h3 class="text-lg font-semibold text-gray-700">Statistics</h3>
                </div>

                <div class="space-y-4">
                    <div class="flex justify-between items-center p-3 rounded-lg bg-blue-50 border border-blue-100">
                        <span class="text-sm font-medium text-blue-700">Total Requests</span>
                        <span class="text-lg font-bold text-blue-800">{{ $workflow->requests->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 rounded-lg bg-amber-50 border border-amber-100">
                        <span class="text-sm font-medium text-amber-700">Pending</span>
                        <span class="text-lg font-bold text-amber-800">{{ $workflow->requests->where('status', 'pending')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 rounded-lg bg-emerald-50 border border-emerald-100">
                        <span class="text-sm font-medium text-emerald-700">Approved</span>
                        <span class="text-lg font-bold text-emerald-800">{{ $workflow->requests->where('status', 'approved')->count() }}</span>
                    </div>
                    <div class="flex justify-between items-center p-3 rounded-lg bg-red-50 border border-red-100">
                        <span class="text-sm font-medium text-red-700">Rejected</span>
                        <span class="text-lg font-bold text-red-800">{{ $workflow->requests->where('status', 'rejected')->count() }}</span>
                    </div>
                </div>
            </div>

            <!-- Recent Requests -->
            @if($workflow->requests->count() > 0)
                <div class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
                    <div class="flex items-center gap-3 mb-6">
                        <div class="inline-flex h-10 w-10 items-center justify-center rounded-lg bg-orange-100">
                            <svg class="h-6 w-6 text-orange-600" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
                            </svg>
                        </div>
                        <h3 class="text-lg font-semibold text-gray-700">Recent Requests</h3>
                    </div>

                    <div class="space-y-3">
                        @foreach($workflow->requests->take(5) as $request)
                            <div class="flex items-center justify-between p-3 rounded-lg border border-gray-100 hover:bg-gray-50 transition-colors">
                                <div class="flex-1">
                                    <div class="text-sm font-medium text-gray-900">{{ $request->title }}</div>
                                    <div class="text-xs text-gray-500">By {{ $request->user->name }}</div>
                                </div>
                                <span class="inline-flex items-center px-2 py-0.5 rounded text-xs font-medium
                                    @if($request->status === 'approved') bg-emerald-100 text-emerald-800
                                    @elseif($request->status === 'rejected') bg-red-100 text-red-800
                                    @else bg-amber-100 text-amber-800
                                    @endif">
                                    @if($request->status === 'approved')
                                        <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                                        </svg>
                                    @elseif($request->status === 'rejected')
                                        <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12" />
                                        </svg>
                                    @else
                                        <svg class="h-3 w-3 mr-1" fill="none" viewBox="0 0 24 24" stroke="currentColor">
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
        </div>
    </div>
@endsection