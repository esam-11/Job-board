@extends('layouts.app')

@section('title', 'إنشاء وظيفة جديدة')

@section('content')
<div class="container py-5">
    <div class="row justify-content-center">
        <div class="col-lg-8">
            <div class="card">
                <div class="card-header">
                    <h4 class="mb-0">إنشاء وظيفة جديدة</h4>
                </div>
                <div class="card-body">
                    <form action="{{ route('jobs.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">عنوان الوظيفة *</label>
                            <input type="text" class="form-control @error('title') is-invalid @enderror"
                                   id="title" name="title" value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="category_id" class="form-label">فئة الوظيفة *</label>
                            <select class="form-select @error('category_id') is-invalid @enderror"
                                    id="category_id" name="category_id" required>
                                <option value="">اختر فئة</option>
                                @foreach($categories as $category)
                                    <option value="{{ $category->id }}" {{ old('category_id') == $category->id ? 'selected' : '' }}>
                                        {{ $category->name }}
                                    </option>
                                @endforeach
                            </select>
                            @error('category_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="location" class="form-label">الموقع *</label>
                            <input type="text" class="form-control @error('location') is-invalid @enderror"
                                   id="location" name="location" value="{{ old('location') }}" required>
                            @error('location')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="work_type" class="form-label">نوع العمل *</label>
                            <select class="form-select @error('work_type') is-invalid @enderror"
                                    id="work_type" name="work_type" required>
                                <option value="">اختر نوع العمل</option>
                                <option value="remote">عن بُعد</option>
                                <option value="on-site">في المكتب</option>
                                <option value="hybrid">هجين</option>
                            </select>
                            @error('work_type')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="experience_level" class="form-label">مستوى الخبرة *</label>
                            <select class="form-select @error('experience_level') is-invalid @enderror"
                                    id="experience_level" name="experience_level" required>
                                <option value="">اختر مستوى الخبرة</option>
                                <option value="entry">مبتدئ</option>
                                <option value="mid">متوسط</option>
                                <option value="senior">خبير</option>
                                <option value="executive">تنفيذي</option>
                            </select>
                            @error('experience_level')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="description" class="form-label">وصف الوظيفة *</label>
                            <textarea class="form-control @error('description') is-invalid @enderror"
                                      id="description" name="description" rows="6" required>{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="requirements" class="form-label">المتطلبات</label>
                            <textarea class="form-control" id="requirements" name="requirements" rows="4">{{ old('requirements') }}</textarea>
                        </div>

                        <div class="mb-3">
                            <label for="benefits" class="form-label">المزايا</label>
                            <textarea class="form-control" id="benefits" name="benefits" rows="4">{{ old('benefits') }}</textarea>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('employer.dashboard') }}" class="btn btn-outline-secondary">إلغاء</a>
                            <button type="submit" class="btn btn-primary">نشر الوظيفة</button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
