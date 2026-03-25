@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Edit Submission</h2>


@if ($errors->any())
    <div class="alert alert-danger">
        <ul class="mb-0">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
@endif


    <form action="{{ route('student.submissions.update', $submission->id) }}" method="POST" enctype="multipart/form-data">
        @csrf 
        @method('PUT')

        {{-- Title --}}
        <div class="mb-3">
            <label class="form-label">Title</label>
            <input type="text" name="title" value="{{ $submission->title }}" class="form-control" required>
        </div>

        {{-- Abstract --}}
        <div class="mb-3">
            <label class="form-label">Abstract</label>
            <textarea name="abstract" class="form-control" rows="4" required>{{ $submission->abstract }}</textarea>
        </div>

        {{-- Keywords --}}
        <div class="mb-3">
            <label class="form-label">Keywords</label>
            <input type="text" name="keywords" value="{{ $submission->keywords }}" class="form-control">
        </div>

        {{-- Supervisor --}}
        <div class="mb-3">
            <label class="form-label">Supervisor</label>
            <select name="supervisor_id" class="form-control" required>
                @foreach($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}" 
                        {{ $supervisor->id == $submission->supervisor_id ? 'selected' : '' }}>
                        {{ $supervisor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- Current File --}}
        <div class="mb-3">
            <label class="form-label">Current File</label><br>
            <a href="{{ asset('storage/'.$submission->file_path) }}" target="_blank">View File</a>
        </div>

        {{-- Replace File --}}
        <div class="mb-3">
            <label class="form-label">Replace File (Optional)</label>
            <input type="file" name="file" class="form-control" accept=".pdf,.doc,.docx">
        </div>

        {{-- Buttons --}}
        <div class="d-flex justify-content-between">
            <button type="submit" class="btn btn-success">Update</button>
            <a href="{{ route('student.submissions.index') }}" class="btn btn-secondary">Cancel</a>
        </div>
    </form>
</div>
@endsection
