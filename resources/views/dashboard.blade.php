@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="mb-4">Welcome, {{ auth()->user()->name }}!</h1>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body text-center">
                    <i class="fas fa-spinner fa-3x text-primary mb-3"></i>
                    <h4>Redirecting to your dashboard...</h4>
                    <p class="text-muted">Please wait while we redirect you to the appropriate dashboard.</p>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    // Redirect based on user role
    window.onload = function() {
        @if(auth()->user()->isAdmin())
            window.location.href = "{{ route('admin.dashboard') }}";
        @elseif(auth()->user()->isEmployer())
            window.location.href = "{{ route('employer.dashboard') }}";
        @else
            window.location.href = "{{ route('candidate.dashboard') }}";
        @endif
    };
</script>
@endsection
