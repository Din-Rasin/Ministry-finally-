<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pending Approvals - Ministry Workflow System</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-primary">
        <div class="container">
            <a class="navbar-brand" href="#">Ministry Workflow - Pending Approvals</a>
            <div class="navbar-nav ms-auto">
                <a href="{{ route('dashboard') }}" class="nav-link">Dashboard</a>
                <a href="{{ route('approvals.history') }}" class="nav-link">Approval History</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-light btn-sm ms-2">Logout</button>
                </form>
            </div>
        </div>
    </nav>

    <div class="container mt-4">
        <div class="d-flex justify-content-between align-items-center mb-4">
            <h1>Pending Approvals</h1>
            <a href="{{ route('approvals.history') }}" class="btn btn-outline-primary">View History</a>
        </div>

        @if(session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        @if(session('error'))
            <div class="alert alert-danger">{{ session('error') }}</div>
        @endif

        <div class="card">
            <div class="card-body">
                @if($pendingApprovals->count() > 0)
                    <div class="table-responsive">
                        <table class="table table-striped">
                            <thead>
                                <tr>
                                    <th>Request ID</th>
                                    <th>Type</th>
                                    <th>Title</th>
                                    <th>Requester</th>
                                    <th>Department</th>
                                    <th>Submitted</th>
                                    <th>Step</th>
                                    <th>Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($pendingApprovals as $approval)
                                    <tr>
                                        <td>{{ $approval->request->id }}</td>
                                        <td>
                                            <span class="badge bg-info">{{ ucfirst($approval->request->type) }}</span>
                                        </td>
                                        <td>{{ $approval->request->title }}</td>
                                        <td>{{ $approval->request->user->name }}</td>
                                        <td>{{ $approval->request->workflow->department->name }}</td>
                                        <td>{{ $approval->request->created_at->format('M d, Y') }}</td>
                                        <td>{{ $approval->step_number }}</td>
                                        <td>
                                            <a href="{{ route('approvals.show', $approval) }}" class="btn btn-sm btn-primary">Review</a>
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @else
                    <div class="text-center py-5">
                        <i class="fas fa-check-circle text-success" style="font-size: 48px;"></i>
                        <h4 class="mt-3">No Pending Approvals</h4>
                        <p class="text-muted">You have no requests waiting for your approval at this time.</p>
                        <a href="{{ route('dashboard') }}" class="btn btn-primary">Return to Dashboard</a>
                    </div>
                @endif
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>