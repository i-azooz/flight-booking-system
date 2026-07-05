@extends('layouts.app')

@section('title', 'إدارة الرسائل - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-envelope"></i> إدارة الرسائل
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item active">الرسائل</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($messages->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>المرسل</th>
                                        <th>الموضوع</th>
                                        <th>تاريخ الإرسال</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($messages as $message)
                                        <tr class="{{ $message->status === 'unread' ? 'table-warning' : '' }}">
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    @if($message->status === 'unread')
                                                        <i class="fas fa-circle text-primary me-2" style="font-size: 8px;"></i>
                                                    @endif
                                                    <div>
                                                        <strong>{{ $message->user->name }}</strong>
                                                        <br>
                                                        <small class="text-muted">{{ $message->user->email }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                <strong>{{ $message->subject }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($message->message, 50) }}</small>
                                            </td>
                                            <td>{{ $message->created_at->format('Y/m/d H:i') }}</td>
                                            <td>
                                                @if($message->status === 'unread')
                                                    <span class="badge bg-primary">جديد</span>
                                                @elseif($message->status === 'replied')
                                                    <span class="badge bg-success">تم الرد</span>
                                                @else
                                                    <span class="badge bg-secondary">مقروء</span>
                                                @endif
                                            </td>
                                            <td>
                                                <a href="{{ route('admin.messages.show', $message) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> عرض
                                                </a>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($messages->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $messages->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-envelope fa-5x text-muted mb-3"></i>
                            <h3 class="text-muted">لا توجد رسائل</h3>
                            <p class="text-muted">لم يتم استلام أي رسالة بعد</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
