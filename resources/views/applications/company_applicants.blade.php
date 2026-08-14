@extends('layout1.home1')

@section('content')
    <h1>Application Details</h1>

    <p><strong>Name:</strong> {{ $application->name }}</p>
    <p><strong>Email:</strong> {{ $application->email }}</p>
    <p><strong>Cover Letter:</strong> {{ $application->cover_letter }}</p>

    <!-- Show application status -->
    <p><strong>Status:</strong> 
        @if($application->status)
            {{ ucfirst($application->status) }}
        @else
            Pending
        @endif
    </p>

    <!-- Accept Button (Show only if not accepted) -->
    @if($application->status !== 'accepted')
        <form action="{{ route('applications.accept', $application->id) }}" method="POST" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-success">Accept</button>
        </form>
    @endif

    <!-- Reject Button (Show only if not rejected) -->
    @if($application->status !== 'rejected')
        <form action="{{ route('applications.reject', $application->id) }}" method="POST" style="display:inline-block;">
            @csrf
            <button type="submit" class="btn btn-danger">Reject</button>
        </form>
    @endif

    <!-- Show the Interview Details Form only after the application is accepted -->
    @if($application->status === 'accepted' && !$application->interview)
        <hr>
        <h3>Enter Interview Details</h3>
        <form action="{{ route('applications.accept', $application->id) }}" method="POST">
            @csrf
            <!-- Hidden field for interview submission -->
            <input type="hidden" name="status" value="accepted">
            
            <div class="form-group">
                <label for="interview">Enter Interview Time and Details:</label>
                <textarea name="interview" class="form-control" required></textarea>
            </div>

            <button type="submit" class="btn btn-primary">Submit Interview Details</button>
        </form>
    @elseif($application->interview)
        <!-- If interview details have already been provided, display them -->
        <hr>
        <h3>Interview Details</h3>
        <p>{{ $application->interview }}</p>
    @endif
@endsection
