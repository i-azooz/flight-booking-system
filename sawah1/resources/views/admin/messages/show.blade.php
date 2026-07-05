@extends('layouts.app')

@section('title', $message->subject . ' - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('admin.messages') }}">الرسائل</a></li>
                    <li class="breadcrumb-item active">{{ Str::limit($message->subject, 30) }}</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-lg-8 mx-auto">
            <!-- Message Details -->
            <div class="card mb-4">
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
                            <i class="fas fa-user"></i> من: {{ $message->user->name }} ({{ $message->user->email }})
                        </small>
                        <br>
                        <small class="text-muted">
                            <i class="fas fa-calendar"></i> تاريخ الإرسال: {{ $message->created_at->format('Y/m/d H:i') }}
                        </small>
                    </div>
                </div>
                <div class="card-body">
                    <div class="message-content">
                        {!! nl2br(e($message->message)) !!}
                    </div>
                </div>
            </div>

            <!-- Reply Section -->
            @if($message->reply)
                <div class="card mb-4">
                    <div class="card-header bg-success text-white">
                        <h5 class="mb-0">
                            <i class="fas fa-reply"></i> الرد المرسل
                        </h5>
                        <small>تاريخ الرد: {{ $message->replied_at ? $message->replied_at->format('Y/m/d H:i') : 'غير محدد' }}</small>
                    </div>
                    <div class="card-body">
                        <div class="reply-content">
                            {!! nl2br(e($message->reply)) !!}
                        </div>
                    </div>
                </div>
            @else
                <div class="card">
                    <div class="card-header">
                        <h5 class="mb-0">
                            <i class="fas fa-reply"></i> الرد على الرسالة
                        </h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('admin.messages.reply', $message) }}" method="POST">
                            @csrf
                            
                            <div class="mb-3">
                                <label for="reply" class="form-label">نص الرد *</label>
                                <textarea class="form-control @error('reply') is-invalid @enderror" 
                                          id="reply" 
                                          name="reply" 
                                          rows="6" 
                                          placeholder="اكتب ردك هنا..."
                                          required>{{ old('reply') }}</textarea>
                                @error('reply')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="d-flex justify-content-between">
                                <a href="{{ route('admin.messages') }}" class="btn btn-secondary">
                                    <i class="fas fa-arrow-right"></i> العودة للرسائل
                                </a>
                                <button type="submit" class="btn btn-success">
                                    <i class="fas fa-paper-plane"></i> إرسال الرد
                                </button>
                            </div>
                        </form>
                    </div>
                </div>
            @endif

            @if($message->reply)
                <div class="text-center mt-4">
                    <a href="{{ route('admin.messages') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-right"></i> العودة للرسائل
                    </a>
                </div>
            @endif
        </div>
    </div>
</div>

@section('styles')
<style>
.message-content, .reply-content {
    font-size: 1.1rem;
    line-height: 1.6;
    color: #333;
}

.reply-content {
    background-color: #f8f9fa;
    padding: 1rem;
    border-radius: 0.375rem;
    border-right: 4px solid #28a745;
}
</style>
@endsection
@endsection
