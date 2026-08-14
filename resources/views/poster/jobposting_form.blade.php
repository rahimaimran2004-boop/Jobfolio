@extends('layout1.home1')

@section('content')
<div class="container mt-5">
    <h1 class="text-center mb-4">Post a Job</h1>

    <form action="{{ route('jobs.store') }}" method="POST" class="p-4 shadow-sm rounded bg-light">
        @csrf

        <!-- Company Selection -->
        <div class="form-group mb-3">
            <label for="company_id" class="form-label">Select Company</label>
            <select name="company_id" id="company_id" class="form-control" required>
                    <option value="{{ $company->id }}">{{ $company->name }}</option>
            </select>
        </div>

        <!-- Job Title -->
        <div class="form-group mb-3">
            <label for="title" class="form-label">Job Title</label>
            <input type="text" id="title" name="title" class="form-control" required>
        </div>

        <!-- Job Description -->
        <div class="form-group mb-3">
            <label for="description" class="form-label">Job Description</label>
            <textarea id="description" name="description" class="form-control" rows="4" required></textarea>
        </div>

        <!-- Required Skills -->
        <div class="form-group mb-3">
            <label for="required_skills" class="form-label">Required Skills</label>
            <textarea id="required_skills" name="required_skills" class="form-control" rows="4"  required></textarea>
        </div>

        <!-- Salary -->
        <div class="form-group mb-3">
            <label for="salary" class="form-label">Salary</label>
            <input type="number" id="salary" name="salary" class="form-control"  required>
        </div>

        <!-- Submit Button -->
        <div class="d-grid">
            <button type="submit" class="btn btn-primary btn-block">Post Job</button>
        </div>
    </form>
</div>
@endsection
