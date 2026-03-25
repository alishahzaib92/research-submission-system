@extends('layouts.app')

@section('content')
<div class="container">
    <div class="form-card shadow p-4 bg-white rounded-lg max-w-xl mx-auto">
            {{-- ===== Page Title ===== --}}
        <h2 class="text-center mb-4">Register New Supervisor</h2>

        {{-- ===== Validation Errors ===== --}}
        @if($errors->any())
            <div class="alert alert-danger mb-3">
                <ul class="mb-0">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- ===== Success Message ===== --}}
        @if(session('success'))
            <div class="alert alert-success mb-3">
                {{ session('success') }}
            </div>
        @endif

        {{-- ===== Supervisor Registration Form ===== --}}
        <form method="POST" action="{{ route('admin.supervisors.store') }}">
            @csrf

            {{-- Full Name Field --}}
            <div class="mb-3">
                <label class="form-label">Full Name</label>
                <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
            </div>

            {{-- Affiliation Field --}}
            <div class="mb-3">
                <label class="form-label">Current Affiliation</label>
                <input type="text" name="affiliation" value="{{ old('affiliation') }}" class="form-control" required>
            </div>

            {{-- Email Field --}}
            <div class="mb-3">
                <label class="form-label">Email</label>
                <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
            </div>

            {{-- Expertise Checkboxes --}}
            <div class="mb-3">
                <label class="form-label">Area of Expertise / Interest</label><br>
                @php
                    $expertiseOptions = ['AI','Data Science','Cybersecurity','IoT','Software Engineering'];
                @endphp
                @foreach($expertiseOptions as $option)
                    <label class="me-3">
                        <input type="checkbox" name="expertise[]" value="{{ $option }}"
                            {{ (is_array(old('expertise')) && in_array($option, old('expertise'))) ? 'checked' : '' }}>
                        {{ $option }}
                    </label>
                @endforeach
            </div>

            {{-- Publications Field --}}
            <div class="mb-3">
                <label class="form-label">Number of Publications</label>
                <input type="number" name="publications" value="{{ old('publications') }}" min="0" class="form-control" required>
            </div>

            {{-- Hidden Role Input --}}
            <input type="hidden" name="role" value="supervisor">

            {{-- ===== Form Buttons ===== --}}
            <div class="d-flex justify-content-between">
                <button type="submit" class="btn btn-primary">Submit</button>
                <button type="reset" class="btn btn-secondary">Clear All</button>
            </div>
        </form>
    </div>

</div>
@endsection
