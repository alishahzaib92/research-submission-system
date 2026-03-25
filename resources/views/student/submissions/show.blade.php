@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Page Heading --}}
    <h2 class="mb-4">Submission Details</h2>

    {{-- Card showing submission details --}}
    <div class="card shadow-sm">
        <div class="card-body">

            {{-- Submission title --}}
            <h4 class="fw-bold">{{ $submission->title }}</h4>

            {{-- Supervisor name or N/A if not assigned --}}
            <p><strong>Supervisor:</strong> {{ $submission->supervisor->name ?? 'N/A' }}</p>

            {{-- Submission status with colored badge --}}
            <p><strong>Status:</strong> 
                <span class="badge bg-{{ $submission->status == 'approved' ? 'success' : ($submission->status == 'rejected' ? 'danger' : 'warning') }}">
                    {{ ucfirst($submission->status) }}
                </span>
            </p>

            {{-- Abstract text --}}
            <p><strong>Abstract:</strong> {{ $submission->abstract }}</p>

            {{-- Keywords field --}}
            <p><strong>Keywords:</strong> {{ $submission->keywords }}</p>

            {{-- File download/view link --}}
            <p><strong>File:</strong> 
                <a href="{{ asset('storage/'.$submission->file_path) }}" target="_blank" class="text-decoration-none">
                    📄 Download/View
                </a>
            </p>

            {{-- Supervisor Comments Section --}}
            <div class="card mt-3 border-0 shadow-sm">
                {{-- Section header --}}
                <div class="card-header bg-light fw-bold">
                    Supervisor Comments
                </div>

                {{-- Show comments if exist, otherwise show placeholder --}}
                <div class="card-body">
                    @if($submission->comments)
                        <p class="text-success mb-0">{{ $submission->comments }}</p>
                    @else
                        <p class="text-muted mb-0">No comments available yet.</p>
                    @endif
                </div>
            </div>
        </div>
    </div>

    {{-- Back button to return to submissions list --}}
    <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary mt-3">
        ← Back to Submissions
    </a>
</div>
@endsection
