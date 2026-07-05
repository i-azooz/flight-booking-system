@extends('layouts.app')

@section('title', 'إدارة الرحلات - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold">
                        <i class="fas fa-plane"></i> إدارة الرحلات
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                            <li class="breadcrumb-item active">الرحلات</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> إضافة رحلة جديدة
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($trips->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>العنوان</th>
                                        <th>الوجهة</th>
                                        <th>السعر</th>
                                        <th>المدة</th>
                                        <th>تاريخ البداية</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($trips as $trip)
                                        <tr>
                                            <td>
                                                <strong>{{ $trip->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($trip->description, 50) }}</small>
                                            </td>
                                            <td>{{ $trip->destination->name }}</td>
                                            <td>
                                                <span class="fw-bold text-success">{{ number_format($trip->price) }} ريال</span>
                                            </td>
                                            <td>{{ $trip->duration }} أيام</td>
                                            <td>{{ $trip->start_date->format('Y/m/d') }}</td>
                                            <td>
                                                @if($trip->status === 'active')
                                                    <span class="badge bg-success">نشط</span>
                                                @else
                                                    <span class="badge bg-secondary">غير نشط</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('trips.show', $trip) }}" 
                                                       class="btn btn-sm btn-outline-info" 
                                                       target="_blank">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                    <a href="{{ route('admin.trips.edit', $trip) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.trips.delete', $trip) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه الرحلة؟')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-outline-danger">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>

                        <!-- Pagination -->
                        @if($trips->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $trips->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-plane fa-5x text-muted mb-3"></i>
                            <h3 class="text-muted">لا توجد رحلات</h3>
                            <p class="text-muted mb-4">لم يتم إضافة أي رحلة بعد</p>
                            <a href="{{ route('admin.trips.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> إضافة أول رحلة
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
