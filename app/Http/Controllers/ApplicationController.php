<?php

namespace App\Http\Controllers;

use App\Models\JobApplication;
use App\Models\JobListing;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class ApplicationController extends Controller
{
    public function store(Request $request, $jobId)
    {
        $job = JobListing::findOrFail($jobId);

        $request->validate([
            'cover_letter' => 'nullable|string|max:2000',
            'resume' => 'nullable|file|mimes:pdf,doc,docx|max:2048',
            'contact_email' => 'required|email',
            'contact_phone' => 'nullable|string|max:20',
        ]);

        $data = [
            'user_id' => auth()->id(),
            'job_listing_id' => $jobId,
            'cover_letter' => $request->cover_letter,
            'contact_email' => $request->contact_email,
            'contact_phone' => $request->contact_phone,
        ];

       
        if ($request->hasFile('resume')) {
            $resumePath = $request->file('resume')->store('resumes', 'public');
            $data['resume'] = $resumePath;
        }

        JobApplication::create($data);

        
        $job->increment('applications_count');

        return redirect()->route('jobs.show', $jobId)
            ->with('success', 'Application submitted successfully!');
    }

    public function index()
    {
        $applications = JobApplication::with(['jobListing', 'jobListing.company'])
            ->where('user_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('applications.index', compact('applications'));
    }

    public function show($id)
    {
        $application = JobApplication::with(['jobListing', 'jobListing.company'])
            ->where('user_id', auth()->id())
            ->findOrFail($id);

        return view('applications.show', compact('application'));
    }

    public function destroy($id)
    {
        $application = JobApplication::where('user_id', auth()->id())
            ->findOrFail($id);

        // Delete resume file if exists
        if ($application->resume) {
            Storage::disk('public')->delete($application->resume);
        }

        $application->delete();

        return redirect()->route('applications.index')
            ->with('success', 'Application cancelled successfully!');
    }

    // Employer methods
    public function employerApplications($jobId)
    {
        $job = JobListing::where('user_id', auth()->id())->findOrFail($jobId);
        $applications = JobApplication::with('user')
            ->where('job_listing_id', $jobId)
            ->latest()
            ->paginate(20);

        return view('employer.applications', compact('job', 'applications'));
    }

    public function updateStatus(Request $request, $id)
    {
        $application = JobApplication::whereHas('jobListing', function ($query) {
            $query->where('user_id', auth()->id());
        })->findOrFail($id);

        $request->validate([
            'status' => 'required|in:pending,reviewed,shortlisted,rejected,hired',
            'employer_notes' => 'nullable|string',
        ]);

        $application->update([
            'status' => $request->status,
            'employer_notes' => $request->employer_notes,
            'reviewed_at' => now(),
        ]);

        return redirect()->back()->with('success', 'Application status updated successfully!');
    }
}
