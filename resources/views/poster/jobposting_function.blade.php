@extends('layout1.home1')
@section('content')
<div class="container">
    @foreach($jobs as $job)
    <!-- Each card wrapped in its own row -->
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-2">
                <div class="card-header bg-primary text-white">
              
                    <h2 class="mb-0">{{ $job->title }}</h2>
                </div>
                <div class="card-body">
                @if($job->company) <!-- Check if company exists -->
                       <p class="card-text"><strong>Company:</strong>{{ $job->company->name }}</p>
                    @else
                    <p>Unknown Company</p> <!-- Fallback if no company -->
                    @endif
                    <p class="card-text"><strong>Description:</strong></p>
                    <p>{{ $job->description }}</p>

                    <hr>

                    <p class="card-text"><strong>Required Skills:</strong></p>
                    <ul>
                        @foreach(explode(',', $job->required_skills) as $skill)
                            <li>{{ trim($skill) }}</li>
                        @endforeach
                    </ul>

                    <hr>

                    <p class="card-text"><strong>Salary:</strong> ${{ $job->salary }}</p>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit/Delete/See Applications buttons -->
    <div class="row justify-content-center">
        <div class="col-md-8 text-end mt-1h mb-5">
            <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning">Edit</a>
            <a href="{{ route('jobs.applications', $job->id) }}" class="btn btn-info">See Applications</a>


            <!-- Delete Form -->
            <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" class="d-inline-block">
                @csrf
                @method('DELETE')
                <button type="submit" class="btn btn-danger">Delete</button>
            </form>
        </div>
    </div>
    @endforeach
</div>
@endsection
