@extends('layouts.app')

@section('content')
<div class="container">
    {{-- Page Heading --}}
    <h2 class="mb-4">New Submission</h2>

    @if ($errors->any())
    <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif


    {{-- Form to create a new research submission --}}
    <form action="{{ route('student.submissions.store') }}" method="POST" enctype="multipart/form-data">
        @csrf {{-- Laravel CSRF protection token --}}

        {{-- Title Field --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" class="form-control" placeholder="Enter your research title" required>
        </div>

        {{-- Abstract Field --}}
        <div class="mb-3">
            <label class="form-label">Abstract</label>
            <textarea name="abstract" class="form-control" rows="4" placeholder="Write a short summary..." required></textarea>
        </div>

        {{-- Keywords Field --}}
        <div class="mb-3">
            <label class="form-label">Keywords</label>
            <input type="text" name="keywords" class="form-control" placeholder="e.g., AI, Machine Learning, Data Science">
        </div>


        {{-- Supervisor Dropdown --}}
        <div class="mb-3">
            <label class="form-label">Supervisor</label>
            <select name="supervisor_id" class="form-control" required>
                <option value="">Select Supervisor</option>
                {{-- Loop through all supervisors fetched from controller --}}
                @foreach($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- File Upload Field --}}
        <div class="mb-3">
            <label class="form-label">Upload File (PDF or DOC)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx" required>
        </div>

        {{-- Form Action Buttons --}}
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">Submit</button> {{-- Submit new research --}}
            <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary">Cancel</a> {{-- Go back to submissions list --}}
        </div>
    </form>
</div>
@endsection
