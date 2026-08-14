<?php

namespace App\Http\Controllers;
use App\Http\Controllers\Controller;
use App\Models\Seeker;
use Illuminate\Http\Request;
use Auth;

class SeekerController extends Controller
{
    function index1(){
        // dd(Auth::user());
        if(Auth::user()->role == 1 || Auth::user()->role == 0){
        return view('seeker.seeker_form');}
        else{
            abort(403, 'Permission Not Defined');

        }
    }
    public function store(Request $req)
    {
        // dd(Auth::id()); 

        $seeker = $req->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:seekers,email',
            'education' => 'required|string|max:255',
            'address' => 'required|string|max:255',
            'phone' => 'required|string|max:20',
            'resume' => 'required|file|mimes:pdf,doc,docx|max:2048', // Max 2MB file size
            'skills' => 'required|string',
            'desired_job' => 'required|string|max:255',
            'location' => 'required|string|max:255',
        ]);
    
        if ($req->hasFile('resume')) {
            $resume = $req->file('resume');
            $filename = $resume->getClientOriginalName();
            $destinationPath = public_path('slider_images'); // Save path in public/slider_images folder
            $resume->move($destinationPath, $filename);
            $resumePath = 'slider_images/' . $filename;
        }
    
        $seeker = Seeker::create([
            'user_id' => Auth::id(), // Store the user ID
            'name' => $req->name,
            'email' => $req->email,
            'phone' => $req->phone,
            'address' => $req->address,
            'education' => $req->education,
            'resume_path' => $resumePath,  // Store the file path
            'skills' => $req->skills,
            'desired_job' => $req->desired_job,
            'location' => $req->location,
        ]);
    
        return view('seeker.show1', compact('seeker'));
    }
    

public function all()
{
    if (Auth::user()->role == 1) { 
        $seeker = Seeker::where('user_id', Auth::id())->first();
      return view('seeker.Profiles', compact('seeker'));
        
    } elseif (Auth::user()->role == 0) { 
        $seekers = Seeker::all();
        return view('seeker.Profiles', compact('seekers'));
    } else {
        abort(403, 'Permission Not Defined');
    }
}



public function show($id)
{
    $seeker = Seeker::findOrFail($id);
    return view('seeker.show1', compact('seeker'));
}

}



