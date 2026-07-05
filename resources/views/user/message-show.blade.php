@extends('layouts.app')

@section('title', $message->subject . ' - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('user.dashboard') }}">لوحة المستخدم</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('user.messages') }}">الرسائل</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($message->subject, 30) }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <div class="card">
                <div class="card-header">
                    <div class="d-flex justify-content-between align-items-center">
                        <h4 class="mb-0">{{ $message->subject }}</h4>
                        @if($message->status === 'unread')
                            <span class="badge bg-primary">جديد</span>
                        @elseif($message->status === 'replied')
                            <span class="badge bg-success">تم الرد</span>
                        @else
                            <span class="badge bg-secondary">مقروء</span>
                        @endif
                    </div>
                    <div class="mt-2">
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i> تاريخ الإرسال: {{ $message->created_at->format('Y/m/d H:i') }}
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="message-content">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                    
                    @if($message->reply)
                        <hr class="my-4">
                        <div class="reply-section">
                            <h6 class="text-primary">
                                <i class="fas fa-reply"></i> رد الإدارة:
                            </h6>
                            <div class="bg-light p-3 rounded">
                                {!! nl2br(e($message->reply)) !!}
                            </div>
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> تاريخ الرد: {{ $message->replied_at ? $message->replied_at->format('Y/m/d H:i') : 'غير محدد' }}
                            </small>
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <div class="d-flex justify-content-between">
                        <a href="{{ route('user.messages') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-right"></i> العودة للرسائل
                        </a>
                        
                        @if(!$message->reply)
                            <a href="{{ route('contact') }}" class="btn btn-primary">
                                <i class="fas fa-envelope"></i> إرسال رسالة جديدة
                            </a>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
.message-content {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #333;
}

.reply-section {
    border-right: 4px solid #007bff;
    padding-right: 1rem;
}
</style>
@endsection
@endsection
