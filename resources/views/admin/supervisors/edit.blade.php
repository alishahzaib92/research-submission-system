@extends('layouts.app')

@section('content')

<div class="container"> 
    <h2>Edit Supervisor</h2>
    <form action="{{ route('admin.supervisors.update', $supervisor->id) }}" method="POST">
        @csrf
        @method('PUT')
        
        {{-- Name --}}
        <div class="form-group mb-3">
            <label for="name">Name</label>
            <input type="text" name="name" class="form-control" 
                value="{{ old('name', $supervisor->name) }}" required>
        </div>

        {{-- Email --}}
        <div class="form-group mb-3">
            <label for="email">Email</label>
            <input type="email" name="email" class="form-control" 
                value="{{ old('email', $supervisor->email) }}" required>
        </div>

        {{-- Affiliation --}}
        <div class="form-group mb-3">
            <label for="affiliation">Affiliation</label>
            <input type="text" name="affiliation" class="form-control" 
                value="{{ old('affiliation', $supervisor->affiliation) }}" required>
        </div>

        {{-- Area of Expertise --}}
        <div class="mb-3">
            <label class="form-label">Area of Expertise / Interest</label><br>

            @php
                // Expertise options and saved values handling
                $expertiseOptions = ['AI','Data Science','Cybersecurity','IoT','Software Engineering'];
                $selectedExpertise = [];
                if (!empty($supervisor->expertise)) {
                    if (strpos($supervisor->expertise, ',') !== false) {
                        $selectedExpertise = explode(',', $supervisor->expertise);
                    } else {
                        $selectedExpertise = json_decode($supervisor->expertise, true) ?? [];
                    }
                }
            @endphp

            @foreach($expertiseOptions as $option)
                <label class="me-3">
                    <input type="checkbox" name="expertise[]" value="{{ $option }}"
                        {{ in_array($option, $selectedExpertise) ? 'checked' : '' }}>
                    {{ $option }}
                </label>
            @endforeach
        </div>

        {{-- Publications --}}
        <div class="form-group mb-3">
            <label for="publications">Publications</label>
            <input type="number" name="publications" class="form-control" 
                value="{{ old('publications', $supervisor->publications) }}" min="1" required>
        </div>

        <button type="submit" class="btn btn-primary">Update</button>
        <a href="{{ route('admin.supervisors.index') }}" class="btn btn-secondary">Cancel</a>
    </form>

</div>
 @endsection