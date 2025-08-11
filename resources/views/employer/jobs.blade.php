@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-10">
                <div class="card mt-4">
                    <div class="card-header bg-primary text-white">
                        الوظائف الخاصة بك
                    </div>
                    <div class="card-body">
                        @if(isset($jobs) && count($jobs))
                            @foreach($jobs as $job)
                                <div class="mb-4 p-3 border rounded shadow-sm">
                                    <h5 class="mb-1">{{ $job->title }}</h5>
                                    <p class="mb-1"><strong>الشركة:</strong> {{ $job->company->name ?? '-' }}</p>
                                    <p class="mb-1"><strong>تاريخ النشر:</strong> {{ $job->created_at->format('Y-m-d') }}</p>
                                    <p class="mb-1"><strong>حالة الوظيفة:</strong>
                                        @if($job->status == 'approved')
                                            <span class="badge bg-success">مقبولة</span>
                                        @elseif($job->status == 'pending')
                                            <span class="badge bg-warning text-dark">معلقة</span>
                                        @else
                                            <span class="badge bg-danger">مرفوضة</span>
                                        @endif
                                    </p>
                                    <p class="mb-1"><strong>عدد المتقدمين:</strong> {{ $job->applications->count() }}</p>
                                    <button class="btn btn-info me-2" type="button" data-bs-toggle="collapse"
                                        data-bs-target="#applications-{{ $job->id }}" aria-expanded="false"
                                        aria-controls="applications-{{ $job->id }}">
                                        عرض المتقدمين
                                    </button>
                                    <a href="{{ route('jobs.edit', $job->id) }}" class="btn btn-warning me-2">تعديل</a>
                                    <form action="{{ route('jobs.destroy', $job->id) }}" method="POST" style="display:inline-block;"
                                        onsubmit="return confirm('هل أنت متأكد من حذف الوظيفة؟');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger">حذف</button>
                                    </form>
                                    <div class="collapse mt-3" id="applications-{{ $job->id }}">
                                        @if($job->applications->count())
                                            <ul class="list-group">
                                                @foreach($job->applications as $app)
                                                    <li class="list-group-item">
                                                        <strong>الاسم:</strong> {{ $app->user->name ?? '-' }}<br>
                                                        <strong>البريد:</strong> {{ $app->contact_email }}
                                                        <button class="btn btn-sm btn-outline-secondary ms-2"
                                                            onclick="navigator.clipboard.writeText('{{ $app->contact_email }}')">نسخ
                                                            البريد</button><br>
                                                        <strong>تاريخ التقديم:</strong> {{ $app->created_at->format('Y-m-d') }}<br>
                                                        <strong>حالة الطلب:</strong>
                                                        @if(isset($app->status))
                                                            @if($app->status == 'accepted')
                                                                <span class="badge bg-success">مقبول</span>
                                                            @elseif($app->status == 'rejected')
                                                                <span class="badge bg-danger">مرفوض</span>
                                                            @else
                                                                <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                                            @endif
                                                        @else
                                                            <span class="badge bg-secondary">غير محدد</span>
                                                        @endif<br>
                                                        <a href="{{ route('employer.application.show', $app->id) }}"
                                                            class="btn btn-sm btn-outline-primary mt-2">عرض التفاصيل</a>
                                                    </li>
                                                @endforeach
                                            </ul>
                                        @else
                                            <div class="alert alert-warning">لا يوجد متقدمين لهذه الوظيفة.</div>
                                        @endif
                                    </div>
                                </div>
                            @endforeach
                        @else
                            <div class="alert alert-info">لا يوجد وظائف خاصة بك حالياً.</div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection