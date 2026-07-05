@extends('layouts.app')

@section('title', 'تواصل معنا - سواح')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="text-center mb-5">
                <h1 class="fw-bold">تواصل معنا</h1>
                <p class="text-muted">نحن هنا لمساعدتك في أي استفسار</p>
            </div>

            @auth
                <div class="card shadow">
                    <div class="card-body p-5">
                        <form method="POST" action="{{ route('contact') }}">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="subject" class="form-label">موضوع الرسالة</label>
                                <input type="text" 
                                       class="form-control @error('subject') is-invalid @enderror" 
                                       id="subject" 
                                       name="subject" 
                                       value="{{ old('subject') }}" 
                                       required>
                                @error('subject')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="message" class="form-label">الرسالة</label>
                                <textarea class="form-control @error('message') is-invalid @enderror" 
                                          id="message" 
                                          name="message" 
                                          rows="6" 
                                          required>{{ old('message') }}</textarea>
                                @error('message')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <button type="submit" class="btn btn-primary btn-lg">
                                <i class="fas fa-paper-plane"></i> إرسال الرسالة
                            </button>
                        </form>
                    </div>
                </div>
            @else
                <div class="card shadow">
                    <div class="card-body p-5 text-center">
                        <i class="fas fa-lock fa-3x text-muted mb-3"></i>
                        <h4>يجب تسجيل الدخول أولاً</h4>
                        <p class="text-muted mb-4">لإرسال رسالة، يرجى تسجيل الدخول إلى حسابك</p>
                        <a href="{{ route('login') }}" class="btn btn-primary me-2">
                            <i class="fas fa-sign-in-alt"></i> تسجيل الدخول
                        </a>
                        <a href="{{ route('register') }}" class="btn btn-outline-primary">
                            <i class="fas fa-user-plus"></i> إنشاء حساب
                        </a>
                    </div>
                </div>
            @endauth
        </div>
    </div>

    <!-- Contact Info -->
    <div class="row mt-5">
        <div class="col-md-4 text-center mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="fas fa-envelope fa-3x text-primary mb-3"></i>
                    <h5>البريد الإلكتروني</h5>
                    <p class="text-muted">sawahCompany@gmail.com</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-center mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="fas fa-phone fa-3x text-primary mb-3"></i>
                    <h5>الهاتف</h5>
                    <p class="text-muted">552 332 511 966+</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 text-center mb-4">
            <div class="card h-100">
                <div class="card-body">
                    <i class="fas fa-clock fa-3x text-primary mb-3"></i>
                    <h5>ساعات العمل</h5>
                    <p class="text-muted">الأحد - الخميس<br>9:00 ص - 6:00 م</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
