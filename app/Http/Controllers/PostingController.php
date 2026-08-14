<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Mail\PostingMail;
use Illuminate\Support\Facades\Mail;
use App\Models\JobPosting;
use App\Models\Company;
use App\Models\Seeker;
use Auth;

class PostingController extends Controller
{
    
    public function create()
    {
        if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)) {
            $company = Company::where('user_id', Auth::id())->first(); // Get the single company for the logged-in user
          
       
            if (!$company) {
                return redirect()->back()->with('error', 'No company found for this user.');
            }

            return view('poster.jobposting_form', compact('company'));
        } else {
            abort(403, 'Permission Not Defined');
        }
    }

    public function index()
{
    if(Auth::check() && (Auth::user()->role == 1 || Auth::user()->role == 0)){
    $jobs = JobPosting::all(); 
    return view('poster.ApplyNow', compact('jobs'));}
    else{
        abort(403, 'Permission Not Defined');

    }
}
public function store(Request $req)
{
    $validatedData = $req->validate([
        'title' => 'required|string|max:255',
        'description' => 'required|string',
        'required_skills' => 'required|string',
        'salary' => 'required|numeric',
        'company_id' => 'required|exists:companies,id', // Ensure company_id exists in the companies table
    ]);
    $jobs = JobPosting::create($validatedData);
    $this->sendJobEmailToSeekers($jobs);
    return redirect()->route('all1')->with('success', 'Job posted and email notifications sent!');
}

    private function sendJobEmailToSeekers(JobPosting $jobs)
    {
        $seekers = Seeker::all();
        foreach ($seekers as $seeker) {
            Mail::to($seeker->email)->send(new PostingMail($jobs));
        }
    }

   
    public function edit($id)
    {
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
        $job = JobPosting::findOrFail($id);
        // return view('job_poster_function', compact('jobs'));
        return view('poster.jobposting_edit', compact('job'));
    }
    else{
        abort(403, 'Permission Not Defined');

    }}

    public function update(Request $req, $id)
    {
        $jobs = JobPosting::findOrFail($id);

    
        $validated = $req->validate([
            'title' => 'required|string|max:255',
            'description' => 'required',
            'required_skills' => 'required',
            'salary' => 'required|numeric',
        ]);

        $jobs->update($validated);

        return redirect()->route('all1', $id)->with('success', 'Job updated successfully.');
    }

   
    public function destroy($id)
    {
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
        $jobs = JobPosting::findOrFail($id);
        $jobs->delete();
return redirect()->route('all1')->with('success', 'Job deleted successfully.');}
else{
    abort(403, 'Permission Not Defined');
}}
    

   
public function all()
{
    if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)) {
        $company = Company::where('user_id', Auth::id())->first();

        if (!$company) {
            return redirect()->back()->with('error', 'No company found for this user.');
        }

        $jobs = JobPosting::where('company_id', $company->id)->get();

        return view('poster.jobposting_function', compact('jobs'));
    } else {
        abort(403, 'Permission Not Defined');
    }
}

    

    public function apply($id)
    {
        if(Auth::check() && (Auth::user()->role == 1 || Auth::user()->role == 0)){
        $jobs = JobPosting::findOrFail($id); 
        return view('applications.application_form', compact('jobs'));}
        else{
            abort(403, 'Permission Not Defined');
    } }
    
    

  
    public function showJobApplications($id)
    {           if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
        $jobs = JobPosting::findOrFail($id); 
        $applications = $jobs->applications;
        $applicationsCount = $jobs->applications()->count();

        return view('applications.job_applications', compact('jobs', 'applications', 'applicationsCount'));
    }
    else{
        abort(403, 'Permission Not Defined');
}}


    
    public function show($id)
{
    if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
    $job = JobPosting::findOrFail($id);  
    return view('application.jobs.details', compact('job'));  // Return the view with the job details
}
else{
    abort(403, 'Permission Not Defined');
}}




public function showJobsForCompany($companyId) {
    if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
    $jobPostings = JobPosting::where('company_id', $companyId)->get();
return view('application.jobs_index', ['jobPostings' => $jobPostings]);
}
else{
    abort(403, 'Permission Not Defined');
}}
}
