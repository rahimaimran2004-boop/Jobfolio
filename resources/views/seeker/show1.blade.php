@extends('layout1.home1')

@section('content')

<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white text-center">
            <h3 class="mb-0">{{ $seeker->name }}'s Profile</h3>
        </div>

        <div class="card-body">
            <h4 class="text-primary">Personal Information</h4>
            <p><strong>Email:</strong> {{ $seeker->email }}</p>
            <p><strong>Phone:</strong> {{ $seeker->phone }}</p>
            <p><strong>Address:</strong> {{ $seeker->address }}</p>
            <p><strong>Education:</strong> {{ $seeker->education }}</p>

            <h4 class="text-primary mt-4">Job Preferences</h4>
            <p><strong>Desired Job:</strong> {{ $seeker->desired_job }}</p>
            <p><strong>Skills:</strong> {{ $seeker->skills }}</p>
            <p><strong>Location:</strong> {{ $seeker->location }}</p>

            <h4 class="text-primary mt-4">Resume</h4>
            <a href="{{ asset($seeker->resume_path) }}" class="">View Resume</a>
        </div>
    </div>
</div>

@endsection
