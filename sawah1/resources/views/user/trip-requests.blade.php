@extends('layouts.app')

@section('title', 'طلبات الرحلات - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-plane"></i> طلبات الرحلات
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">لوحة المستخدم</a></li>
                    <li class="breadcrumb-item active">طلبات الرحلات</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @forelse($tripRequests as $request)
                <div class="card mb-4">
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-8">
                                <h5 class="card-title">{{ $request->trip->title }}</h5>
                                <p class="text-muted mb-2">
                                    <i class="fas fa-map-marker-alt"></i> {{ $request->trip->destination->name }}, {{ $request->trip->destination->country }}
                                </p>
                                <p class="card-text">{{ Str::limit($request->message, 150) }}</p>
                                
                                <div class="row">
                                    <div class="col-sm-6">
                                        <small class="text-muted">
                                            <i class="fas fa-users"></i> عدد المشاركين: {{ $request->participants_count }}
                                        </small>
                                    </div>
                                    <div class="col-sm-6">
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> تاريخ الطلب: {{ $request->created_at->format('Y/m/d') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="mb-3">
                                    @if($request->status === 'pending')
                                        <span class="badge bg-warning fs-6">
                                            <i class="fas fa-clock"></i> قيد المراجعة
                                        </span>
                                    @elseif($request->status === 'approved')
                                        <span class="badge bg-success fs-6">
                                            <i class="fas fa-check-circle"></i> مقبول
                                        </span>
                                    @else
                                        <span class="badge bg-danger fs-6">
                                            <i class="fas fa-times-circle"></i> مرفوض
                                        </span>
                                    @endif
                                </div>
                                
                                <div class="mb-3">
                                    <h4 class="text-primary">{{ number_format($request->trip->price) }} ريال</h4>
                                    <small class="text-muted">للشخص الواحد</small>
                                </div>
                                
                                <a href="{{ route('trips.show', $request->trip) }}" class="btn btn-outline-primary">
                                    <i class="fas fa-eye"></i> عرض الرحلة
                                </a>
                            </div>
                        </div>
                        
                        @if($request->status === 'approved')
                            <div class="alert alert-success mt-3">
                                <i class="fas fa-info-circle"></i>
                                تم قبول طلبك! سيتم التواصل معك قريباً لتأكيد التفاصيل.
                            </div>
                        @elseif($request->status === 'rejected')
                            <div class="alert alert-danger mt-3">
                                <i class="fas fa-exclamation-triangle"></i>
                                عذراً، لم يتم قبول طلبك. يمكنك التواصل معنا لمزيد من المعلومات.
                            </div>
                        @endif
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-plane fa-5x text-muted mb-3"></i>
                        <h3 class="text-muted">لا توجد طلبات رحلات</h3>
                        <p class="text-muted mb-4">لم تقم بطلب أي رحلة بعد</p>
                        <a href="{{ route('trips') }}" class="btn btn-primary">
                            <i class="fas fa-search"></i> تصفح الرحلات
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($tripRequests->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $tripRequests->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
