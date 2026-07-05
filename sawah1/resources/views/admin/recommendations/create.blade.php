@extends('layouts.app')

@section('title', 'إضافة توصية جديدة - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-plus"></i> إضافة توصية جديدة
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.recommendations') }}">التوصيات</a></li>
                    <li class="breadcrumb-item active">إضافة توصية</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-body">
                    <form action="{{ route('admin.recommendations.store') }}" method="POST">
                        @csrf

                        <div class="mb-3">
                            <label for="title" class="form-label">عنوان التوصية *</label>
                            <input type="text" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   id="title" 
                                   name="title" 
                                   value="{{ old('title') }}" 
                                   placeholder="مثال: أفضل وقت لزيارة دبي"
                                   required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="destination_id" class="form-label">الوجهة المرتبطة</label>
                            <select class="form-select @error('destination_id') is-invalid @enderror" 
                                    id="destination_id" 
                                    name="destination_id">
                                <option value="">توصية عامة (غير مرتبطة بوجهة محددة)</option>
                                @foreach($destinations as $destination)
                                    <option value="{{ $destination->id }}" 
                                            {{ old('destination_id') == $destination->id ? 'selected' : '' }}>
                                        {{ $destination->name }} - {{ $destination->country }}
                                    </option>
                                @endforeach
                            </select>
                            @error('destination_id')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اختر وجهة محددة إذا كانت التوصية مرتبطة بها، أو اتركها فارغة للتوصيات العامة</div>
                        </div>

                        <div class="mb-3">
                            <label for="content" class="form-label">محتوى التوصية *</label>
                            <textarea class="form-control @error('content') is-invalid @enderror" 
                                      id="content" 
                                      name="content" 
                                      rows="6" 
                                      placeholder="اكتب محتوى التوصية هنا... يمكنك تضمين نصائح مفيدة، أفضل الأوقات للزيارة، التكاليف المتوقعة، أو أي معلومات مفيدة للمسافرين."
                                      required>{{ old('content') }}</textarea>
                            @error('content')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>

                        <div class="mb-3">
                            <label for="image" class="form-label">رابط الصورة</label>
                            <input type="url" 
                                   class="form-control @error('image') is-invalid @enderror" 
                                   id="image" 
                                   name="image" 
                                   value="{{ old('image') }}" 
                                   placeholder="https://example.com/image.jpg">
                            @error('image')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                            <div class="form-text">اتركه فارغاً إذا لم تكن تريد إضافة صورة للتوصية</div>
                        </div>

                        <div class="d-flex justify-content-between">
                            <a href="{{ route('admin.recommendations') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-right"></i> إلغاء
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> حفظ التوصية
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
#content {
    min-height: 150px;
}
</style>
@endsection
@endsection
