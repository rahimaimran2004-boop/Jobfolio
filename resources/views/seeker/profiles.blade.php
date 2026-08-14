@extends('layout1.home1')

@section('content')
<div class="container mt-5">
    <div class="row">
        @if(Auth::user()->role == 1) {{-- Seeker Profile --}}
            <div class="col-md-12">
                <div class="card shadow-lg mb-4">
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
                        @if($seeker->resume_path)
                            <a href="{{ asset($seeker->resume_path) }}">View Resume</a>
                        @else
                            <p>No resume available.</p>
                        @endif
                    </div>
                </div>
            </div>
        @elseif(Auth::user()->role == 0 || Auth::user()->role == 2) {{-- Admin or another role --}}
            @foreach($seekers as $seeker)
            <div class="col-md-12">
                <div class="card shadow-lg mb-4">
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
                        @if($seeker->resume_path)
                            <a href="{{ asset($seeker->resume_path) }}">View Resume</a>
                        @else
                            <p>No resume available.</p>
                        @endif
                    </div>
                </div>
            </div>
            @endforeach
        @else
            <p>You do not have permission to view this page.</p>
        @endif
    </div>
</div>

@endsection
