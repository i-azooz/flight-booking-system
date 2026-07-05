@extends('layouts.app')

@section('title', 'لوحة التحكم - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-tachometer-alt"></i> لوحة التحكم
            </h1>
            <p class="text-muted">مرحباً {{ auth()->user()->name }}، إليك نظرة عامة على النظام</p>
        </div>
    </div>

    <!-- Stats Cards -->
    <div class="row mb-5">
        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3>{{ $stats['trips'] }}</h3>
                            <p class="mb-0">الرحلات</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-plane fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.trips') }}" class="text-white text-decoration-none">
                        عرض الكل <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-success text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3>{{ $stats['destinations'] }}</h3>
                            <p class="mb-0">الوجهات</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-map-marker-alt fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.destinations') }}" class="text-white text-decoration-none">
                        عرض الكل <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-warning text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3>{{ $stats['pending_requests'] }}</h3>
                            <p class="mb-0">طلبات معلقة</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-clock fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.trip-requests') }}" class="text-white text-decoration-none">
                        عرض الكل <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>

        <div class="col-lg-3 col-md-6 mb-4">
            <div class="card bg-info text-white">
                <div class="card-body">
                    <div class="d-flex justify-content-between">
                        <div>
                            <h3>{{ $stats['unread_messages'] }}</h3>
                            <p class="mb-0">رسائل جديدة</p>
                        </div>
                        <div class="align-self-center">
                            <i class="fas fa-envelope fa-2x"></i>
                        </div>
                    </div>
                </div>
                <div class="card-footer">
                    <a href="{{ route('admin.messages') }}" class="text-white text-decoration-none">
                        عرض الكل <i class="fas fa-arrow-left"></i>
                    </a>
                </div>
            </div>
        </div>
    </div>

    <!-- Additional Stats -->
    <div class="row mb-5">
        <div class="col-md-4 mb-3">
            <div class="card border-primary">
                <div class="card-body text-center">
                    <h4 class="text-primary">{{ $stats['users'] }}</h4>
                    <p class="mb-0">المستخدمين المسجلين</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-success">
                <div class="card-body text-center">
                    <h4 class="text-success">{{ $stats['trip_requests'] }}</h4>
                    <p class="mb-0">إجمالي طلبات الرحلات</p>
                </div>
            </div>
        </div>
        <div class="col-md-4 mb-3">
            <div class="card border-info">
                <div class="card-body text-center">
                    <h4 class="text-info">{{ $stats['recommendations'] }}</h4>
                    <p class="mb-0">التوصيات المنشورة</p>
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
                        <i class="fas fa-clock"></i> طلبات الرحلات الأخيرة
                    </h5>
                    <a href="{{ route('admin.trip-requests') }}" class="btn btn-sm btn-outline-primary">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body">
                    @forelse($recentRequests as $request)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <h6 class="mb-1">{{ $request->user->name }}</h6>
                                <small class="text-muted">{{ $request->trip->title }}</small>
                            </div>
                            <div class="text-end">
                                @if($request->status === 'pending')
                                    <span class="badge bg-warning">معلق</span>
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
                        <p class="text-muted text-center py-3">لا توجد طلبات حديثة</p>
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
                    <a href="{{ route('admin.messages') }}" class="btn btn-sm btn-outline-primary">
                        عرض الكل
                    </a>
                </div>
                <div class="card-body">
                    @forelse($recentMessages as $message)
                        <div class="d-flex justify-content-between align-items-center border-bottom py-2">
                            <div>
                                <h6 class="mb-1">{{ $message->user->name }}</h6>
                                <small class="text-muted">{{ Str::limit($message->subject, 30) }}</small>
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
                        <p class="text-muted text-center py-3">لا توجد رسائل حديثة</p>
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
                            <a href="{{ route('admin.trips.create') }}" class="btn btn-primary w-100">
                                <i class="fas fa-plus"></i> إضافة رحلة
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.destinations.create') }}" class="btn btn-success w-100">
                                <i class="fas fa-plus"></i> إضافة وجهة
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.recommendations.create') }}" class="btn btn-info w-100">
                                <i class="fas fa-plus"></i> إضافة توصية
                            </a>
                        </div>
                        <div class="col-md-3 mb-2">
                            <a href="{{ route('admin.trip-requests') }}" class="btn btn-warning w-100">
                                <i class="fas fa-list"></i> مراجعة الطلبات
                            </a>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
