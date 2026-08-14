@extends('layout1.home1')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-2">
                <div class="card-header bg-success text-white">
                    <h2 class="mb-0">Apply for {{ $jobs->title }}</h2> <!-- Dynamically show job title -->
                </div>
                <div class="card-body">
                    <form action="{{ route('applications.store', $jobs->id) }}" method="POST"> <!-- Store application for this job -->
                        @csrf

                        <div class="mb-3">
                            <label for="name" class="form-label">Name</label>
                            <input type="text" name="name" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="email" class="form-label">Email</label>
                            <input type="email" name="email" class="form-control" required>
                        </div>

                        <div class="mb-3">
                            <label for="cover_letter" class="form-label">Cover Letter</label>
                            <textarea name="cover_letter" class="form-control" rows="4" required></textarea>
                        </div>

                        <button type="submit" class="btn btn-success">Submit Application</button>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
