@extends('layouts.app')

@section('title', 'Admin Dashboard')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Admin Dashboard</h1>
            </div>
        </div>

        <!-- Stats Cards -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card bg-primary text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Users</h5>
                        <h2 class="mb-0">{{ $stats['total_users'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-success text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Jobs</h5>
                        <h2 class="mb-0">{{ $stats['total_jobs'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-warning text-white">
                    <div class="card-body">
                        <h5 class="card-title">Pending Jobs</h5>
                        <h2 class="mb-0">{{ $stats['pending_jobs'] }}</h2>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card bg-info text-white">
                    <div class="card-body">
                        <h5 class="card-title">Total Companies</h5>
                        <h2 class="mb-0">{{ $stats['total_companies'] }}</h2>
                    </div>
                </div>
            </div>
        </div>

        <!-- Quick Links -->
        <div class="row mb-4">
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-users fa-lg text-primary"></i></h5>
                        <p class="card-text">المستخدمين</p>
                        <a href="{{ route('admin.users') }}" class="btn btn-outline-primary btn-sm">عرض وتعديل
                            المستخدمين</a>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="card text-center shadow-sm">
                    <div class="card-body">
                        <h5 class="card-title"><i class="fas fa-building fa-lg text-success"></i></h5>
                        <p class="card-text">الشركات</p>
                        <a href="{{ route('admin.companies') }}" class="btn btn-outline-success btn-sm">عرض وتعديل
                            الشركات</a>
                    </div>
                </div>
            </div>
        </div>

        <!-- Pending Jobs -->
        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">Pending Job Approvals</h5>
                    </div>
                    <div class="card-body">
                        @if($pendingJobs->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Job Title</th>
                                            <th>Company</th>
                                            <th>Posted By</th>
                                            <th>Date</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($pendingJobs as $job)
                                            <tr>
                                                <td>{{ $job->title }}</td>
                                                <td>{{ $job->company->name }}</td>
                                                <td>{{ $job->user->name }}</td>
                                                <td>{{ $job->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <form action="{{ route('admin.approve-job', $job->id) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-success btn-sm">
                                                            <i class="fas fa-check"></i> Approve
                                                        </button>
                                                    </form>
                                                    <form action="{{ route('admin.reject-job', $job->id) }}" method="POST"
                                                        class="d-inline">
                                                        @csrf
                                                        <button type="submit" class="btn btn-danger btn-sm">
                                                            <i class="fas fa-times"></i> Reject
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{ $pendingJobs->links() }}
                        @else
                            <p class="text-muted">No pending jobs to approve.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection