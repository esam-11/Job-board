<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Support\Facades\Auth;
use App\Http\Controllers\JobController;
use App\Http\Controllers\ApplicationController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\AdminController;



Route::get('/', function () {
    return view('welcome');
});

Auth::routes();


Route::middleware(['auth'])->group(function () {

    Route::post('/employer/applications/{id}/accept', [JobController::class, 'acceptApplication'])->name('employer.application.accept');
    Route::post('/employer/applications/{id}/reject', [JobController::class, 'rejectApplication'])->name('employer.application.reject');

    Route::get('/employer/applications/{id}', [JobController::class, 'employerApplicationShow'])->name('employer.application.show');

    Route::get('/dashboard', function () {
        $user = auth()->user();
        // dd($user);
        if ($user->isAdmin()) {
            return redirect()->route('admin.dashboard');
        } elseif ($user->isEmployer()) {
            return redirect()->route('employer.dashboard');
        } else {
            return redirect()->route('candidate.dashboard');
        }
    })->name('dashboard');


    Route::get('/employer/dashboard', [JobController::class, 'employerJobsWithApplications'])->name('employer.dashboard');


    Route::get('/candidate/dashboard', function () {
        if (!auth()->user()->isCandidate()) {
            return redirect('/')->with('error', 'Access denied. Candidate privileges required.');
        }
        return view('candidate.dashboard');
    })->name('candidate.dashboard');


    Route::get('/jobs/create', [JobController::class, 'create'])->name('jobs.create');
    Route::post('/jobs', [JobController::class, 'store'])->name('jobs.store');
    Route::get('/jobs/{id}/edit', [JobController::class, 'edit'])->name('jobs.edit');
    Route::put('/jobs/{id}', [JobController::class, 'update'])->name('jobs.update');
    Route::delete('/jobs/{id}', [JobController::class, 'destroy'])->name('jobs.destroy');


    Route::post('/jobs/{jobId}/apply', [ApplicationController::class, 'store'])->name('applications.store');
    Route::get('/applications', [ApplicationController::class, 'index'])->name('applications.index');
    Route::get('/applications/{id}', [ApplicationController::class, 'show'])->name('applications.show');
    Route::delete('/applications/{id}', [ApplicationController::class, 'destroy'])->name('applications.destroy');


    Route::get('/jobs/{jobId}/applications', [ApplicationController::class, 'employerApplications'])->name('employer.applications');
    Route::put('/applications/{id}/status', [ApplicationController::class, 'updateStatus'])->name('applications.update-status');


    Route::get('/messages', [MessageController::class, 'index'])->name('messages.index');
    Route::get('/messages/{userId}', [MessageController::class, 'show'])->name('messages.show');
    Route::post('/messages/{receiverId}', [MessageController::class, 'store'])->name('messages.store');
    Route::get('/messages/send/{applicationId}', [MessageController::class, 'sendToCandidate'])->name('messages.send-to-candidate');


    Route::prefix('admin')->name('admin.')->group(function () {
        Route::get('/dashboard', [AdminController::class, 'dashboard'])->name('dashboard');
        Route::get('/pending-jobs', [AdminController::class, 'pendingJobs'])->name('pending-jobs');
        Route::post('/jobs/{id}/approve', [AdminController::class, 'approveJob'])->name('approve-job');
        Route::post('/jobs/{id}/reject', [AdminController::class, 'rejectJob'])->name('reject-job');
        Route::get('/users', [AdminController::class, 'users'])->name('users');
        Route::get('/companies', [AdminController::class, 'companies'])->name('companies');
    });
    Route::get('/jobs', [JobController::class, 'index'])->name('jobs.index');
    Route::get('/jobs/{id}', [JobController::class, 'show'])->name('jobs.show');
});


Route::middleware(['auth', 'admin'])->group(function () {
    Route::get('/admin/users/{id}/edit', [AdminController::class, 'editUser'])->name('admin.users.edit');
    Route::get('/admin/users', [AdminController::class, 'users'])->name('admin.users');
    Route::get('/admin/users/create', [AdminController::class, 'createUser'])->name('admin.users.create');
    Route::post('/admin/users', [AdminController::class, 'storeUser'])->name('admin.users.store');
    Route::get('/admin/companies', [AdminController::class, 'companies'])->name('admin.companies');
    Route::get('/admin/companies/create', [AdminController::class, 'createCompany'])->name('admin.companies.create');
    Route::post('/admin/companies', [AdminController::class, 'storeCompany'])->name('admin.companies.store');
    Route::delete('/admin/users/{id}', [AdminController::class, 'deleteUser'])->name('admin.users.delete');
    Route::put('/admin/users/{id}', [AdminController::class, 'updateUser'])->name('admin.users.update');
    Route::delete('/admin/companies/{id}', [AdminController::class, 'deleteCompany'])->name('admin.companies.delete');
    Route::put('/admin/companies/{id}', [AdminController::class, 'updateCompany'])->name('admin.companies.update');
});
