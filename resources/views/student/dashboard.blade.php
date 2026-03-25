<!-- File: resources/views/student/dashboard.blade.php -->

@extends('layouts.app')

@section('content')

<div class="container">

```
{{-- ===== Header / Welcome ===== --}}
<div class="d-flex justify-content-between align-items-center mb-4 text-white">
    <h3 class="mb-0">Student Dashboard</h3>
    <div class="text-end">
        <small class="d-block">Welcome, <strong>{{ auth()->user()->name }}</strong></small>
        <h6 class="mb-0">
            Supervisor:
            <span class="fw-semibold">
                {{ $student->supervisor ? $student->supervisor->name : 'Not Assigned' }}
            </span>
        </h6>
    </div>
</div>

{{-- ===== Search Form ===== --}}
<form action="{{ route('student.dashboard') }}" method="GET" class="mb-3">
    <div class="input-group">
        <input type="text" name="search" class="form-control"
            placeholder="Search submissions..."
            value="{{ $search ?? '' }}">
        <button class="btn btn-primary">Search</button>
    </div>
</form>

{{-- ===== Top Submissions Table (Search Results) ===== --}}
@if($submissions->count() > 0)
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Status</th>
                <th>Date</th>
                <th>Action</th>
            </tr>
        </thead>
        <tbody>
        @foreach($submissions as $submission)
            <tr>
                <td>{{ $submission->title }}</td>
                <td>{{ $submission->status }}</td>
                <td>{{ $submission->created_at->format('d-m-Y') }}</td>
                <td class="text-end">
                    <a href="{{ route('student.submissions.show', $submission->id) }}" class="btn btn-sm btn-outline-primary">
                        View
                    </a>
                </td>

            </tr>
        @endforeach
        </tbody>
    </table>
@else
    <p>No submissions found.</p>
@endif

{{-- ===== Stat Cards ===== --}}
<div class="row g-3 mb-4">
    {{-- Total Submissions --}}
    <div class="col-sm-6 col-md-3">
        <div class="card shadow-sm text-center border-0">
            <div class="card-body">
                <div class="mb-2"><i class="fas fa-file-alt fa-2x text-primary"></i></div>
                <h6 class="text-muted mb-1">Total Submissions</h6>
                <h3 class="fw-bold mb-0">{{ $totalSubmissions }}</h3>
            </div>
        </div>
    </div>

    {{-- Pending Submissions --}}
    <div class="col-sm-6 col-md-3">
        <div class="card shadow-sm text-center border-0">
            <div class="card-body">
                <div class="mb-2"><i class="fas fa-hourglass-half fa-2x text-warning"></i></div>
                <h6 class="text-muted mb-1">Pending</h6>
                <h3 class="fw-bold mb-0">{{ $pendingSubmissions }}</h3>
            </div>
        </div>
    </div>

    {{-- Approved Submissions --}}
    <div class="col-sm-6 col-md-3">
        <div class="card shadow-sm text-center border-0">
            <div class="card-body">
                <div class="mb-2"><i class="fas fa-check-circle fa-2x text-success"></i></div>
                <h6 class="text-muted mb-1">Approved</h6>
                <h3 class="fw-bold mb-0">{{ $approvedSubmissions }}</h3>
            </div>
        </div>
    </div>

    {{-- Rejected Submissions --}}
    <div class="col-sm-6 col-md-3">
        <div class="card shadow-sm text-center border-0">
            <div class="card-body">
                <div class="mb-2"><i class="fas fa-times-circle fa-2x text-danger"></i></div>
                <h6 class="text-muted mb-1">Rejected</h6>
                <h3 class="fw-bold mb-0">{{ $rejectedSubmissions }}</h3>
            </div>
        </div>
    </div>
</div>

{{-- ===== Quick Actions ===== --}}
<div class="card shadow-sm mb-4 border-0">
    <div class="card-body d-flex justify-content-between align-items-center">
        <div>
            <h6 class="text-muted mb-1">Quick Actions</h6>
            <p class="small mb-0">You can submit new research or review your previous submissions.</p>
        </div>
        <div>
            <a href="{{ route('student.submissions.create') }}" class="btn btn-sm btn-primary me-2">
                <i class="fas fa-plus"></i> New Submission
            </a>
            <a href="{{ route('student.submissions.index') }}" class="btn btn-sm btn-outline-secondary">
                View All
            </a>
        </div>
    </div>
</div>

{{-- ===== Recent Submissions (Latest 5) ===== --}}
<div class="card shadow-sm border-0">
    <div class="card-header bg-light fw-semibold">
        Recent Submissions
        <small class="text-muted ms-2">(Latest 5)</small>
    </div>
    <div class="card-body p-0">
        @if($recentSubmissions->count())
            <div class="table-responsive">
                <table class="table table-sm mb-0 align-middle">
                    <thead class="table-light">
                        <tr>
                            <th>Title</th>
                            <th>Supervisor</th>
                            <th>Submitted</th>
                            <th>Status</th>
                            <th class="text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSubmissions as $s)
                            <tr>
                                <td>{{ \Illuminate\Support\Str::limit($s->title, 60) }}</td>
                                <td>{{ $s->supervisor->name ?? 'N/A' }}</td>
                                <td>{{ $s->created_at->diffForHumans() }}</td>
                                <td>
                                    @if($s->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($s->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @elseif($s->status === 'needs_revision')
                                        <span class="badge bg-warning text-dark">Needs Revision</span>
                                    @else
                                        <span class="badge bg-secondary">Pending</span>
                                    @endif
                                </td>
                                <td class="text-end">
                                    <a href="{{ route('student.submissions.show', $s->id) }}" class="btn btn-sm btn-outline-primary">
                                        View
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="p-4 text-center text-muted">No submissions yet.</div>
        @endif
    </div>
</div>
```

</div>
@endsection
