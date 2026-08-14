<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\SeekerController;
use App\Models\Seeker;
use App\Http\Controllers\CompanyController;
use App\Models\Company;
use App\Http\Controllers\PostingController;
use App\Models\JobPosting;
use App\Http\Controllers\ApplicationController;
use App\Models\Application;

Route::get('/', function () {
    return view('layout1.main');
})->name('main');
Route::get('/home1', function () {
    return view('layout1.home1');
})->name('home1');
Route::get('/about', function () {
    return view('layout1.about');
})->name('about');
Route::view('home', 'home');

Auth::routes();
Route::get('/login', function () {
    if (auth()->check()) {
        return redirect('/');
    }

    return view('auth.login'); // or your login view
})->name('login');

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');

// Route::view('/form', 'seeker.seeker_form')->name('seeker.form');
Route::get('/form',[SeekerController::class,'index1'])->name('seeker.form');
Route::get('all', [SeekerController::class, 'all'])->name('all');
Route::post('/seekers/store', [SeekerController::class, 'store'])->name('employee.seekers.store');
Route::get('/seekers/{id}', [SeekerController::class, 'show'])->name('seekers.show');



// Route::get('/form1', function () {
//     return view('company.company_form');
// })->name('company.form');
Route::get('/form1', [CompanyController::class, 'index1'])->name('company.form');
Route::get('/company/view', [CompanyController::class, 'show'])->name('company.view');
Route::post('/company/store', [CompanyController::class, 'store'])->name('company.store');
Route::get('company/edit/{id}',[CompanyController::class,'edit'])->name('company.edit');
Route::PUT('company/update/{id}',[CompanyController::class,'update'])->name('company.update');
Route::get('company/delete/{id}',[CompanyController::class,'destroy'])->name('company.delete');
Route::get('/company/{id}/jobs', [CompanyController::class, 'showCompanyJobApplicants'])->name('company.jobs');






// Route::get('/all-jobs', [PostingController::class, 'update'])->name('all1f');
Route::get('/form2', [PostingController::class, 'create'])->name('jobposting_form');
Route::get('/job', [PostingController::class, 'all'])->name('job.index');
Route::get('/jobs/{id}/edit', [PostingController::class, 'edit'])->name('jobs.edit');
Route::delete('/jobs/{id}', [PostingController::class, 'destroy'])->name('jobs.destroy');
Route::get('all1', [PostingController::class, 'all'])->name('all1');
Route::post('/Jobs-posting/store', [PostingController::class, 'store'])->name('applications.store');
Route::post('jobs', [PostingController::class, 'store'])->name('jobs.store');
Route::get('/jobs/{id}', [PostingController::class, 'show'])->name('job.details');
// Route::get('/form3', [PostingController::class, 'index'])->name('jobs.index');


    // Route::get('/apply/{id}', [CompanyController::class, 'apply'])->name('apply');


Route::post('/jobs/{id}/apply', [ApplicationController::class, 'apply'])->name('jobs.apply');
Route::get('/jobs/{id}/applications', [PostingController::class, 'showJobApplications'])->name('jobs.applications');


Route::get('/jobss', [PostingController::class, 'index'])->name('jobs.index');
// Route::post('/Jobs-posting/store', [PostingController::class, 'store'])->name('applications.store');

Route::post('/jobs/{id}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
Route::put('/jobs/{id}', [PostingController::class, 'update'])->name('jobs.update');
Route::get('/jobs/{id}/apply', [PostingController::class, 'apply'])->name('jobs.applyPage');
// Route::post('/jobs/{id}/apply', [ApplicationController::class, 'store'])->name('jobs.apply');
Route::get('show/applicants', [ApplicationController::class, 'showapplicant'])->name('show.applicants');
Route::get('/search', [ApplicationController::class, 'search'])->name('search.applications');
Route::post('/applications/{id}/accept', [ApplicationController::class, 'accept'])->name('applications.accept');
Route::post('/applications/{id}/reject', [ApplicationController::class, 'reject'])->name('applications.reject');
Route::post('applications/{id}', [ApplicationController::class, 'store'])->name('applications.store');
Route::get('/summary',[ApplicationController::class,'showSummary'])->name('summary');
Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
Route::get('/signup', function () {
    return view('layout1.SignUp');
})->name('signup');

Auth::routes();

Route::get('/home', [App\Http\Controllers\HomeController::class, 'index'])->name('home');
