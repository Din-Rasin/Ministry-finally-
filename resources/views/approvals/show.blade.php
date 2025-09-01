<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Review Request - Ministry Workflow System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Ministry Workflow - Review Request</a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('approvals.index') }}" class="nav-link">Pending Approvals</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Review Request #{{ $approval->request->id }}</h1>
            <div>
                <span class="badge bg-warning">Step {{ $approval->step_number }} of {{ $approval->request->approvals->count() }}</span>
                <a href="{{ route('approvals.index') }}" class="btn btn-secondary ms-2">Back to Approvals</a>
            </div>
        </div>

        <div class="row">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header">
                        <h5>Request Details</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-6">
                                <p><strong>Title:</strong> {{ $approval->request->title }}</p>
                                <p><strong>Type:</strong>
                                    <span class="badge bg-info">{{ ucfirst($approval->request->type) }}</span>
                                </p>
                                <p><strong>Requester:</strong> {{ $approval->request->user->name }}</p>
                                <p><strong>Department:</strong> {{ $approval->request->workflow->department->name }}</p>
                            </div>
                            <div class="col-md-6">
                                <p><strong>Start Date:</strong> {{ $approval->request->start_date->format('M d, Y') }}</p>
                                <p><strong>End Date:</strong> {{ $approval->request->end_date ? $approval->request->end_date->format('M d, Y') : 'N/A' }}</p>
                                <p><strong>Submitted:</strong> {{ $approval->request->created_at->format('M d, Y H:i') }}</p>
                            </div>
                        </div>
                        <div class="mt-3">
                            <strong>Description:</strong>
                            <p class="mt-2">{{ $approval->request->description }}</p>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Approval Progress</h5>
                    </div>
                    <div class="card-body">
                        <div class="approval-timeline">
                            @foreach($approval->request->approvals->sortBy('step_number') as $step)
                                <div class="timeline-item mb-3">
                                    <div class="d-flex align-items-center">
                                        <div class="step-indicator me-3">
                                            @if($step->status === 'approved')
                                                <i class="fas fa-check-circle text-success" style="font-size: 24px;"></i>
                                            @elseif($step->status === 'rejected')
                                                <i class="fas fa-times-circle text-danger" style="font-size: 24px;"></i>
                                            @elseif($step->id === $approval->id)
                                                <div class="bg-warning text-white rounded-circle d-flex align-items-center justify-content-center"
                                                     style="width: 24px; height: 24px; font-weight: bold;">
                                                    {{ $step->step_number }}
                                                </div>
                                            @else
                                                <div class="bg-secondary text-white rounded-circle d-flex align-items-center justify-content-center"
                                                     style="width: 24px; height: 24px; font-weight: bold;">
                                                    {{ $step->step_number }}
                                                </div>
                                            @endif
                                        </div>
                                        <div class="flex-grow-1">
                                            <div class="d-flex justify-content-between align-items-center">
                                                <div>
                                                    <strong>{{ $step->approver->name }}</strong><br>
                                                    <small class="text-muted">{{ $step->approver->email }}</small>
                                                    @if($step->id === $approval->id)
                                                        <br><small class="text-warning"><strong>Your Review</strong></small>
                                                    @endif
                                                </div>
                                                <div class="text-end">
                                                    <span class="badge bg-{{ $step->status === 'approved' ? 'success' : ($step->status === 'rejected' ? 'danger' : 'secondary') }}">
                                                        {{ ucfirst($step->status) }}
                                                    </span>
                                                    @if($step->approved_at)
                                                        <br><small class="text-muted">{{ $step->approved_at->format('M d, Y H:i') }}</small>
                                                    @endif
                                                </div>
                                            </div>
                                            @if($step->comments)
                                                <div class="mt-2">
                                                    <strong>Comments:</strong>
                                                    <p class="mb-0">{{ $step->comments }}</p>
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
                        <h5>Your Decision</h5>
                    </div>
                    <div class="card-body">
                        <div class="d-grid gap-2">
                            <button type="button" class="btn btn-success" data-bs-toggle="modal" data-bs-target="#approveModal">
                                <i class="fas fa-check"></i> Approve Request
                            </button>
                            <button type="button" class="btn btn-danger" data-bs-toggle="modal" data-bs-target="#rejectModal">
                                <i class="fas fa-times"></i> Reject Request
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card mt-4">
                    <div class="card-header">
                        <h5>Workflow Information</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Workflow:</strong> {{ ucfirst($approval->request->workflow->type) }} Approval</p>
                        <p><strong>Total Steps:</strong> {{ $approval->request->approvals->count() }}</p>
                        <p><strong>Current Step:</strong> {{ $approval->step_number }}</p>
                        <p><strong>Approved Steps:</strong>
                            {{ $approval->request->approvals->where('status', 'approved')->count() }}
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Approve Modal -->
    <div class="modal fade" id="approveModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Approve Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('approvals.approve', $approval) }}">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to approve this request?</p>
                        <div class="mb-3">
                            <label for="approve-comments" class="form-label">Comments (Optional)</label>
                            <textarea class="form-control" id="approve-comments" name="comments" rows="3" placeholder="Add any comments..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-success">Approve Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Reject Modal -->
    <div class="modal fade" id="rejectModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Reject Request</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                </div>
                <form method="POST" action="{{ route('approvals.reject', $approval) }}">
                    @csrf
                    <div class="modal-body">
                        <p>Are you sure you want to reject this request? This action cannot be undone.</p>
                        <div class="mb-3">
                            <label for="reject-comments" class="form-label">Comments (Required)</label>
                            <textarea class="form-control" id="reject-comments" name="comments" rows="3" required placeholder="Please provide a reason for rejection..."></textarea>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-danger">Reject Request</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>