@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Page Heading --}}
    <h2 class="mb-4">Submissions Assigned to You</h2>

    {{-- Success message after any supervisor action --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- If there are no assigned submissions --}}
    @if($submissions->isEmpty())
        <div class="alert alert-info">No submissions assigned yet.</div>
    @else
        {{-- Table showing assigned submissions list --}}
        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Title</th>
                    <th>Student</th>
                    <th>Submitted At</th>
                    <th>Status</th>
                    <th>File</th>
                    <th>Action</th>
                </tr>
            </thead>
            <tbody>
            {{-- Loop through each assigned submission --}}
            @foreach($submissions as $s)
                <tr>
                    {{-- Submission title --}}
                    <td>{{ $s->title }}</td>

                    {{-- Student name or N/A if missing --}}
                    <td>{{ $s->student->name ?? 'N/A' }}</td>

                    {{-- Submission date/time formatted --}}
                    <td>{{ $s->created_at->format('Y-m-d H:i') }}</td>

                    {{-- Dynamic status badge based on submission status --}}
                    <td>
                        @if($s->status == 'approved')
                            <span class="badge bg-success">Approved</span>
                        @elseif($s->status == 'rejected')
                            <span class="badge bg-danger">Rejected</span>
                        @elseif($s->status == 'needs_revision')
                            <span class="badge bg-warning">Needs Revision</span>
                        @else
                            <span class="badge bg-secondary">Pending</span>
                        @endif
                    </td>

                    {{-- File download/view link if file exists --}}
                    <td>
                        @if($s->file_path)
                            <a href="{{ asset('storage/' . $s->file_path) }}" target="_blank">View</a>
                        @else
                            N/A
                        @endif
                    </td>

                    {{-- Button to open review page for this submission --}}
                    <td>
                        <a href="{{ route('supervisor.submissions.review', $s->id) }}" class="btn btn-sm btn-primary">Review</a>
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    @endif
</div>
@endsection
