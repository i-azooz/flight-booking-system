@extends('layouts.app')

@section('title', 'الرحلات - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">الرحلات السياحية</h1>
            <p class="text-muted">اختر من بين أفضل الرحلات السياحية حول العالم</p>
        </div>
    </div>

    <div class="row">
        @forelse($trips as $trip)
            <div class="col-lg-4 col-md-6 mb-4">
                <div class="card trip-card h-100">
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
                    <div class="card-body d-flex flex-column">
                        <h5 class="card-title">{{ $trip->title }}</h5>
                        <p class="card-text text-muted">
                            <i class="fas fa-map-marker-alt"></i> {{ $trip->destination->name }}
                        </p>
                        <p class="card-text flex-grow-1">{{ Str::limit($trip->description, 120) }}</p>
                        
                        <div class="row text-center mb-3">
                            <div class="col-4">
                                <small class="text-muted d-block">المدة</small>
                                <strong>{{ $trip->duration }} أيام</strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">المشاركين</small>
                                <strong>{{ $trip->max_participants }}</strong>
                            </div>
                            <div class="col-4">
                                <small class="text-muted d-block">البداية</small>
                                <strong>{{ $trip->start_date->format('M d') }}</strong>
                            </div>
                        </div>
                        
                        <div class="d-grid">
                            <a href="{{ route('trips.show', $trip) }}" class="btn btn-primary">
                                <i class="fas fa-eye"></i> عرض التفاصيل
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-plane fa-5x text-muted mb-3"></i>
                    <h3 class="text-muted">لا توجد رحلات متاحة حالياً</h3>
                    <p class="text-muted">تابعنا للحصول على أحدث الرحلات</p>
                </div>
            </div>
        @endforelse
    </div>

    <!-- Pagination -->
    @if($trips->hasPages())
        <div class="row mt-5">
            <div class="col-12">
                {{ $trips->links('custom.pagination') }}
            </div>
        </div>
    @endif
</div>
@endsection
