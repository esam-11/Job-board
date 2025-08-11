@extends('layouts.app')

@section('title', 'Browse Jobs')

@section('content')
<div class="container py-5">
    <!-- Search and Filters -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('jobs.index') }}" method="GET">
                        <div class="row g-3">
                            <div class="col-md-4">
                                <label for="search" class="form-label">Search</label>
                                <input type="text" name="search" id="search" class="form-control"
                                       placeholder="Job title, keywords, or company"
                                       value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <label for="category" class="form-label">Category</label>
                                <select name="category" id="category" class="form-select">
                                    <option value="">All Categories</option>
                                    @foreach($categories as $category)
                                        <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                            {{ $category->name }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-3">
                                <label for="location" class="form-label">Location</label>
                                <input type="text" name="location" id="location" class="form-control"
                                       placeholder="City, state, or remote" value="{{ request('location') }}">
                            </div>
                            <div class="col-md-2">
                                <label for="work_type" class="form-label">Work Type</label>
                                <select name="work_type" id="work_type" class="form-select">
                                    <option value="">All Types</option>
                                    <option value="remote" {{ request('work_type') == 'remote' ? 'selected' : '' }}>Remote</option>
                                    <option value="on-site" {{ request('work_type') == 'on-site' ? 'selected' : '' }}>On-Site</option>
                                    <option value="hybrid" {{ request('work_type') == 'hybrid' ? 'selected' : '' }}>Hybrid</option>
                                </select>
                            </div>
                        </div>
                        <div class="row mt-3">
                            <div class="col-12">
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search me-2"></i>Search Jobs
                                </button>
                                <a href="{{ route('jobs.index') }}" class="btn btn-outline-secondary ms-2">
                                    <i class="fas fa-times me-2"></i>Clear Filters
                                </a>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Results Header -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <h2>Job Listings</h2>
                <p class="text-muted mb-0">{{ $jobs->total() }} jobs found</p>
            </div>
        </div>
    </div>

    <!-- Job Listings -->
    <div class="row">
        @forelse($jobs as $job)
        <div class="col-12 mb-4">
            <div class="card job-card">
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-8">
                            <div class="d-flex justify-content-between align-items-start mb-3">
                                <h4 class="card-title mb-0">
                                    <a href="{{ route('jobs.show', $job->id) }}" class="text-decoration-none">
                                        {{ $job->title }}
                                    </a>
                                </h4>
                                <span class="badge bg-primary">{{ $job->work_type }}</span>
                            </div>

                            <div class="row mb-3">
                                <div class="col-md-6">
                                    <p class="text-muted mb-1">
                                        <i class="fas fa-building me-2"></i>{{ $job->company->name }}
                                    </p>
                                    <p class="text-muted mb-1">
                                        <i class="fas fa-map-marker-alt me-2"></i>{{ $job->location }}
                                    </p>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-tag me-2"></i>{{ $job->category->name }}
                                    </p>
                                </div>
                                <div class="col-md-6">
                                    @if($job->salary_min && $job->salary_max)
                                    <p class="text-success fw-bold mb-1">
                                        <i class="fas fa-dollar-sign me-2"></i>
                                        ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }} {{ $job->salary_period }}
                                    </p>
                                    @endif
                                    <p class="text-muted mb-1">
                                        <i class="fas fa-user me-2"></i>{{ ucfirst($job->experience_level) }} Level
                                    </p>
                                    <p class="text-muted mb-0">
                                        <i class="fas fa-clock me-2"></i>{{ $job->created_at->diffForHumans() }}
                                    </p>
                                </div>
                            </div>

                            <p class="card-text text-muted">
                                {{ Str::limit(strip_tags($job->description), 200) }}
                            </p>
                        </div>

                        <div class="col-md-4">
                            <div class="d-flex flex-column h-100 justify-content-between">
                                <div class="text-end">
                                    <small class="text-muted">
                                        <i class="fas fa-eye me-1"></i>{{ $job->views }} views
                                    </small>
                                    <br>
                                    <small class="text-muted">
                                        <i class="fas fa-users me-1"></i>{{ $job->applications_count }} applications
                                    </small>
                                </div>

                                <div class="mt-3">
                                    <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-primary w-100 mb-2">
                                        <i class="fas fa-eye me-2"></i>View Details
                                    </a>
                                    @auth
                                        @if(auth()->user()->isCandidate())
                                        <a href="{{ route('jobs.show', $job->id) }}#apply" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-paper-plane me-2"></i>Apply Now
                                        </a>
                                        @endif
                                    @else
                                        <a href="{{ route('login') }}" class="btn btn-outline-primary w-100">
                                            <i class="fas fa-sign-in-alt me-2"></i>Login to Apply
                                        </a>
                                    @endauth
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        @empty
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4>No jobs found</h4>
                    <p class="text-muted">Try adjusting your search criteria or browse all available jobs.</p>
                    <a href="{{ route('jobs.index') }}" class="btn btn-primary">
                        <i class="fas fa-list me-2"></i>View All Jobs
                    </a>
                </div>
            </div>
        </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($jobs->hasPages())
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-center">
                {{ $jobs->appends(request()->query())->links() }}
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
