@extends('layouts.app')

@section('title', 'Home')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">Find Your Dream Job</h1>
                <p class="lead mb-4">Discover thousands of job opportunities with all the information you need. Its your future.</p>
                <div class="d-flex gap-3">
                    <a href="{{ route('jobs.index') }}" class="btn btn-light btn-lg">
                        <i class="fas fa-search me-2"></i>Browse Jobs
                    </a>
                    @guest
                        <a href="{{ route('register') }}" class="btn btn-outline-light btn-lg">
                            <i class="fas fa-user-plus me-2"></i>Get Started
                        </a>
                    @endguest
                </div>
            </div>
            <div class="col-lg-6">
                <img src="https://images.unsplash.com/photo-1521737711867-e3b97375f902?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=1000&q=80"
                     alt="Job Search" class="img-fluid rounded-3 shadow">
            </div>
        </div>
    </div>
</section>

<!-- Search Section -->
<section class="py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-lg-8">
                <form action="{{ route('jobs.index') }}" method="GET" class="search-box">
                    <div class="row g-3">
                        <div class="col-md-4">
                            <input type="text" name="search" class="form-control search-input"
                                   placeholder="Job title, keywords, or company"
                                   value="{{ request('search') }}">
                        </div>
                        <div class="col-md-3">
                            <select name="category" class="form-select">
                                <option value="">All Categories</option>
                                @foreach(\App\Models\JobCategory::where('is_active', true)->get() as $category)
                                    <option value="{{ $category->id }}" {{ request('category') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <input type="text" name="location" class="form-control"
                                   placeholder="Location" value="{{ request('location') }}">
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-search"></i>
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>

<!-- Featured Jobs Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">Featured Jobs</h2>
            </div>
        </div>
        <div class="row">
            @foreach(\App\Models\JobListing::with(['company', 'category'])->where('status', 'approved')->latest()->take(6)->get() as $job)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card job-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between align-items-start mb-3">
                            <h5 class="card-title mb-0">{{ $job->title }}</h5>
                            <span class="badge bg-primary">{{ $job->work_type }}</span>
                        </div>
                        <p class="text-muted mb-2">
                            <i class="fas fa-building me-2"></i>{{ $job->company->name }}
                        </p>
                        <p class="text-muted mb-2">
                            <i class="fas fa-map-marker-alt me-2"></i>{{ $job->location }}
                        </p>
                        <p class="text-muted mb-3">
                            <i class="fas fa-tag me-2"></i>{{ $job->category->name }}
                        </p>
                        @if($job->salary_min && $job->salary_max)
                        <p class="text-success fw-bold mb-3">
                            ${{ number_format($job->salary_min) }} - ${{ number_format($job->salary_max) }} {{ $job->salary_period }}
                        </p>
                        @endif
                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <i class="fas fa-clock me-1"></i>{{ $job->created_at->diffForHumans() }}
                            </small>
                            <a href="{{ route('jobs.show', $job->id) }}" class="btn btn-outline-primary btn-sm">
                                View Details
                            </a>
                        </div>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('jobs.index') }}" class="btn btn-primary btn-lg">
                View All Jobs
            </a>
        </div>
    </div>
</section>

<!-- Categories Section -->
<section class="py-5">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">Popular Categories</h2>
            </div>
        </div>
        <div class="row">
            @foreach(\App\Models\JobCategory::where('is_active', true)->take(8)->get() as $category)
            <div class="col-lg-3 col-md-4 col-sm-6 mb-4">
                <div class="card text-center h-100">
                    <div class="card-body">
                        <i class="fas fa-briefcase fa-2x text-primary mb-3"></i>
                        <h5 class="card-title">{{ $category->name }}</h5>
                        <p class="card-text text-muted">{{ $category->description }}</p>
                        <a href="{{ route('jobs.index', ['category' => $category->id]) }}"
                           class="btn btn-outline-primary btn-sm">
                            Browse Jobs
                        </a>
                    </div>
                </div>
            </div>
            @endforeach
        </div>
    </div>
</section>

<!-- How It Works Section -->
<section class="py-5 bg-white">
    <div class="container">
        <div class="row">
            <div class="col-12">
                <h2 class="text-center mb-5">How It Works</h2>
            </div>
        </div>
        <div class="row">
            <div class="col-lg-4 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 80px; height: 80px;">
                    <i class="fas fa-search fa-2x"></i>
                </div>
                <h5>Search Jobs</h5>
                <p class="text-muted">Browse through thousands of job listings and find the perfect match for your skills and experience.</p>
            </div>
            <div class="col-lg-4 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 80px; height: 80px;">
                    <i class="fas fa-paper-plane fa-2x"></i>
                </div>
                <h5>Apply Easily</h5>
                <p class="text-muted">Submit your application with just a few clicks. Upload your resume and cover letter.</p>
            </div>
            <div class="col-lg-4 text-center mb-4">
                <div class="bg-primary text-white rounded-circle d-inline-flex align-items-center justify-content-center mb-3"
                     style="width: 80px; height: 80px;">
                    <i class="fas fa-handshake fa-2x"></i>
                </div>
                <h5>Get Hired</h5>
                <p class="text-muted">Connect with employers, attend interviews, and land your dream job.</p>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-5 bg-primary text-white">
    <div class="container text-center">
        <h2 class="mb-4">Ready to Start Your Career?</h2>
        <p class="lead mb-4">Join thousands of job seekers and employers who trust our platform.</p>
        <div class="d-flex justify-content-center gap-3">
            @guest
                <a href="{{ route('register') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-user-plus me-2"></i>Sign Up Now
                </a>
                <a href="{{ route('login') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-sign-in-alt me-2"></i>Login
                </a>
            @else
                <a href="{{ route('jobs.index') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-search me-2"></i>Browse Jobs
                </a>
                @if(auth()->user()->isEmployer())
                    <a href="{{ route('jobs.create') }}" class="btn btn-outline-light btn-lg">
                        <i class="fas fa-plus me-2"></i>Post a Job
                    </a>
                @endif
            @endguest
        </div>
    </div>
</section>
@endsection
