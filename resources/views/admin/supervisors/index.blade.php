@extends('layouts.app')

@section('content')
<div class="container">
    <h2 class="mb-4">Supervisors List</h2>

    {{-- ✅ Success message --}}
    @if(session('success'))
        <div class="alert alert-success">{{ session('success') }}</div>
    @endif

    {{-- ❌ Error message --}}
    @if (session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    {{-- ➕ Button to add new supervisor --}}
    <a href="{{ route('admin.supervisors.create') }}" class="btn btn-primary mb-3">Add Supervisor</a>

    {{-- 📋 Supervisors table --}}
    <table class="table table-bordered">
        <thead>
            <tr>
                <th>ID</th>
                <th>Full Name</th>
                <th>Email</th>
                <th>Affiliation</th>
                <th>Expertise</th>
                <th>Publications</th>
                <th>Actions</th>
            </tr>
        </thead>
        <tbody>
            @forelse($supervisors as $supervisor)
                <tr>
                    <td>{{ $supervisor->id }}</td>
                    <td>{{ $supervisor->name }}</td>
                    <td>{{ $supervisor->email }}</td>
                    <td>{{ $supervisor->affiliation ?? '-' }}</td>
                    <td>{{ $supervisor->expertise ?? '-' }}</td>
                    <td>{{ $supervisor->publications ?? 0 }}</td>
                    <td>
                        {{-- ✏️ Edit --}}
                        <a href="{{ route('admin.supervisors.edit', $supervisor->id) }}" class="btn btn-warning btn-sm">Edit</a>

                        {{-- 🗑️ Delete --}}
                        <form action="{{ route('admin.supervisors.destroy', $supervisor->id) }}" method="POST" style="display:inline;">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure to delete this supervisor?')">Delete</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" class="text-center">No supervisors found.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
