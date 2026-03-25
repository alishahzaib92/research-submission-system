@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Submission Reports</h2>

    {{-- Table displaying all research submissions --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Student</th>
                <th>Supervisor</th>
                <th>Title</th>
                <th>Status</th>
                <th>Submitted At</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            {{-- Loop through all submissions --}}
            @foreach($submissions as $submission)
                <tr>
                    {{-- Submission ID --}}
                    <td>{{ $submission->id }}</td>

                    {{-- Student name (fallback N/A if missing) --}}
                    <td>{{ $submission->student->name ?? 'N/A' }}</td>

                    {{-- Supervisor name (fallback N/A if missing) --}}
                    <td>{{ $submission->supervisor->name ?? 'N/A' }}</td>

                    {{-- Research title --}}
                    <td>{{ $submission->title }}</td>

                    {{-- Submission status with colored badge --}}
                    <td>
                        <span class="badge bg-{{ $submission->status == 'approved' ? 'success' : ($submission->status == 'rejected' ? 'danger' : 'warning') }}">
                            {{ ucfirst($submission->status) }}
                        </span>
                    </td>

                    {{-- Submission date --}}
                    <td>{{ $submission->created_at->format('d M Y') }}</td>

                    {{-- Download action --}}
                    <td>
                        <a href="{{ route('admin.reports.download', $submission->id) }}" class="btn btn-sm btn-primary">
                            Download PDF
                        </a>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
@endsection