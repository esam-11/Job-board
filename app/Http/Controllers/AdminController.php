<?php

namespace App\Http\Controllers;

use App\Models\JobListing;
use App\Models\User;
use App\Models\Company;
use App\Models\Message;
use Illuminate\Support\Facades\Auth;
use Illuminate\Http\Request;

class AdminController extends Controller
{
    public function dashboard()
    {
        $stats = [
            'total_users' => User::count(),
            'total_jobs' => JobListing::count(),
            'pending_jobs' => JobListing::where('status', 'pending')->count(),
            'total_companies' => Company::count(),
        ];

        $pendingJobs = JobListing::with(['user', 'company', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(10);

        return view('admin.dashboard', compact('stats', 'pendingJobs'));
    }

    public function pendingJobs()
    {
        $jobs = JobListing::with(['user', 'company', 'category'])
            ->where('status', 'pending')
            ->latest()
            ->paginate(20);

        return view('admin.pending-jobs', compact('jobs'));
    }

    public function approveJob($id)
    {
        $job = JobListing::findOrFail($id);
        $job->update(['status' => 'approved']);

        $candidates = User::where('role', 'candidate')->get();
        foreach ($candidates as $candidate) {
            Message::create([
                'sender_id' => Auth::id(),
                'receiver_id' => $candidate->id,
                'message' => 'تمت الموافقة على وظيفة جديدة: ' . $job->title . ' في شركة ' . ($job->company->name ?? '-') . '. يمكنك التقديم الآن! <a href="' . route('jobs.show', $job->id) . '" class="btn btn-primary btn-sm" style="margin-right:5px;">عرض تفاصيل الوظيفة</a>',
            ]);
        }

        return redirect()->back()->with('success', 'Job approved successfully! وتم إرسال إشعار لكل المرشحين.');
    }

    public function rejectJob($id)
    {
        $job = JobListing::findOrFail($id);
        $job->update(['status' => 'rejected']);

        return redirect()->back()->with('success', 'Job rejected successfully!');
    }

    public function users()
    {
        $users = User::with('company')->latest()->paginate(20);
        return view('admin.users', compact('users'));
    }

    public function companies()
    {
        $companies = Company::with('user')->latest()->paginate(20);
        return view('admin.companies', compact('companies'));
    }




    public function deleteUser($id)
    {
        $user = User::findOrFail($id);
        $user->delete();
        return redirect()->back()->with('success', 'User deleted successfully!');
    }

    public function updateUser(Request $request, $id)
    {
        $user = User::findOrFail($id);
        $user->update($request->only(['name', 'email', 'role']));
        return redirect()->back()->with('success', 'User updated successfully!');
    }

    public function deleteCompany($id)
    {
        $company = Company::findOrFail($id);
        $company->delete();
        return redirect()->back()->with('success', 'Company deleted successfully!');
    }

    public function updateCompany(Request $request, $id)
    {
        $company = Company::findOrFail($id);
        $company->update($request->only(['name', 'email', 'description']));
        return redirect()->back()->with('success', 'Company updated successfully!');
    }
    public function createUser()
    {
        return view('admin.create-user');
    }

    public function storeUser(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:users,email',
            'password' => 'required|string|min:6',
            'role' => 'required|in:admin,employer,candidate',
        ]);
        User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => bcrypt($request->password),
            'role' => $request->role,
        ]);
        return redirect()->route('admin.users')->with('success', 'User created successfully!');
    }
    public function createCompany()
    {
        return view('admin.create-company');
    }

    public function storeCompany(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:companies,email',
            'description' => 'nullable|string',
            'user_id' => 'nullable|exists:users,id',
        ]);
        Company::create([
            'name' => $request->name,
            'email' => $request->email,
            'description' => $request->description,
            'user_id' => $request->user_id,
        ]);
        return redirect()->route('admin.companies')->with('success', 'Company created successfully!');
    }
    public function editUser($id)
    {
        $user = User::findOrFail($id);
        return view('admin.edit-user', compact('user'));
    }
}
