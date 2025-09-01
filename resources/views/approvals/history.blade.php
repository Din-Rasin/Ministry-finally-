<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Approval History - Ministry Workflow System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Ministry Workflow - Approval History</a>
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
            <h1>Approval History</h1>
            <a href="{{ route('approvals.index') }}" class="btn btn-primary">View Pending Approvals</a>
        </div>

        <div class="card">
            <div class="card-body">
                @if($processedApprovals->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Request ID</th>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Requester</th>
                                    <th>Department</th>
                                    <th>Your Decision</th>
                                    <th>Processed</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($processedApprovals as $approval)
                                    <tr>
                                        <td>{{ $approval->request->id }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($approval->request->type) }}</span>
                                        </td>
                                        <td>{{ $approval->request->title }}</td>
                                        <td>{{ $approval->request->user->name }}</td>
                                        <td>{{ $approval->request->workflow->department->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $approval->status === 'approved' ? 'success' : 'danger' }}">
                                                {{ ucfirst($approval->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $approval->approved_at->format('M d, Y H:i') }}</td>
                                        <td>
                                            <a href="{{ route('requests.show', $approval->request) }}" class="btn btn-sm btn-info">View Request</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-history text-muted" style="font-size: 48px;"></i>
                        <h4 class="mt-3">No Approval History</h4>
                        <p class="text-muted">You haven't processed any approvals yet.</p>
                        <a href="{{ route('approvals.index') }}" class="btn btn-primary">Check Pending Approvals</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>