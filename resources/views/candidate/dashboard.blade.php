@extends('layouts.app')

@section('title', 'Candidate Dashboard')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Candidate Dashboard</h1>
            <p class="text-muted">Welcome back, {{ auth()->user()->name }}!</p>
        </div>
    </div>

    <!-- Quick Stats -->
    <div class="row mb-4">
        <div class="col-md-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <h5 class="card-title">My Applications</h5>
                    <h2 class="mb-0">{{ auth()->user()->applications->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <h5 class="card-title">Shortlisted</h5>
                    <h2 class="mb-0">{{ auth()->user()->applications->where('status', 'shortlisted')->count() }}</h2>
                </div>
            </div>
        </div>
        <div class="col-md-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <h5 class="card-title">Messages</h5>
                    <h2 class="mb-0">{{ auth()->user()->receivedMessages->count() }}</h2>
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
                        <div class="col-md-4">
                            <a href="{{ route('jobs.index') }}" class="btn btn-primary w-100 mb-3">
                                <i class="fas fa-search me-2"></i>Browse Jobs
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('applications.index') }}" class="btn btn-outline-primary w-100 mb-3">
                                <i class="fas fa-file-alt me-2"></i>My Applications
                            </a>
                        </div>
                        <div class="col-md-4">
                            <a href="{{ route('messages.index') }}" class="btn btn-outline-info w-100 mb-3">
                                <i class="fas fa-comments me-2"></i>Messages
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Recent Applications -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">My Recent Applications</h5>
                </div>
                <div class="card-body">
                    @if(auth()->user()->applications->count() > 0)
                        <div class="table-responsive">
                            <table class="table">
                                <thead>
                                    <tr>
                                        <th>Job Title</th>
                                        <th>Company</th>
                                        <th>Status</th>
                                        <th>Applied</th>
                                        <th>Actions</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach(auth()->user()->applications->take(5) as $application)
                                    <tr>
                                        <td>{{ $application->jobListing->title }}</td>
                                        <td>{{ $application->jobListing->company->name }}</td>
                                        <td>
                                            <span class="badge bg-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'reviewed' ? 'info' : ($application->status === 'shortlisted' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'primary'))) }}">
                                                {{ ucfirst($application->status) }}
                                            </span>
                                        </td>
                                        <td>{{ $application->created_at->format('M d, Y') }}</td>
                                        <td>
                                            <a href="{{ route('applications.show', $application->id) }}" class="btn btn-sm btn-outline-primary">
                                                <i class="fas fa-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <p class="text-muted">No applications yet. <a href="{{ route('jobs.index') }}">Start applying for jobs!</a></p>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
