@extends('layouts.app')

@section('title', $job->title)

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <div class="card mb-4">
                <div class="card-body">
                    <h1 class="card-title mb-3">{{ $job->title }}</h1>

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
                        <div class="col-md-6 text-end">
                            <span class="badge bg-primary fs-6">{{ $job->work_type }}</span>
                        </div>
                    </div>

                    <div class="mb-4">
                        <h5>وصف الوظيفة</h5>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($job->description)) !!}
                        </div>
                    </div>

                    @if($job->requirements)
                    <div class="mb-4">
                        <h5>المتطلبات</h5>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($job->requirements)) !!}
                        </div>
                    </div>
                    @endif

                    @if($job->benefits)
                    <div class="mb-4">
                        <h5>المزايا</h5>
                        <div class="border rounded p-3 bg-light">
                            {!! nl2br(e($job->benefits)) !!}
                        </div>
                    </div>
                    @endif
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <div class="card">
                <div class="card-body">
                    <h5 class="card-title">التقديم على الوظيفة</h5>

                    @auth
                        @if(auth()->user()->isCandidate())
                        <form action="{{ route('applications.store', $job->id) }}" method="POST" enctype="multipart/form-data">
                            @csrf

                            <div class="mb-3">
                                <label for="contact_email" class="form-label">البريد الإلكتروني *</label>
                                <input type="email" name="contact_email" class="form-control"
                                       value="{{ auth()->user()->email }}" required>
                            </div>

                            <div class="mb-3">
                                <label for="cover_letter" class="form-label">خطاب التقديم</label>
                                <textarea name="cover_letter" class="form-control" rows="4"
                                          placeholder="اكتب خطاب التقديم هنا..."></textarea>
                            </div>

                            <div class="mb-3">
                                <label for="resume" class="form-label">السيرة الذاتية</label>
                                <input type="file" name="resume" class="form-control" accept=".pdf,.doc,.docx">
                                <small class="text-muted">PDF, DOC, أو DOCX (الحد الأقصى 2MB)</small>
                            </div>

                            <button type="submit" class="btn btn-primary w-100">
                                <i class="fas fa-paper-plane me-2"></i>تقديم الطلب
                            </button>
                        </form>
                        @else
                        <p class="text-muted">هذه الوظيفة متاحة للمتقدمين فقط.</p>
                        @endif
                    @else
                    <div class="text-center">
                        <p class="text-muted">يجب تسجيل الدخول للتقديم على هذه الوظيفة.</p>
                        <a href="{{ route('login') }}" class="btn btn-primary">
                            <i class="fas fa-sign-in-alt me-2"></i>تسجيل الدخول
                        </a>
                    </div>
                    @endauth
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
