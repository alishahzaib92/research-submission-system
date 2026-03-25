@extends('layouts.app')

@section('content')
<div class="container">
    {{-- ===== Page Title ===== --}}
    <h2>Edit Student</h2>

    {{-- ===== Validation Errors ===== --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul>
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- ===== Edit Student Form ===== --}}
    <form action="{{ route('admin.student.update', $student->id) }}" method="POST">
        @csrf
        @method('PUT')

        {{-- ===== Name Field ===== --}}
        <div class="form-group mb-3">
            <label>Name</label>
            <input type="text" name="name" class="form-control" value="{{ $student->name }}" required>
        </div>

        {{-- ===== Email Field ===== --}}
        <div class="form-group mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" value="{{ $student->email }}" required>
        </div>

        {{-- ===== Department Field ===== --}}
        <div class="form-group mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" value="{{ $student->department }}" required>
        </div>

        {{-- ===== Program Field ===== --}}
        <div class="form-group mb-3">
            <label>Program</label>
            <input type="text" name="program" class="form-control" value="{{ $student->program }}" required>
        </div>

        {{-- ===== Supervisor Dropdown ===== --}}
        <div class="form-group mb-3">
            <label for="supervisor_id">Supervisor</label>
            <select name="supervisor_id" id="supervisor_id" class="form-control" required>
                <option value="">-- Select Supervisor --</option>
                @foreach ($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}" 
                        {{ $student->supervisor_id == $supervisor->id ? 'selected' : '' }}>
                        {{ $supervisor->name }}
                    </option>
                @endforeach
            </select>
        </div>

        {{-- ===== Buttons ===== --}}
        <button type="submit" class="btn btn-success">Update Student</button>
        <a href="{{ route('admin.student.index') }}" class="btn btn-secondary">Back</a>
    </form>

</div>
@endsection
