@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Header with dashboard title and welcome message --}}
    <div class="d-flex justify-content-between align-items-center mb-4 text-white">
        <h3 class="mb-0">Supervisor Dashboard</h3>
        <small>Welcome, {{ auth()->user()->name }}</small>
    </div>


    {{-- Statistic cards showing overall submission summary --}}
    <div class="row g-3 mb-4">
        {{-- Total assigned students --}}
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-2"><i class="fas fa-user-graduate fa-2x text-primary"></i></div>
                    <h6 class="mb-1 text-muted">Assigned Students</h6>
                    <h3 class="mb-0">{{ $totalStudents }}</h3>
                </div>
            </div>
        </div>

        {{-- Total submissions count --}}
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-2"><i class="fas fa-file-alt fa-2x text-info"></i></div>
                    <h6 class="mb-1 text-muted">Total Submissions</h6>
                    <h3 class="mb-0">{{ $totalSubmissions }}</h3>
                </div>
            </div>
        </div>

        {{-- Pending submissions for review --}}
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-2"><i class="fas fa-hourglass-half fa-2x text-warning"></i></div>
                    <h6 class="mb-1 text-muted">Pending Reviews</h6>
                    <h3 class="mb-0">{{ $pendingSubmissions }}</h3>
                </div>
            </div>
        </div>

        {{-- Approved submissions count --}}
        <div class="col-sm-6 col-md-3">
            <div class="card shadow-sm">
                <div class="card-body text-center">
                    <div class="mb-2"><i class="fas fa-check-circle fa-2x text-success"></i></div>
                    <h6 class="mb-1 text-muted">Approved</h6>
                    <h3 class="mb-0">{{ $approvedSubmissions }}</h3>
                </div>
            </div>
        </div>
    </div>

    {{-- Rejected count and quick action links --}}
    <div class="row g-3 mb-4">
        {{-- Rejected submissions info --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body d-flex align-items-center justify-content-between">
                    <div>
                        <h6 class="text-muted mb-1">Rejected Submissions</h6>
                        <h3 class="mb-0">{{ $rejectedSubmissions }}</h3>
                    </div>
                    <div>
                        <a href="{{ route('supervisor.submissions.index') }}" class="btn btn-outline-primary">View Submissions</a>
                    </div>
                </div>
            </div>
        </div>

        {{-- Quick navigation buttons for supervisor --}}
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-body">
                    <h6 class="text-muted">Quick Actions</h6>
                    <div class="mt-2">
                        <a href="{{ route('supervisor.submissions.index') }}" class="btn btn-sm btn-primary me-2">Manage Submissions</a>
                        <a href="{{ route('supervisor.students') }}" class="btn btn-sm btn-outline-secondary">My Students</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Recent submissions table (latest 5) --}}
    <div class="card shadow-sm">
        <div class="card-header">
            <strong>Recent Submissions</strong>
            <small class="text-muted ms-2">latest 5</small>
        </div>

        <div class="card-body p-0">
            @if($recentSubmissions->count())
                {{-- Display recent submissions list --}}
                <div class="table-responsive">
                    <table class="table table-sm mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Title</th>
                                <th>Student</th>
                                <th>Submitted</th>
                                <th>Status</th>
                                <th></th>
                            </tr>
                        </thead>
                        <tbody>
                        @foreach($recentSubmissions as $s)
                            <tr>
                                {{-- Limited title text --}}
                                <td>{{ \Illuminate\Support\Str::limit($s->title, 60) }}</td>

                                {{-- Student name --}}
                                <td>{{ $s->student->name ?? 'N/A' }}</td>

                                {{-- Human-readable submission time --}}
                                <td>{{ $s->created_at->diffForHumans() }}</td>

                                {{-- Status badge --}}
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

                                {{-- Review button --}}
                                <td class="text-end">
                                    <a href="{{ route('supervisor.submissions.review', $s->id) }}" class="btn btn-sm btn-outline-primary">Review</a>
                                </td>
                            </tr>
                        @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                {{-- No data message --}}
                <div class="p-4 text-center text-muted">No submissions assigned yet.</div>
            @endif
        </div>
    </div>
</div>
@endsection
