<?php

namespace App\Http\Controllers;
use App\Http\controllers\Controller;
use Illuminate\Support\Facades\Mail;
use App\Mail\ApplyMail;
use App\Mail\CompanyEmail;
use App\Models\Seeker;
use App\Models\Application;
use App\Models\JobPosting;
use Auth;


use Illuminate\Http\Request;

class ApplicationController extends Controller
{
    
    public function store(Request $req, $id)
    {
        $validated = $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'cover_letter' => 'required|string',
        ]);
    
        // Find the job posting by its ID
        $jobs = JobPosting::findOrFail($id);
    
        // Create a new application and associate it with the job posting and the authenticated user
        $applications = new Application();
        $applications->jobposting_id = $jobs->id;
        $applications->name = $validated['name'];
        $applications->email = $validated['email'];
        $applications->cover_letter = $validated['cover_letter'];
    
   
        $applications->user_id = Auth::id(); 
        $applications->save();
    
        Mail::to($applications->email)->send(new ApplyMail($jobs, $applications));
        return redirect()->route('jobs.index')->with('success', 'Application submitted! You will receive an email shortly.');
    }
    

    // function showapplicant(){
   
    //     $applications = Application::with('job')->get();
    //     return view('applications.show_applicants',compact('applications'));
// }
public function showapplicant()
{
  
    if (Auth::check()) {
   
        $user = Auth::user();

        if ($user->role == 1) {
      
            $applications = Application::with('job')
                ->where('user_id', $user->id)  
                ->get();
        }
    
        elseif ($user->role == 2 || $user->role == 0) {
            $applications = Application::with('job')->get();
        } else {
            abort(403, 'Permission Not Defined');
        }

        return view('applications.show_applicants', compact('applications'));
    } else {
        abort(403, 'Unauthorized access');
    }
}

 function search(Request $req) {
  
    $search = $req->search; 
    $applications = Application::where('name', 'like', "%{$search}%")->get();
    return view('applications.show_applicants', compact('applications', 'search')); // Pass both applications and search term

   

}
public function accept(Request $request, $id)
{
    $application = Application::findOrFail($id);
    
    // If interview details are provided
    if ($request->has('interview')) {
        $application->interview = $request->input('interview');
        $application->save();
        
        // Send interview details updated email
        Mail::to($application->email)->send(new CompanyEmail($application));
        
        return redirect()->back()->with('success', 'Interview details updated successfully!');
    } else {
        // Accept the application
        $application->status = 'accepted';
        $application->save();
        
        // Send acceptance email
   
        
        return redirect()->back()->with('success', 'Application accepted! Please provide interview details.');
    }
}

public function reject($id)
{
    $applications = Application::findOrFail($id);
    $applications->status = 'rejected';
    $applications->save();
    return redirect()->back()->with('success', 'Application rejected!');
}
public function showJobApplications($id)
{
    if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){

    $jobs = JobPosting::findOrFail($id);
    $applications = $jobs->applications()->with('seeker')->get();
 $applicationsCount = $applications->count();

    return view('applications.job_applications', compact('jobs', 'applications', 'applicationsCount'));
}
else{
    abort(403, 'Permission Not Defined');

}}
public function showSummary()
{
    if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
    // Count the total number of job postings
    $jobPostingsCount = JobPosting::count();
    $applicationsCount = Application::count();
    return view('company.summary', compact('jobPostingsCount', 'applicationsCount'));}
    else{
        abort(403, 'Permission Not Defined');

    }
}

public function show($id)
{
    if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
    $application = Application::findOrFail($id);
    return view('applications.company_applicants', compact('application'));
}
else{
    abort(403, 'Permission Not Defined');

}
}

}
