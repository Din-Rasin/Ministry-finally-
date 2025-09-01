@extends('layouts.app')

@section('title', 'Edit Workflow · Ministry Workflow')

@section('content')
    <div class="mb-8">
        <div class="animate-slide-in">
            <div class="flex items-center gap-3 mb-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-600 to-orange-500 text-white shadow-lg">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Workflow</h1>
            </div>
            <p class="text-gray-600">Modify workflow settings and approval chain</p>
        </div>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('workflows.update', $workflow) }}" class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Department Selection -->
                <div>
                    <label for="department_id" class="block text-sm font-medium text-gray-700">Department</label>
                    <div class="mt-1">
                        <select name="department_id" id="department_id" required
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm transition-colors">
                            <option value="">Select Department</option>
                            @foreach($departments as $department)
                                <option value="{{ $department->id }}" {{ old('department_id', $workflow->department_id) == $department->id ? 'selected' : '' }}>
                                    {{ $department->name }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('department_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Request Type -->
                <div>
                    <label for="type" class="block text-sm font-medium text-gray-700">Request Type</label>
                    <div class="mt-1">
                        <select name="type" id="type" required
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm transition-colors">
                            <option value="">Select Request Type</option>
                            <option value="leave" {{ old('type', $workflow->type) == 'leave' ? 'selected' : '' }}>Leave Request</option>
                            <option value="mission" {{ old('type', $workflow->type) == 'mission' ? 'selected' : '' }}>Mission Request</option>
                        </select>
                    </div>
                    @error('type')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Approval Chain -->
                <div>
                    <label class="block text-sm font-medium text-gray-700">Approval Chain</label>
                    <p class="mt-1 text-sm text-gray-500">Select approvers in the order they should review the request</p>

                    <div class="mt-3 space-y-3" id="approvers-container">
                        @php
                            $existingApprovers = old('approvers', $workflow->steps ?? []);
                        @endphp
                        @foreach($existingApprovers as $index => $approverId)
                            <div class="flex items-center gap-3 p-4 border border-gray-200 rounded-lg approver-row">
                                <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 text-purple-600 font-semibold text-sm">
                                    {{ $index + 1 }}
                                </div>
                                <select class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm transition-colors approver-select" name="approvers[]" required>
                                    <option value="">Select Approver</option>
                                    @foreach($approvers as $approver)
                                        <option value="{{ $approver->id }}" {{ $approverId == $approver->id ? 'selected' : '' }}>
                                            {{ $approver->name }} - {{ $approver->email }} ({{ ucfirst(str_replace('_', ' ', $approver->role)) }})
                                        </option>
                                    @endforeach
                                </select>
                                <button type="button" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-colors remove-approver {{ count($existingApprovers) > 1 ? '' : 'opacity-0 pointer-events-none' }}">
                                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                                    </svg>
                                </button>
                            </div>
                        @endforeach
                    </div>

                    <div class="mt-4">
                        <button type="button" class="inline-flex items-center gap-2 px-4 py-2 border border-purple-300 rounded-lg shadow-sm text-sm font-medium text-purple-700 bg-purple-50 hover:bg-purple-100 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors" id="add-approver">
                            <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4" />
                            </svg>
                            Add Approver
                        </button>
                    </div>

                    @error('approvers')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Workflow Info -->
                <div class="border-t pt-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Workflow Information</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-500">Created:</span>
                            <span class="text-gray-900">{{ $workflow->created_at->format('M j, Y') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-500">Created by:</span>
                            <span class="text-gray-900">{{ $workflow->creator->name }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-4">
                <a href="{{ route('workflows.show', $workflow) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                    View Details
                </a>
                <a href="{{ route('workflows.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-purple-600 hover:bg-purple-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-purple-500 transition-all hover:scale-105">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Workflow
                </button>
            </div>
        </form>
    </div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    let approverCount = {{ count($existingApprovers) }};

    document.getElementById('add-approver').addEventListener('click', function() {
        approverCount++;
        const container = document.getElementById('approvers-container');

        const newRow = document.createElement('div');
        newRow.className = 'flex items-center gap-3 p-4 border border-gray-200 rounded-lg approver-row';
        newRow.innerHTML = `
            <div class="inline-flex h-8 w-8 items-center justify-center rounded-full bg-purple-100 text-purple-600 font-semibold text-sm">
                ${approverCount}
            </div>
            <select class="flex-1 rounded-lg border-gray-300 shadow-sm focus:border-purple-500 focus:ring-purple-500 sm:text-sm transition-colors approver-select" name="approvers[]" required>
                <option value="">Select Approver</option>
                @foreach($approvers as $approver)
                    <option value="{{ $approver->id }}">
                        {{ $approver->name }} - {{ $approver->email }} ({{ ucfirst(str_replace('_', ' ', $approver->role)) }})
                    </option>
                @endforeach
            </select>
            <button type="button" class="inline-flex items-center justify-center h-8 w-8 rounded-full bg-red-100 text-red-600 hover:bg-red-200 transition-colors remove-approver">
                <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                </svg>
            </button>
        `;

        container.appendChild(newRow);
        updateRemoveButtons();
    });

    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-approver')) {
            e.target.closest('.approver-row').remove();
            updateApproverNumbers();
            updateRemoveButtons();
        }
    });

    function updateApproverNumbers() {
        const rows = document.querySelectorAll('.approver-row');
        rows.forEach((row, index) => {
            const numberElement = row.querySelector('.inline-flex');
            if (numberElement) {
                numberElement.textContent = (index + 1);
            }
        });
        approverCount = rows.length;
    }

    function updateRemoveButtons() {
        const rows = document.querySelectorAll('.approver-row');
        rows.forEach((row, index) => {
            const removeBtn = row.querySelector('.remove-approver');
            if (rows.length > 1) {
                removeBtn.classList.remove('opacity-0', 'pointer-events-none');
            } else {
                removeBtn.classList.add('opacity-0', 'pointer-events-none');
            }
        });
    }

    // Initialize remove buttons
    updateRemoveButtons();
});
</script>
@endsection
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            let approverCount = {{ count($existingApprovers) }};

            document.getElementById('add-approver').addEventListener('click', function() {
                approverCount++;
                const container = document.getElementById('approvers-container');

                const newRow = document.createElement('div');
                newRow.className = 'input-group mb-2 approver-row';
                newRow.innerHTML = `
                    <span class="input-group-text">${approverCount}.</span>
                    <select class="form-control approver-select" name="approvers[]" required>
                        <option value="">Select Approver</option>
                        @foreach($approvers as $approver)
                            <option value="{{ $approver->id }}">
                                {{ $approver->name }} ({{ $approver->email }}) - {{ $approver->role }}
                            </option>
                        @endforeach
                    </select>
                    <button type="button" class="btn btn-outline-danger remove-approver">
                        <i class="fas fa-trash"></i> Remove
                    </button>
                `;

                container.appendChild(newRow);
                updateRemoveButtons();
            });

            document.addEventListener('click', function(e) {
                if (e.target.classList.contains('remove-approver') || e.target.closest('.remove-approver')) {
                    e.target.closest('.approver-row').remove();
                    updateApproverNumbers();
                    updateRemoveButtons();
                }
            });

            function updateApproverNumbers() {
                const rows = document.querySelectorAll('.approver-row');
                rows.forEach((row, index) => {
                    row.querySelector('.input-group-text').textContent = (index + 1) + '.';
                });
                approverCount = rows.length;
            }

            function updateRemoveButtons() {
                const rows = document.querySelectorAll('.approver-row');
                rows.forEach((row, index) => {
                    const removeBtn = row.querySelector('.remove-approver');
                    if (rows.length > 1) {
                        removeBtn.style.display = 'inline-block';
                    } else {
                        removeBtn.style.display = 'none';
                    }
                });
            }

            // Initialize remove buttons
            updateRemoveButtons();
        });
    </script>
</body>
</html>