@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Page Heading --}}
    <h2 class="mb-3">Review Submission</h2>

    {{-- Card showing submission details --}}
    <div class="card mb-3">
        <div class="card-body">
            {{-- Submission title --}}
            <h5>{{ $submission->title }}</h5>

            {{-- Student name --}}
            <p><strong>Student:</strong> {{ $submission->student->name ?? 'N/A' }}</p>

            {{-- Submission date/time --}}
            <p><strong>Submitted:</strong> {{ $submission->created_at->format('Y-m-d H:i') }}</p>

            {{-- Abstract section --}}
            <p><strong>Abstract:</strong></p>
            <p>{{ $submission->abstract }}</p>

            {{-- Keywords --}}
            <p><strong>Keywords:</strong> {{ $submission->keywords }}</p>

            {{-- File download/view link --}}
            <p><strong>File:</strong>
                @if($submission->file_path)
                    <a href="{{ asset('storage/' . $submission->file_path) }}" target="_blank">Download/View</a>
                @else
                    N/A
                @endif
            </p>
        </div>
    </div>

    {{-- Review form for supervisor decision --}}
    <form action="{{ route('supervisor.submissions.update', $submission->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- Dropdown for selecting review decision --}}
        <div class="mb-3">
            <label class="form-label">Decision</label>
            <select name="status" class="form-select" required>
                <option value="approved" {{ $submission->status == 'approved' ? 'selected' : '' }}>Approve</option>
                <option value="rejected" {{ $submission->status == 'rejected' ? 'selected' : '' }}>Reject</option>
                <option value="needs_revision" {{ $submission->status == 'needs_revision' ? 'selected' : '' }}>Needs Revision</option>
            </select>
        </div>

        {{-- Optional comments for supervisor feedback --}}
        <div class="mb-3">
            <label class="form-label">Comments (optional)</label>
            <textarea name="comments" class="form-control" rows="5">{{ old('comments', $submission->comments) }}</textarea>
        </div>

        {{-- Submit and Back buttons --}}
        <button type="submit" class="btn btn-success">Submit Review</button>
        <a href="{{ route('supervisor.submissions.index') }}" class="btn btn-secondary">Back</a>
    </form>
</div>
@endsection
