<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Http\Controllers\Controller;
use App\Models\Company;
use Auth;

class CompanyController extends Controller
{
    function index1(){
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
            return view('company.company_form');
        }
            else{
                abort(403, 'Permission Not Defined');
    
            }
      
    }
    public function show()
    {
        if (Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)) {
            // If the authenticated user is a company owner (role_id 2), show only their companies
            if (Auth::user()->role == 2) {
                $companies = Company::where('user_id', Auth::id())->get();
            } 
            // If the authenticated user is an admin (role_id 0), show all companies
            elseif (Auth::user()->role == 0) {
                $companies = Company::all(); 
            }
    
            return view('company.company_view', compact('companies'));
        } else {
            abort(403, 'Permission Not Defined');
        }
    }
    
    

    public function store(Request $req)
    {
        $validatedData = $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email',
            'address' => 'required|string',
            'industry' => 'required|string',
        ]);

        $companies = Company::create(array_merge($validatedData, [
            'user_id' => Auth::id() // Store the authenticated user's ID
        ]));

        return view('company.CompanyAll',compact('companies'))->with('success', 'Company added successfully!');
    }
//     public function showCompanyJobApplicants($id)
// {
//     $company = Company::with(['jobpostings.applications' => function($query) use ($id) {
//         $query->whereHas('jobPosting', function($q) use ($id) {
//             $q->where('company_id', $id); 
//         });
//     }])->findOrFail($id);

//     return view('company.company_job_applicant', compact('company'));
// }
public function showCompanyJobApplicants($id)
{
    // Find the company by ID
    $company = Company::findOrFail($id);
    
    // Ensure the authenticated user is either an admin or the owner of the company
    if (Auth::user()->role != 2 || Auth::id() !== $company->user_id) {
        abort(403, 'You do not have permission to view this company\'s applicants.');
    }

    // Fetch all job postings for this company, and then fetch applications related to those job postings
    $company = Company::with(['jobPostings.applications'])->findOrFail($id);

    return view('company.company_job_applicant', compact('company'));
}






    // public function showCompanyJobApplicants($id)
    // {
    //     // Fetch the company along with its job postings and all applications
    //     $company = Company::with('jobPostings.applications')->findOrFail($id);
        
    //     return view('company.company_job_applicant', compact('company'));
    // }
    
    public function updateApplicationStatus(Request $request, $applicationId)

    {
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
        $application = Application::findOrFail($applicationId);
    
        // Update the status of the application to either 'accepted' or 'rejected'
        $application->status = $request->status;
        $application->save();
    
        return view('success', 'Application status updated successfully!');}
        else{
            abort(403, 'Permission Not Defined');

        }

    }
    
    
    

    public function edit($id){
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
        $company = Company::findOrFail($id);
        return view('company.company_edit', compact('company'));
    }
        else{
            abort(403, 'Permission Not Defined');

        }
    }

    public function update(Request $req, $id){
        $company = Company::findOrFail($id);
        $company->update($req->all());
        return redirect()->route('company.view')->with('success', 'Company updated successfully!');
    }
    function destroy($id){
        if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
$company=Company::destroy($id);
return redirect()->route('company.view');
        }

    
    else{
        abort(403, 'Permission Not Defined');

    }}


// public function apply($id)
// {
//     if(Auth::check() && (Auth::user()->role == 2 || Auth::user()->role == 0)){
//     $company = Company::findOrFail($id); 
//     return view('poster.jobposting_form', compact('company'));}
//     else{
//         abort(403, 'Permission Not Defined');
// } }
}