@extends('layouts.app') 

@section('content')
    <div class="container">
        {{-- Page heading --}}
        <h2>My Students</h2>

        {{-- Check if supervisor has any assigned students --}}
        @if($students->count() > 0)

            {{-- Card showing all assigned students --}}
            <div class="card shadow-sm mt-3">
                {{-- Card header --}}
                <div class="card-header bg-primary text-white">
                    <h5 class="mb-0">Assigned Students from Admin</h5>
                </div>

                {{-- Card body with list of students --}}
                <div class="card-body">
                    <ul class="list-group list-group-flush">

                        {{-- Loop through each assigned student --}}
                        @foreach($students as $student)
                            <li class="list-group-item d-flex justify-content-between align-items-center">
                                <div>
                                    {{-- Student name --}}
                                    <strong>Name: {{ $student->name }}</strong><br>

                                    {{-- Student email --}}
                                    <small class="text-muted">Email: {{ $student->email }}</small><br>

                                    {{-- Student program --}}
                                    <strong>Program: {{ $student->program }}</strong><br>

                                    {{-- Student department --}}
                                    <strong>Department: {{ $student->department }}</strong>
                                </div>

                                {{-- Status badge showing student is active --}}
                                <span class="badge bg-info text-dark">Active</span>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>

        {{-- If no students are assigned --}}
        @else
            <div class="alert alert-secondary mt-3 text-center">
                No students assigned yet.
            </div>
        @endif
    </div>
@endsection
