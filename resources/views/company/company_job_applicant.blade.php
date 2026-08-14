@extends('layout1.home1')

@section('content')
    <div class="container">
        <h1>Company: {{ $company->name }}</h1>
        <p class="mt-4"><strong>Email: {{ $company->email }}</strong></p>
        <p><strong>Address: {{ $company->address }}</strong></p>
        <p><strong>Industry: {{ $company->industry }}</strong></p>

        @foreach($company->jobPostings as $job)
            <div class="card mb-2">
                <div class="card-header bg-primary text-white">
                    <h4>{{ $job->title }}</h4>
                </div>
                <div class="card-body">
                    <p><strong>Description:</strong> {{ $job->description }}</p>
                    <p><strong>Required Skills:</strong> {{ $job->required_skills }}</p>
                    <p><strong>Salary:</strong> ${{ $job->salary }}</p>

                    <h5>Applicants</h5>
                    @if($job->applications->isEmpty())
                        <p>No applications for this job.</p>
                    @else
                       
                           
                       
                                @foreach($job->applications as $application)
                                    <tr>
                                       
                                    <p>  <a href="{{ route('applications.show', $application->id) }}">
                                            Applicants
                                            </a></p>
                                       
                                    </tr>
                                @endforeach
                   
                    @endif
                </div>
            </div>
        @endforeach
    </div>
@endsection
