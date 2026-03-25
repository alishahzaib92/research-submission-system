@extends('layouts.app')

@section('content')

    <div class="container"> 
        <h2 style="color: white;">Admin Dashboard</h2>
        {{-- ✅ Summary Cards --}}
        <div class="row my-4">
            {{-- 🔹 Total Supervisors --}}
            <div class="col-md-4">
                <div class="card text-white bg-primary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Supervisors</h5>
                        <p class="card-text">{{ $supervisors }}</p>
                    </div>
                </div>
            </div>

            {{-- 🔹 Total Students --}}
            <div class="col-md-4">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Students</h5>
                        <p class="card-text">{{ $students }}</p>
                    </div>
                </div>
            </div>

            {{-- 🔹 Total Submissions --}}
            <div class="col-md-4">
                <div class="card text-white bg-info mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Total Research Submissions</h5>
                        <p class="card-text">{{ $submissions }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- 📊 Submission Status Summary --}}
        <div class="row">
            {{-- ✅ Approved --}}
            <div class="col-md-3">
                <div class="card text-white bg-success mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Approved</h5>
                        <p class="card-text">{{ $approvedSubmissions }}</p>
                    </div>
                </div>
            </div>

            {{-- ❌ Rejected --}}
            <div class="col-md-3">
                <div class="card text-white bg-danger mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Rejected</h5>
                        <p class="card-text">{{ $rejectedSubmissions }}</p>
                    </div>
                </div>
            </div>

            {{-- ⏳ Pending --}}
            <div class="col-md-3">
                <div class="card text-white bg-warning mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Pending</h5>
                        <p class="card-text">{{ $pendingSubmissions }}</p>
                    </div>
                </div>
            </div>

            {{-- 📝 Need Revision --}}
            <div class="col-md-3">
                <div class="card text-white bg-secondary mb-3">
                    <div class="card-body">
                        <h5 class="card-title">Need Revision</h5>
                        <p class="card-text">{{ $revisionSubmissions }}</p>
                    </div>
                </div>
            </div>
        </div>

        {{-- ⚡ Quick Action Buttons --}}
        <h4 style="color: white;">Quick Actions</h4>
        <a href="{{ route('admin.supervisors.create') }}" class="btn btn-primary">Register Supervisor</a>
        <a href="{{ url('/admin/supervisors') }}" class="btn btn-success">View Supervisors</a>
        <a href="{{ route('admin.student.index') }}" class="btn btn-info">View All Students</a>
        <a href="{{ route('admin.student.create') }}" class="btn btn-secondary">➕ Register New Student</a>

    </div>
 @endsection