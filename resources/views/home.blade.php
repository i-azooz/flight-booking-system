@extends('layouts.app')

@section('title', 'سواح - دليلك للسياحة')

@section('content')
<!-- Hero Section -->
<section class="hero-section">
    <div class="container">
        <div class="row align-items-center">
            <div class="col-lg-6">
                <h1 class="display-4 fw-bold mb-4">اكتشف العالم معنا</h1>
                <p class="lead mb-4">سواح هو دليلك الموثوق للسياحة والسفر. نقدم لك أفضل الرحلات والأماكن السياحية حول العالم بأسعار مناسبة وخدمة متميزة.</p>
                <a href="{{ route('trips') }}" class="btn btn-light btn-lg">
                    <i class="fas fa-search"></i> استكشف الرحلات
                </a>
            </div>
            <div class="col-lg-6">
                <div class="text-center">
                    <img src="{{ asset('images/hero-globe.jpg') }}" alt="اكتشف العالم" class="img-fluid rounded-circle shadow-lg" style="max-width: 400px; height: 400px; object-fit: cover;">
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Featured Trips -->
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">الرحلات المميزة</h2>
                <p class="text-muted">اختر من بين أفضل الرحلات السياحية</p>
            </div>
        </div>
        
        <div class="row">
            @forelse($trips as $trip)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card trip-card">
                        <div class="position-relative">
                            @if($trip->image)
                                <img src="{{ asset($trip->image) }}" class="card-img-top" alt="{{ $trip->title }}">
                            @else
                                <div class="card-img-top bg-light d-flex align-items-center justify-content-center" style="height: 200px;">
                                    <i class="fas fa-image fa-3x text-muted"></i>
                                </div>
                            @endif
                            <span class="price-badge">{{ number_format($trip->price) }} ريال</span>
                        </div>
                        <div class="card-body">
                            <h5 class="card-title">{{ $trip->title }}</h5>
                            <p class="card-text text-muted">
                                <i class="fas fa-map-marker-alt"></i> {{ $trip->destination->name }}
                            </p>
                            <p class="card-text">{{ Str::limit($trip->description, 100) }}</p>
                            <div class="d-flex justify-content-between align-items-center">
                                <small class="text-muted">
                                    <i class="fas fa-calendar"></i> {{ $trip->duration }} أيام
                                </small>
                                <a href="{{ route('trips.show', $trip) }}" class="btn btn-primary btn-sm">
                                    عرض التفاصيل
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p class="text-muted">لا توجد رحلات متاحة حالياً</p>
                </div>
            @endforelse
        </div>
        
        @if($trips->count() > 0)
            <div class="text-center mt-4">
                <a href="{{ route('trips') }}" class="btn btn-outline-primary">
                    عرض جميع الرحلات <i class="fas fa-arrow-left"></i>
                </a>
            </div>
        @endif
    </div>
</section>

<!-- Recommendations -->
@if($recommendations->count() > 0)
<section class="py-5">
    <div class="container">
        <div class="row mb-4">
            <div class="col-12 text-center">
                <h2 class="fw-bold">التوصيات والنصائح</h2>
                <p class="text-muted">نصائح مفيدة لرحلة أفضل</p>
            </div>
        </div>
        
        <div class="row">
            @foreach($recommendations as $recommendation)
                <div class="col-lg-4 col-md-6 mb-4">
                    <div class="card h-100">
                        <div class="card-body">
                            <h5 class="card-title">{{ $recommendation->title }}</h5>
                            <p class="card-text">{{ Str::limit($recommendation->content, 150) }}</p>
                            @if($recommendation->destination)
                                <small class="text-muted">
                                    <i class="fas fa-map-marker-alt"></i> {{ $recommendation->destination->name }}
                                </small>
                            @endif
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
        
        <div class="text-center mt-4">
            <a href="{{ route('recommendations') }}" class="btn btn-outline-primary">
                عرض جميع التوصيات <i class="fas fa-arrow-left"></i>
            </a>
        </div>
    </div>
</section>
@endif

<!-- Call to Action -->
<section class="py-5 bg-primary text-white">
    <div class="container">
        <div class="row">
            <div class="col-12 text-center">
                <h2 class="fw-bold mb-3">ابدأ رحلتك الآن</h2>
                <p class="lead mb-4">انضم إلينا واكتشف أجمل الأماكن في العالم</p>
                @guest
                    <a href="{{ route('register') }}" class="btn btn-light btn-lg me-3">
                        <i class="fas fa-user-plus"></i> إنشاء حساب
                    </a>
                @endguest
                <a href="{{ route('contact') }}" class="btn btn-outline-light btn-lg">
                    <i class="fas fa-envelope"></i> تواصل معنا
                </a>
            </div>
        </div>
    </div>
</section>
@endsection
