@extends('layouts.app') 
@section('content')

<div class="container mt-4">
    {{-- ===== Page Title ===== --}}
    <h2 class="mb-4 text-center">Registered Students</h2>

    {{-- ===== Success Message ===== --}}
    @if(session('success'))
        <div class="alert alert-success">
            {{ session('success') }}
        </div>
    @endif

    {{-- ===== Student Table Section ===== --}}
    <div class="card shadow">
        <div class="card-body">
            <table class="table table-bordered table-hover table-striped">
                <thead class="table-dark">
                    <tr>
                        <th>#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Department</th>
                        <th>Program</th>
                        <th>Actions</th>
                    </tr>
                </thead>

                {{-- ===== Table Body ===== --}}
                <tbody>
                    @forelse($students as $key => $student)
                        <tr>
                            <td>{{ $key+1 }}</td>
                            <td>{{ $student->name }}</td>
                            <td>{{ $student->email }}</td>
                            <td>{{ $student->department }}</td>
                            <td>{{ $student->program }}</td>
                            <td>
                                {{-- Edit Button --}}
                                <a href="{{ route('admin.student.edit', $student->id) }}" class="btn btn-sm btn-primary">Edit</a>

                                {{-- Delete Button --}}
                                <form action="{{ route('admin.student.destroy', $student->id) }}" method="POST" style="display:inline-block;">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-danger"
                                            onclick="return confirm('Are you sure you want to delete this student?')">
                                        Delete
                                    </button>
                                </form>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center">No Students Found</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>

</div>

@endsection
