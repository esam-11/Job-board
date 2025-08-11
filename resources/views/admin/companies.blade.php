@extends('layouts.app')

@section('title', 'Companies Management')

@section('content')
    <div class="container py-5">
        <div class="row">
            <div class="col-12">
                <h1 class="mb-4">Companies Management</h1>
            </div>
        </div>

        <div class="row">
            <div class="col-12">
                <div class="card">
                    <div class="card-body">
                        <div class="mb-3 text-end">
                            <a href="{{ route('admin.companies.create') }}" class="btn btn-success">
                                <i class="fas fa-building me-1"></i> إضافة شركة جديدة
                            </a>
                        </div>

                        @if($companies->count() > 0)
                            <div class="table-responsive">
                                <table class="table">
                                    <thead>
                                        <tr>
                                            <th>Company Name</th>
                                            <th>Owner</th>
                                            <th>Industry</th>
                                            <th>Location</th>
                                            <th>Status</th>
                                            <th>Created</th>
                                            <th>Actions</th>
                                        </tr>
                                    </thead>
                                    <tbody>
                                        @foreach($companies as $company)
                                            <tr>
                                                <td>{{ $company->name }}</td>
                                                <td>{{ $company->user->name }}</td>
                                                <td>{{ $company->industry ?? 'N/A' }}</td>
                                                <td>{{ $company->city }}, {{ $company->state }}</td>
                                                <td>
                                                    <span class="badge bg-{{ $company->is_verified ? 'success' : 'warning' }}">
                                                        {{ $company->is_verified ? 'Verified' : 'Pending' }}
                                                    </span>
                                                </td>
                                                <td>{{ $company->created_at->format('M d, Y') }}</td>
                                                <td>
                                                    <a href="{{ route('admin.companies.update', $company->id) }}"
                                                        class="btn btn-sm btn-warning">تعديل</a>
                                                    <form action="{{ route('admin.companies.delete', $company->id) }}" method="POST"
                                                        style="display:inline-block;"
                                                        onsubmit="return confirm('هل أنت متأكد من حذف الشركة؟');">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger">حذف</button>
                                                    </form>
                                                </td>
                                            </tr>
                                        @endforeach
                                    </tbody>
                                </table>
                            </div>
                            {{ $companies->links() }}
                        @else
                            <p class="text-muted">No companies found.</p>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection