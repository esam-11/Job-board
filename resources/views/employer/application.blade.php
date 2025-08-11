@extends('layouts.app')

@section('content')
    <div class="container py-4">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card">
                    <div class="card-header bg-primary text-white">
                        تفاصيل طلب التقديم
                    </div>
                    <div class="card-body">
                        @if(isset($application))
                            <h5>الوظيفة: {{ $application->jobListing->title ?? '-' }}</h5>
                            <p><strong>الشركة:</strong> {{ $application->jobListing->company->name ?? '-' }}</p>
                            <p><strong>اسم المتقدم:</strong> {{ $application->user->name ?? '-' }}</p>
                            <p><strong>البريد الإلكتروني:</strong> {{ $application->contact_email }}</p>
                            <p><strong>رقم الهاتف:</strong> {{ $application->contact_phone ?? '-' }}</p>
                            <p><strong>تاريخ التقديم:</strong> {{ $application->created_at->format('Y-m-d') }}</p>
                            <p><strong>الرسالة التعريفية:</strong><br>{{ $application->cover_letter ?? '-' }}</p>
                            @if($application->resume)
                                <p><strong>السيرة الذاتية:</strong> <a href="{{ asset('storage/' . $application->resume) }}"
                                        target="_blank">تحميل</a></p>
                            @endif
                            <p><strong>حالة الطلب:</strong>
                                @if(isset($application->status))
                                    @if($application->status == 'hired')
                                        <span class="badge bg-success">مقبول</span>
                                    @elseif($application->status == 'rejected')
                                        <span class="badge bg-danger">مرفوض</span>
                                    @else
                                        <span class="badge bg-warning text-dark">قيد المراجعة</span>
                                    @endif
                                @else
                                    <span class="badge bg-secondary">غير محدد</span>
                                @endif
                            </p>
                        @else
                            <div class="alert alert-danger">لا يوجد بيانات لهذا الطلب.</div>
                        @endif
                        <a href="{{ url()->previous() }}" class="btn btn-secondary mt-3">رجوع</a>
                        <a href="{{ route('messages.send-to-candidate', $application->id) }}"
                            class="btn btn-info mt-3 ms-2">إرسال رسالة للمرشح</a>
                        @if(isset($application) && $application->status !== 'hired' && $application->status !== 'rejected')
                            <form action="{{ route('employer.application.accept', $application->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-success mt-3"
                                    onclick="return confirm('هل أنت متأكد من قبول الطلب؟');">قبول الطلب</button>
                            </form>
                            <form action="{{ route('employer.application.reject', $application->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                <button type="submit" class="btn btn-danger mt-3"
                                    onclick="return confirm('هل أنت متأكد من رفض الطلب؟');">رفض الطلب</button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection