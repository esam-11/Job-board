@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        Application Details
                    </div>
                    <div class="card-body">
                        @if(isset($application))
                            <h5>Job: {{ $application->jobListing->title ?? '-' }}</h5>
                            <p><strong>Company:</strong> {{ $application->jobListing->company->name ?? '-' }}</p>
                            <p><strong>Applicant Name:</strong> {{ $application->user->name ?? '-' }}</p>
                            <p><strong>Email:</strong> {{ $application->contact_email }}</p>
                            <p><strong>Phone:</strong> {{ $application->contact_phone ?? '-' }}</p>
                            <p><strong>Applied On:</strong> {{ $application->created_at->format('Y-m-d') }}</p>
                            <p><strong>Cover Letter:</strong><br>{{ $application->cover_letter ?? '-' }}</p>
                            @if($application->resume)
                                <p><strong>Resume:</strong> 
                                    <a href="{{ asset('storage/' . $application->resume) }}" target="_blank">Download</a>
                                </p>
                            @endif
                            <p><strong>Application Status:</strong>
                                @if(isset($application->status))
                                    @if($application->status == 'hired')
                                        <span class="badge bg-success">Accepted</span>
                                    @elseif($application->status == 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Under Review</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">Not Specified</span>
                                @endif
                            </p>
                        @else
                            <div class="alert alert-danger">No data found for this application.</div>
                        @endif
                        <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">Back</a>
                        <a href="{{ route('messages.send-to-candidate', $application->id) }}" 
                           class="btn btn-info mt-3 ms-2">Send Message to Candidate</a>
                        @if(isset($application) && $application->status !== 'hired' && $application->status !== 'rejected')
                            <form action="{{ route('employer.application.accept', $application->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success mt-3"
                                    onclick="return confirm('Are you sure you want to accept this application?');">
                                    Accept Application
                                </button>
                            </form>
                            <form action="{{ route('employer.application.reject', $application->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-danger mt-3"
                                    onclick="return confirm('Are you sure you want to reject this application?');">
                                    Reject Application
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
