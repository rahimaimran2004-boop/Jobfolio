@extends('layout1.home1')

@section('content')
<div class="container">
    <h2>Job: {{ $jobs->title }}</h2>
    <p>Total Applications: {{ $applicationsCount }}</p>
    <hr>

    @if($applications->isEmpty())
        <p>No applications yet for this job.</p>
    @else
        <h3>Applicants:</h3>
        <ul class="list-group">
            @foreach($applications as $application)
                <li class="list-group-item">
                    <p><strong>Name:</strong> {{ $application->name }}</p>
                    <p><strong>Email:</strong> {{ $application->email }}</p>
                    <p><strong>Cover Letter:</strong></p>
                    <p>{{ $application->cover_letter }}</p>
                   <!-- Check if the seeker exists -->
                   @if($application->seeker)
                        <p><a href="{{ route('seekers.show', $application->seeker->id) }}">View Seeker's Profile</a></p>
                    @else
                        <p><strong>Seeker information is not available for this applicant.</strong></p>
                    @endif
                    
                    <p><strong>Status:</strong> 
                        @if($application->status)
                            {{ ucfirst($application->status) }}
                        @else
                            Pending
                        @endif
                    </p>

                </li>
            @endforeach
        </ul>
    @endif
</div>
@endsection
