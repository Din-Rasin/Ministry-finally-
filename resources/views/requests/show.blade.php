<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Request Details - Ministry Workflow System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Ministry Workflow - Request Details</a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('requests.index') }}" class="nav-link">My Requests</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Request Details</h1>
            <div>
                @if($request->status === 'pending')
                    <a href="{{ route('requests.edit', $request) }}" class="btn btn-warning">Edit Request</a>
                @endif
                <a href="{{ route('requests.index') }}" class="btn btn-secondary">Back to Requests</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Request Information</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Title:</strong> {{ $request->title }}</p>
                                <p><strong>Type:</strong>
                                    <span class="badge bg-info">{{ ucfirst($request->type) }}</span>
                                </p>
                                <p><strong>Status:</strong>
                                    @php
                                        $statusClass = match($request->status) {
                                            'approved' => 'success',
                                            'rejected' => 'danger',
                                            'in_progress' => 'warning',
                                            default => 'secondary'
                                        };
                                    @endphp
                                    <span class="badge bg-{{ $statusClass }}">{{ ucfirst($request->status) }}</span>
                                </p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Start Date:</strong> {{ $request->start_date->format('M d, Y') }}</p>
                                <p><strong>End Date:</strong> {{ $request->end_date ? $request->end_date->format('M d, Y') : 'N/A' }}</p>
                                <p><strong>Submitted:</strong> {{ $request->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $request->description }}</p>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Approval Progress</h5>
                    </div>
                    <div class="card-body">
                        <div class="approval-timeline">
                            @foreach($request->approvals->sortBy('step_number') as $approval)
                                <div class="timeline-item mb-4">
                                    <div class="d-flex align-items-center">
                                        <div class="step-indicator me-3">
                                            @if($approval->status === 'approved')
                                                <i class="fas fa-check-circle text-success" style="font-size: 24px;"></i>
                                            @elseif($approval->status === 'rejected')
                                                <i class="fas fa-times-circle text-danger" style="font-size: 24px;"></i>
                                            @else
                                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                     style="width: 24px; height: 24px; font-weight: bold;">
                                                    {{ $approval->step_number }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $approval->approver->name }}</strong><br>
                                                    <small class="text-muted">{{ $approval->approver->email }}</small>
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge bg-{{ $approval->status === 'approved' ? 'success' : ($approval->status === 'rejected' ? 'danger' : 'secondary') }}">
                                                        {{ ucfirst($approval->status) }}
                                                    </span>
                                                    @if($approval->approved_at)
                                                        <br><small class="text-muted">{{ $approval->approved_at->format('M d, Y H:i') }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($approval->comments)
                                                <div class="mt-2">
                                                    <strong>Comments:</strong>
                                                    <p class="mb-0">{{ $approval->comments }}</p>
                                                </div>
                                            @endif
                                        </div>
                                    </div>
                                    @if(!$loop->last)
                                        <hr class="my-3">
                                    @endif
                                </div>
                            @endforeach
                        </div>
                    </div>
                </div>
            </div>

            <div class="col-md-4">
                <div class="card">
                    <div class="card-header">
                        <h5>Workflow Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Department:</strong> {{ $request->workflow->department->name }}</p>
                        <p><strong>Workflow:</strong> {{ ucfirst($request->workflow->type) }} Approval</p>
                        <p><strong>Total Steps:</strong> {{ $request->approvals->count() }}</p>
                        <p><strong>Approved Steps:</strong> {{ $request->approvals->where('status', 'approved')->count() }}</p>
                    </div>
                </div>

                @if($request->status === 'pending')
                    <div class="card mt-4">
                        <div class="card-header">
                            <h5>Actions</h5>
                        </div>
                        <div class="card-body">
                            <a href="{{ route('requests.edit', $request) }}" class="btn btn-warning w-100 mb-2">Edit Request</a>
                            <form method="POST" action="{{ route('requests.destroy', $request) }}"
                                  onsubmit="return confirm('Are you sure you want to delete this request?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger w-100">Delete Request</button>
                            </form>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>