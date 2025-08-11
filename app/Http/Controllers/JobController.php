<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\JobCategory;
use App\Models\Company;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\JobApplication;

class JobController extends Controller
{

    public function employerApplicationShow($id)
    {
        $user = Auth::user();
        $application = JobApplication::with(['jobListing.company', 'user'])
            ->findOrFail($id);
        if ($application->jobListing->user_id !== $user->id) {
            abort(403);
        }
        return view('employer.application', compact('application'));
    }
    public function index(Request $request)
    {
        $query = JobListing::with(['company', 'category'])
            ->where('status', 'approved');


        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%")
                    ->orWhere('location', 'like', "%{$search}%");
            });
        }


        if ($request->filled('category')) {
            $query->where('category_id', $request->category);
        }

        if ($request->filled('location')) {
            $query->where('location', 'like', "%{$request->location}%");
        }

        // Filter by work type
        if ($request->filled('work_type')) {
            $query->where('work_type', $request->work_type);
        }

        $jobs = $query->latest()->paginate(12);
        $categories = JobCategory::where('is_active', true)->get();

        return view('jobs.index', compact('jobs', 'categories'));
    }

    public function show($id)
    {
        $job = JobListing::with(['company', 'category', 'applications'])
            ->findOrFail($id);


        $job->increment('views');

        return view('jobs.show', compact('job'));
    }

    public function create()
    {


        $categories = JobCategory::where('is_active', true)->get();
        return view('jobs.create', compact('categories'));
    }

    public function store(Request $request)
    {

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'location' => 'required|string|max:255',
            'work_type' => 'required|in:remote,on-site,hybrid',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'category_id' => 'required|exists:job_categories,id',
            'application_deadline' => 'nullable|date|after:today',
        ]);

        // Check if user has a company, if not create a default one
        $user = Auth::user();
        if (!$user->company) {
            $company = Company::create([
                'user_id' => $user->id,
                'name' => $user->name . "'s Company",
                'email' => $user->email,
                'description' => 'Default company profile',
            ]);
        } else {
            $company = $user->company;
        }

        $job = JobListing::create([
            'user_id' => $user->id,
            'company_id' => $company->id,
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'location' => $request->location,
            'work_type' => $request->work_type,
            'experience_level' => $request->experience_level,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'salary_currency' => $request->salary_currency ?? 'USD',
            'salary_period' => $request->salary_period ?? 'yearly',
            'application_deadline' => $request->application_deadline,
            'status' => 'pending',
        ]);

        return redirect()->route('jobs.show', $job->id)
            ->with('success', 'Job posted successfully! It will be reviewed by our team.');
    }

    public function edit($id)
    {


        $job = JobListing::where('user_id', Auth::id())->findOrFail($id);
        $categories = JobCategory::where('is_active', true)->get();

        return view('jobs.edit', compact('job', 'categories'));
    }

    public function update(Request $request, $id)
    {


        $job = JobListing::where('user_id', Auth::id())->findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'required|string',
            'requirements' => 'nullable|string',
            'benefits' => 'nullable|string',
            'location' => 'required|string|max:255',
            'work_type' => 'required|in:remote,on-site,hybrid',
            'experience_level' => 'required|in:entry,mid,senior,executive',
            'salary_min' => 'nullable|numeric|min:0',
            'salary_max' => 'nullable|numeric|min:0|gte:salary_min',
            'category_id' => 'required|exists:job_categories,id',
            'application_deadline' => 'nullable|date|after:today',
        ]);

        $job->update([
            'category_id' => $request->category_id,
            'title' => $request->title,
            'description' => $request->description,
            'requirements' => $request->requirements,
            'benefits' => $request->benefits,
            'location' => $request->location,
            'work_type' => $request->work_type,
            'experience_level' => $request->experience_level,
            'salary_min' => $request->salary_min,
            'salary_max' => $request->salary_max,
            'salary_currency' => $request->salary_currency ?? 'USD',
            'salary_period' => $request->salary_period ?? 'yearly',
            'application_deadline' => $request->application_deadline,
            'status' => 'pending', // Reset to pending for admin review
        ]);

        return redirect()->route('jobs.show', $job->id)
            ->with('success', 'Job updated successfully! It will be reviewed again.');
    }

    public function destroy($id)
    {

        $job = JobListing::where('user_id', Auth::id())->findOrFail($id);
        $job->delete();

        return redirect()->route('jobs.index')
            ->with('success', 'Job deleted successfully!');
    }
    public function employerJobsWithApplications()
    {
        $user = Auth::user();
        $jobs = JobListing::with(['applications.user'])
            ->where('user_id', $user->id)
            ->latest()
            ->get();
        return view('employer.jobs', compact('jobs'));
    }
    public function acceptApplication($id)
    {
        $user = Auth::user();
        $application = JobApplication::with('jobListing')->findOrFail($id);
        if ($application->jobListing->user_id !== $user->id) {
            abort(403);
        }
        $application->status = 'hired';
        $application->save();
        return redirect()->back()->with('success', 'تم قبول الطلب بنجاح');
    }


    public function rejectApplication($id)
    {
        $user = Auth::user();
        $application = JobApplication::with('jobListing')->findOrFail($id);
        if ($application->jobListing->user_id !== $user->id) {
            abort(403);
        }
        $application->status = 'rejected';
        $application->save();
        return redirect()->back()->with('success', 'تم رفض الطلب بنجاح');
    }
}
