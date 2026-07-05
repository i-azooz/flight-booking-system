@extends('layouts.app')

@section('title', 'رسائلي - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-envelope"></i> رسائلي
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">لوحة المستخدم</a></li>
                    <li class="breadcrumb-item active">الرسائل</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            @forelse($messages as $message)
                <div class="card mb-3">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-8">
                                <div class="d-flex align-items-center">
                                    @if($message->status === 'unread')
                                        <i class="fas fa-circle text-primary me-2" style="font-size: 8px;"></i>
                                    @endif
                                    <div>
                                        <h5 class="card-title mb-1">{{ $message->subject }}</h5>
                                        <p class="card-text text-muted mb-2">{{ Str::limit($message->message, 100) }}</p>
                                        <small class="text-muted">
                                            <i class="fas fa-calendar"></i> {{ $message->created_at->format('Y/m/d H:i') }}
                                        </small>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4 text-md-end">
                                <div class="mb-2">
                                    @if($message->status === 'unread')
                                        <span class="badge bg-primary">
                                            <i class="fas fa-envelope"></i> جديد
                                        </span>
                                    @elseif($message->status === 'replied')
                                        <span class="badge bg-success">
                                            <i class="fas fa-reply"></i> تم الرد
                                        </span>
                                    @else
                                        <span class="badge bg-secondary">
                                            <i class="fas fa-envelope-open"></i> مقروء
                                        </span>
                                    @endif
                                </div>
                                <a href="{{ route('user.messages.show', $message) }}" class="btn btn-outline-primary btn-sm">
                                    <i class="fas fa-eye"></i> عرض
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-envelope fa-5x text-muted mb-3"></i>
                        <h3 class="text-muted">لا توجد رسائل</h3>
                        <p class="text-muted mb-4">لم تقم بإرسال أي رسالة بعد</p>
                        <a href="{{ route('contact') }}" class="btn btn-primary">
                            <i class="fas fa-envelope"></i> إرسال رسالة
                        </a>
                    </div>
                </div>
            @endforelse
        </div>
    </div>

    <!-- Pagination -->
    @if($messages->hasPages())
        <div class="row">
            <div class="col-12">
                <div class="d-flex justify-content-center">
                    {{ $messages->links() }}
                </div>
            </div>
        </div>
    @endif
</div>
@endsection
