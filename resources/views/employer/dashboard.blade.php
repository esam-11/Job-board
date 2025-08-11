@extends('layouts.app')

@section('title', 'Employer Dashboard')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Employer Dashboard</h1>
                <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
            </div>
        </div>

        <!-- Quick Stats -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">My Jobs</h5>
                        <h2 class="mb-0">{{ auth()->user()->jobListings->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Active Jobs</h5>
                        <h2 class="mb-0">{{ auth()->user()->jobListings->where('status', 'approved')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title">Pending Jobs</h5>
                        <h2 class="mb-0">{{ auth()->user()->jobListings->where('status', 'pending')->count() }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Applications</h5>
                        <h2 class="mb-0">{{ auth()->user()->jobListings->sum('applications_count') }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Actions -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Quick Actions</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3">
                                <a href="{{ route('jobs.create') }}" class="btn btn-primary w-100 mb-3">
                                    <i class="fas fa-plus me-2"></i>Post New Job
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('jobs.index') }}" class="btn btn-outline-primary w-100 mb-3">
                                    <i class="fas fa-search me-2"></i>Browse All Jobs
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('messages.index') }}" class="btn btn-outline-info w-100 mb-3">
                                    <i class="fas fa-comments me-2"></i>View Messages
                                </a>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('employer.dashboard') }}" class="btn btn-outline-warning w-100 mb-3">
                                    <i class="fas fa-users me-2"></i>عرض الوظائف والمتقدمين
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recent Job Listings -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">My Recent Job Listings</h5>
                    </div>
                    <div class="card-body">
                        @if(auth()->user()->jobListings->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Job Title</th>
                                            <th>Status</th>
                                            <th>Applications</th>
                                            <th>Posted</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach(auth()->user()->jobListings->take(5) as $job)
                                            <tr>
                                                <td>{{ $job->title }}</td>
                                                <td>
                                                    <span
                                                        class="badge bg-{{ $job->status === 'approved' ? 'success' : ($job->status === 'pending' ? 'warning' : 'danger') }}">
                                                        {{ ucfirst($job->status) }}
                                                    </span>
                                                </td>
                                                <td>{{ $job->applications_count }}</td>
                                                <td>{{ $job->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('jobs.show', $job->id) }}"
                                                        class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('jobs.edit', $job->id) }}"
                                                        class="btn btn-sm btn-outline-secondary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                        @else
                            <p class="text-muted">No job listings yet. <a href="{{ route('jobs.create') }}">Post your first
                                    job!</a></p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection