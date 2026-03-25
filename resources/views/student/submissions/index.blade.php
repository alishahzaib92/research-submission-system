@extends('layouts.app')

@section('content')
<div class="container">
    <!-- Page Title -->
    <h2 class="mb-4">My Submissions</h2>

    <!-- Button to create a new submission -->
    <a href="{{ route('student.submissions.create') }}" class="btn btn-primary mb-3">+ New Submission</a>

    <!-- Success Message After Actions (like create/edit/delete) -->
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    @if ($errors->any())
    <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    <!-- Submissions Table -->
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>Title</th>
                <th>Supervisor</th>
                <th>Status</th>
                <th>Comments</th>
                <th>File</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            <!-- Loop through all submissions -->
            @forelse($submission as $item)
                <tr>
                    <!-- Display submission title -->
                    <td>{{ $item->title }}</td>

                    <!-- Show supervisor name if assigned -->
                    <td>{{ $item->supervisor->name ?? 'N/A' }}</td>

                    <!-- Display current submission status -->
                    <td>{{ ucfirst($item->status) }}</td>

                    <!-- Supervisor comments section -->
                    <td>
                        @if($item->comments)
                            <span class="text-success">{{ $item->comments }}</span>
                        @else
                            <span class="text-muted">No comments yet</span>
                        @endif
                    </td>

                    <!-- Download/View submission file -->
                    <td>
                        <a href="{{ asset('storage/'.$item->file_path) }}" target="_blank">View File</a>
                    </td>

                    <!-- Actions: View, Edit, Delete -->
                    <td>
                        <a href="{{ route('student.submissions.show', $item->id) }}" class="btn btn-info btn-sm">View</a>
                        <a href="{{ route('student.submissions.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        <!-- Delete submission with confirmation -->
                        <form action="{{ route('student.submissions.destroy', $item->id) }}" method="POST" style="display:inline;">
                            @csrf 
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Are you sure?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <!-- Message when there are no submissions -->
                <tr><td colspan="6" class="text-center">No submissions found.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
