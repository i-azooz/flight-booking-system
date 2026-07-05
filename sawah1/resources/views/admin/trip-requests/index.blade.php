@extends('layouts.app')

@section('title', 'إدارة طلبات الرحلات - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <h1 class="fw-bold">
                <i class="fas fa-list"></i> إدارة طلبات الرحلات
            </h1>
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                    <li class="breadcrumb-item active">طلبات الرحلات</li>
                </ol>
            </nav>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($requests->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>المستخدم</th>
                                        <th>الرحلة</th>
                                        <th>عدد المشاركين</th>
                                        <th>تاريخ الطلب</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($requests as $request)
                                        <tr>
                                            <td>
                                                <strong>{{ $request->user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $request->user->email }}</small>
                                            </td>
                                            <td>
                                                <strong>{{ $request->trip->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $request->trip->destination->name }}</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">{{ $request->participants_count }} شخص</span>
                                            </td>
                                            <td>{{ $request->created_at->format('Y/m/d H:i') }}</td>
                                            <td>
                                                @if($request->status === 'pending')
                                                    <span class="badge bg-warning">قيد المراجعة</span>
                                                @elseif($request->status === 'approved')
                                                    <span class="badge bg-success">مقبول</span>
                                                @else
                                                    <span class="badge bg-danger">مرفوض</span>
                                                @endif
                                            </td>
                                            <td>
                                                @if($request->status === 'pending')
                                                    <div class="btn-group" role="group">
                                                        <form action="{{ route('admin.trip-requests.status', $request) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="approved">
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-success"
                                                                    onclick="return confirm('هل أنت متأكد من قبول هذا الطلب؟')">
                                                                <i class="fas fa-check"></i> قبول
                                                            </button>
                                                        </form>
                                                        <form action="{{ route('admin.trip-requests.status', $request) }}" 
                                                              method="POST" 
                                                              class="d-inline">
                                                            @csrf
                                                            @method('PUT')
                                                            <input type="hidden" name="status" value="rejected">
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-danger"
                                                                    onclick="return confirm('هل أنت متأكد من رفض هذا الطلب؟')">
                                                                <i class="fas fa-times"></i> رفض
                                                            </button>
                                                        </form>
                                                    </div>
                                                @else
                                                    <button type="button" 
                                                            class="btn btn-sm btn-outline-info" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#messageModal{{ $request->id }}">
                                                        <i class="fas fa-eye"></i> عرض الرسالة
                                                    </button>
                                                @endif
                                            </td>
                                        </tr>

                                        <!-- Message Modal -->
                                        <div class="modal fade" id="messageModal{{ $request->id }}" tabindex="-1">
                                            <div class="modal-dialog">
                                                <div class="modal-content">
                                                    <div class="modal-header">
                                                        <h5 class="modal-title">رسالة الطلب</h5>
                                                        <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                                                    </div>
                                                    <div class="modal-body">
                                                        <p><strong>المستخدم:</strong> {{ $request->user->name }}</p>
                                                        <p><strong>الرحلة:</strong> {{ $request->trip->title }}</p>
                                                        <p><strong>عدد المشاركين:</strong> {{ $request->participants_count }}</p>
                                                        <p><strong>الرسالة:</strong></p>
                                                        <div class="bg-light p-3 rounded">
                                                            {{ $request->message }}
                                                        </div>
                                                    </div>
                                                    <div class="modal-footer">
                                                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($requests->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $requests->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-list fa-5x text-muted mb-3"></i>
                            <h3 class="text-muted">لا توجد طلبات رحلات</h3>
                            <p class="text-muted">لم يتم تقديم أي طلب رحلة بعد</p>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
