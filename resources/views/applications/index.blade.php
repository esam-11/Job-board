@extends('layouts.app')

@section('title', 'My Applications')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">My Applications</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @if($applications->count() > 0)
                @foreach($applications as $application)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title">{{ $application->jobListing->title }}</h5>
                                <p class="text-muted mb-2">{{ $application->jobListing->company->name }}</p>
                                <p class="text-muted mb-2">{{ $application->jobListing->location }}</p>
                                <p class="mb-0">
                                    <span class="badge bg-{{ $application->status === 'pending' ? 'warning' : ($application->status === 'reviewed' ? 'info' : ($application->status === 'shortlisted' ? 'success' : ($application->status === 'rejected' ? 'danger' : 'primary'))) }}">
                                        {{ ucfirst($application->status) }}
                                    </span>
                                </p>
                            </div>
                            <div class="col-md-4 text-end">
                                <small class="text-muted">Applied {{ $application->created_at->diffForHumans() }}</small>
                                <br>
                                <a href="{{ route('applications.show', $application->id) }}" class="btn btn-outline-primary btn-sm">
                                    View Details
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                @endforeach
                {{ $applications->links() }}
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-file-alt fa-3x text-muted mb-3"></i>
                        <h4>No applications yet</h4>
                        <p class="text-muted">Start applying for jobs to see your applications here.</p>
                        <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                            <i class="fas fa-search me-2"></i>Browse Jobs
                        </a>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
