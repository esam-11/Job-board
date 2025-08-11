@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card mt-4">
                    <div class="card-header bg-info text-white">
                        تفاصيل الطلب الوظيفي
                    </div>
                    <div class="card-body">
                        @if(isset($application))
                            <h5>الوظيفة: {{ $application->jobListing->title ?? '-' }}</h5>
                            <p><strong>الشركة:</strong> {{ $application->jobListing->company->name ?? '-' }}</p>
                            <p><strong>تاريخ التقديم:</strong> {{ $application->created_at->format('Y-m-d') }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ $application->contact_email }}</p>
                            <p><strong>رقم الهاتف:</strong> {{ $application->contact_phone ?? '-' }}</p>
                            <p><strong>الرسالة التعريفية:</strong><br>{{ $application->cover_letter ?? '-' }}</p>
                            @if($application->resume)
                                <p><strong>السيرة الذاتية:</strong> <a href="{{ asset('storage/' . $application->resume) }}"
                                        target="_blank">تحميل</a></p>
                            @endif
                        @else
                            <div class="alert alert-danger">لا يوجد بيانات لهذا الطلب.</div>
                        @endif
                        <a href="{{ route('applications.index') }}" class="btn btn-secondary mt-3">رجوع</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection