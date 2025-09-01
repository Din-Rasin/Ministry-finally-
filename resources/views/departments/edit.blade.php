@extends('layouts.app')

@section('title', 'Edit Department · Ministry Workflow')

@section('content')
    <div class="mb-8">
        <div class="animate-slide-in">
            <div class="flex items-center gap-3 mb-2">
                <div class="inline-flex h-10 w-10 items-center justify-center rounded-xl bg-gradient-to-br from-orange-600 to-orange-500 text-white shadow-lg">
                    <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M11 5H6a2 2 0 00-2 2v11a2 2 0 002 2h11a2 2 0 002-2v-5m-1.414-9.414a2 2 0 112.828 2.828L11.828 15H9v-2.828l8.586-8.586z" />
                    </svg>
                </div>
                <h1 class="text-3xl font-bold text-gray-900">Edit Department</h1>
            </div>
            <p class="text-gray-600">Update department information and settings</p>
        </div>
    </div>

    <div class="max-w-2xl">
        <form method="POST" action="{{ route('admin.departments.update', $department) }}" class="rounded-xl border border-gray-200 bg-white p-6 shadow-lg hover:shadow-xl transition-shadow">
            @csrf
            @method('PUT')

            <div class="space-y-6">
                <!-- Department Name -->
                <div>
                    <label for="name" class="block text-sm font-medium text-gray-700">Department Name</label>
                    <div class="mt-1">
                        <input type="text" name="name" id="name" value="{{ old('name', $department->name) }}" required
                               class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm transition-colors"
                               placeholder="Enter department name">
                    </div>
                    @error('name')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Description -->
                <div>
                    <label for="description" class="block text-sm font-medium text-gray-700">Description</label>
                    <div class="mt-1">
                        <textarea name="description" id="description" rows="4"
                                  class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm transition-colors resize-none"
                                  placeholder="Describe the department's purpose and responsibilities">{{ old('description', $department->description) }}</textarea>
                    </div>
                    @error('description')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                </div>

                <!-- Department Manager -->
                <div>
                    <label for="manager_id" class="block text-sm font-medium text-gray-700">Department Manager</label>
                    <div class="mt-1">
                        <select name="manager_id" id="manager_id"
                                class="block w-full rounded-lg border-gray-300 shadow-sm focus:border-green-500 focus:ring-green-500 sm:text-sm transition-colors">
                            <option value="">Select Manager (Optional)</option>
                            @foreach($managers as $manager)
                                <option value="{{ $manager->id }}" {{ old('manager_id', $department->manager_id) == $manager->id ? 'selected' : '' }}>
                                    {{ $manager->name }} - {{ $manager->email }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @error('manager_id')
                        <p class="mt-1 text-sm text-red-600">{{ $message }}</p>
                    @enderror
                    <p class="mt-1 text-sm text-gray-500">Assign a manager to oversee this department</p>
                </div>

                <!-- Department Info -->
                <div class="border-t pt-6">
                    <h3 class="text-sm font-medium text-gray-700 mb-3">Department Information</h3>
                    <div class="grid grid-cols-2 gap-4 text-sm">
                        <div>
                            <span class="font-medium text-gray-500">Created:</span>
                            <span class="text-gray-900">{{ $department->created_at->format('M j, Y') }}</span>
                        </div>
                        <div>
                            <span class="font-medium text-gray-500">Members:</span>
                            <span class="text-gray-900">{{ $department->users->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>

            <div class="mt-8 flex items-center justify-end gap-4">
                <a href="{{ route('admin.departments.show', $department) }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                    View Details
                </a>
                <a href="{{ route('admin.departments.index') }}"
                   class="inline-flex items-center px-4 py-2 border border-gray-300 rounded-lg shadow-sm text-sm font-medium text-gray-700 bg-white hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-colors">
                    Cancel
                </a>
                <button type="submit"
                        class="inline-flex items-center gap-2 px-6 py-2 border border-transparent rounded-lg shadow-sm text-sm font-medium text-white bg-green-600 hover:bg-green-700 focus:outline-none focus:ring-2 focus:ring-offset-2 focus:ring-green-500 transition-all hover:scale-105">
                    <svg class="h-4 w-4" fill="none" viewBox="0 0 24 24" stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 13l4 4L19 7" />
                    </svg>
                    Update Department
                </button>
            </div>
        </form>
    </div>
@endsection