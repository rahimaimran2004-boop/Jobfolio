@extends('layout1.home1')
@section('content')
<div class="container-fluid mt-5">
    <div class="row mt-5">
        @foreach($companies as $company)
            <div class="col-md-6 mb-4 ">
                <div class="card ">
                    <div class="card-header">
                        <h5>{{ $company->name }}</h5>
                    </div>
                    <div class="card-body">
                        <p><strong>Email:</strong> {{ $company->email }}</p>
                        <p><strong>Industry:</strong> {{ $company->industry }}</p>
                        <p><strong>Address:</strong> {{ $company->address }}</p>
                    </div>
                    <div class="card-footer">
                        <a href="{{ route('company.edit', $company->id) }}" class="btn btn-primary btn-sm">Edit</a>
                        <a href="{{ route('company.delete', $company->id) }}" class="btn btn-danger btn-sm">Delete</a>
                        <a href="{{ route('company.jobs', $company->id) }}" class="btn btn-info btn-sm">See Applications</a>
              
                    </div>
                </div>
            </div>
        @endforeach
    </div>
</div>
@endsection

</div>

