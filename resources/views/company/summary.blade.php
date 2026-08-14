@extends('layout1.main')
@section('content')
<div class="container mt-5">
    <div class="card shadow-lg">
        <div class="card-header bg-info text-white text-center">
            <h3 class="mb-0">Summary Report</h3>
        </div>
        <div class="card-body">
            <p><strong>Total Job Postings:</strong> {{ $jobPostingsCount }}</p>
            <p><strong>Total Applicants:</strong> {{ $applicationsCount }}</p>
        </div>
        <div class="card-footer text-center">
        </div>
    </div>
</div>
@endsection

