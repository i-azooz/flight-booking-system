@extends('layouts.app')

@section('title', 'لوحة المستخدم - سواح')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-12">
            <h1 class="fw-bold mb-4">
                <i class="fas fa-user"></i> مرحباً {{ auth()->user()->name }}
            </h1>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ auth()->user()->tripRequests()->count() }}</h4>
                            <p class="mb-0">طلبات الرحلات</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-plane fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ auth()->user()->tripRequests()->where('status', 'approved')->count() }}</h4>
                            <p class="mb-0">طلبات مقبولة</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-check-circle fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h4>{{ auth()->user()->messages()->count() }}</h4>
                            <p class="mb-0">الرسائل</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="row">
        <!-- Recent Trip Requests -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-plane"></i> طلبات الرحلات الأخيرة
                    </h5>
                    <a href="{{ route('user.trip-requests') }}" class="btn btn-sm btn-outline-primary">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body">
                    @forelse($tripRequests as $request)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <h6 class="mb-1">{{ $request->trip->title }}</h6>
                                <small class="text-muted">{{ $request->trip->destination->name }}</small>
                            </div>
                            <div class="text-end">
                                @if($request->status === 'pending')
                                    <span class="badge bg-warning">قيد المراجعة</span>
                                @elseif($request->status === 'approved')
                                    <span class="badge bg-success">مقبول</span>
                                @else
                                    <span class="badge bg-danger">مرفوض</span>
                                @endif
                                <br>
                                <small class="text-muted">{{ $request->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">لا توجد طلبات رحلات</p>
                    @endforelse
                </div>
            </div>
        </div>

        <!-- Recent Messages -->
        <div class="col-lg-6 mb-4">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0">
                        <i class="fas fa-envelope"></i> الرسائل الأخيرة
                    </h5>
                    <a href="{{ route('user.messages') }}" class="btn btn-sm btn-outline-primary">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body">
                    @forelse($messages as $message)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <h6 class="mb-1">{{ $message->subject }}</h6>
                                <small class="text-muted">{{ Str::limit($message->message, 50) }}</small>
                            </div>
                            <div class="text-end">
                                @if($message->status === 'unread')
                                    <span class="badge bg-primary">جديد</span>
                                @elseif($message->status === 'replied')
                                    <span class="badge bg-success">تم الرد</span>
                                @else
                                    <span class="badge bg-secondary">مقروء</span>
                                @endif
                                <br>
                                <small class="text-muted">{{ $message->created_at->diffForHumans() }}</small>
                            </div>
                        </div>
                    @empty
                        <p class="text-muted text-center py-3">لا توجد رسائل</p>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0">
                        <i class="fas fa-bolt"></i> إجراءات سريعة
                    </h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('trips') }}" class="btn btn-outline-primary w-100">
                                <i class="fas fa-search"></i> تصفح الرحلات
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('contact') }}" class="btn btn-outline-success w-100">
                                <i class="fas fa-envelope"></i> إرسال رسالة
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('recommendations') }}" class="btn btn-outline-info w-100">
                                <i class="fas fa-lightbulb"></i> التوصيات
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('user.trip-requests') }}" class="btn btn-outline-warning w-100">
                                <i class="fas fa-list"></i> طلباتي
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
