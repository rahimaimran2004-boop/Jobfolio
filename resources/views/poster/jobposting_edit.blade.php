@extends('layout1.home1')

@section('content')
<div class="container">
    <div class="row justify-content-center">
        <div class="col-md-8">
            <div class="card shadow-lg mb-4">
                <div class="card-header bg-warning">
                    <h2>Edit Job: {{ $job->title }}</h2>
                </div>
                <div class="card-body">
                    <form action="{{ route('jobs.update', $job->id) }}" method="POST">
                        @csrf
                        @method('PUT')
                     
                        <div class="mb-3">
                            <label for="title" class="form-label">Job Title</label>
                            <input type="text" class="form-control" id="title" name="title" value="{{ old('title', $job->title) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">Description</label>
                            <textarea class="form-control" id="description" name="description" rows="3" required>{{ old('description', $job->description) }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="required_skills" class="form-label">Required Skills (comma separated)</label>
                            <input type="text" class="form-control" id="required_skills" name="required_skills" value="{{ old('required_skills', $job->required_skills) }}" required>
                        </div>

                        <div class="mb-3">
                            <label for="salary" class="form-label">Salary</label>
                            <input type="number" class="form-control" id="salary" name="salary" value="{{ old('salary', $job->salary) }}" required>
                        </div>

                        <div class="text-end">
                            <button type="submit" class="btn btn-primary">Update Job</button>
                            <a href="{{ route('jobs.update', $job->id) }}" class="btn btn-secondary">Cancel</a>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
