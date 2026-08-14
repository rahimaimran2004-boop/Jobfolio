@extends('layout1.home1')

@section('content')

            
<div class="container">
    @if($jobs->isEmpty())
        <p>No job postings available at the moment.</p>
    @else
        @foreach($jobs as $job)
        <!-- Each card wrapped in its own row -->
        <div class="row justify-content-center">
            <!-- <div class="col-md-8"> -->
                <div class="card shadow-lg mb-4">
                    <div class="card-header bg-primary text-white">

                        <h2 class="mb-0">{{ $job->title }}</h2>
                        
                    </div>
                    <div class="card-body">
                    @if($job->company) 
                       <p class="card-text"><strong>Company:</strong>{{ $job->company->name }}</p>
                    @else
                    <p>Unknown Company</p>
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

                        <!-- Apply Now button -->
                        <a href="{{ route('jobs.apply', $job->id) }}" class="btn btn-success">Apply Now</a>
                    </div>
                </div>
            <!-- </div> -->
        <!-- </div> -->
   
 
    @endforeach
    @endif
</div>
@endsection
