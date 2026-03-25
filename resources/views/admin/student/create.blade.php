@extends('layouts.app')

@section('content')
<div class="container">
    {{-- ===== Page Title ===== --}}
    <h2>Student Registration</h2>

    {{-- ===== Success Message ===== --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ===== Registration Form ===== --}}
    <form method="POST" action="{{ route('admin.student.store') }}">
        @csrf

        {{-- ===== Full Name ===== --}}
        <div class="mb-3">
            <label>Full Name</label>
            <input type="text" name="name" class="form-control" required>
            @error('name') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Email ===== --}}
        <div class="mb-3">
            <label>Email</label>
            <input type="email" name="email" class="form-control" required>
            @error('email') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Password ===== --}}
        <div class="mb-3">
            <label>Password</label>
            <input type="password" name="password" class="form-control" required>
            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Confirm Password ===== --}}
        <div class="mb-3">
            <label>Confirm Password</label>
            <input type="password" name="password_confirmation" placeholder="Confirm Password" class="form-control" required>
            @error('password') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Hidden Role Field ===== --}}
        <input type="hidden" name="role" value="student">

        {{-- ===== Program Field ===== --}}
        <div class="mb-3">
            <label>Program</label>
            <input type="text" name="program" class="form-control" required>
            @error('program') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Department Field ===== --}}
        <div class="mb-3">
            <label>Department</label>
            <input type="text" name="department" class="form-control" required>
            @error('department') <span class="text-danger">{{ $message }}</span> @enderror
        </div>

        {{-- ===== Supervisor Assignment ===== --}}
        <div class="mb-3">
            <label for="supervisor_id" class="form-label">Assign Supervisor</label>
            <select name="supervisor_id" id="supervisor_id" class="form-control" required>
                <option value="">-- Select Supervisor --</option>
                @foreach($supervisors as $supervisor)
                    <option value="{{ $supervisor->id }}">{{ $supervisor->name }}</option>
                @endforeach
            </select>
        </div>

        {{-- ===== Form Buttons ===== --}}
        <button type="submit" class="btn btn-primary">Register</button>
        <button type="reset" class="btn btn-secondary">Clear All</button>
    </form>

</div>
@endsection