@extends('layout1.home1')

@section('content')
<div class="container mt-5">
    <div class="card">
        <div class="card-header">
            <!-- Header content here -->
        </div>
        <div class="card-body">
       
                <p><strong>Name:</strong> {{ $companies->name }}</p>
                <p><strong>Email:</strong> {{ $companies->email }}</p>
                <p><strong>Industry:</strong> {{ $companies->industry }}</p>
                <p><strong>Address:</strong> {{ $companies->address }}</p>
             
   
        </div>
        <div class="card-footer">
            <!-- Footer content here -->
        </div>
    </div>
</div>
@endsection
