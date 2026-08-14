@extends('layout1.home1')

@section('content')


        <h3>Applicants:</h3>
        <form action="{{ route('search.applications') }}" method="get">
            <input  class="p-2 mt-2" type="text" name="search" id="" placeholder="search with name" value="{{@$search}}">
            <button class="btn btn-warning ms-2 mb-1">search</button>
        </form>
        <ul class="list-group mt-3">
            @foreach($applications as $application)
                <li class="list-group-item">
               <p><strong>Title: <td>{{ $application->job->title ?? 'N/A' }}</strong></p>
                    <p><strong>Name:</strong> {{ $application->name }}</p>
                    <p><strong>Email:</strong> {{ $application->email }}</p>
                    <p><strong>Cover Letter:</strong></p>
                    <p>{{ $application->cover_letter }}</p>
                    <p ><strong style="color:black;">Status: {{ $application->status }}</strong></p>
                    <p><strong>Interview_Details:</strong></p>
                    <p>{{ $application->interview }}</p>
                </li>
                
            @endforeach
        </ul>
        
 
</div>
@endsection

