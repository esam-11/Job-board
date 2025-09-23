@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        Application Details
                    </div>
                    <div class="card-body">
                        @if(isset($application))
                            <h5>Job: {{ $application->jobListing->title ?? '-' }}</h5>
                            <p><strong>Company:</strong> {{ $application->jobListing->company->name ?? '-' }}</p>
                            <p><strong>Application Date:</strong> {{ $application->created_at->format('Y-m-d') }}</p>
                            <p><strong>Email:</strong> {{ $application->contact_email }}</p>
                            <p><strong>Phone:</strong> {{ $application->contact_phone ?? '-' }}</p>
                            <p><strong>Cover Letter:</strong><br>{{ $application->cover_letter ?? '-' }}</p>
                            @if($application->resume)
                                <p><strong>Resume:</strong> <a href="{{ asset('storage/' . $application->resume) }}"
                                        target="_blank">Download</a></p>
                            @endif
                        @else
                            <div class="alert alert-danger">No data found for this application.</div>
                        @endif
                        <a href="{{ route('applications.index') }}" class="btn btn-secondary mt-3">Back</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
