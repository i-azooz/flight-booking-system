@extends('layouts.app')

@section('title', 'إدارة التوصيات - سواح')

@section('content')
<div class="container py-5">
    <div class="row mb-4">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center">
                <div>
                    <h1 class="fw-bold">
                        <i class="fas fa-lightbulb"></i> إدارة التوصيات
                    </h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">لوحة التحكم</a></li>
                            <li class="breadcrumb-item active">التوصيات</li>
                        </ol>
                    </nav>
                </div>
                <a href="{{ route('admin.recommendations.create') }}" class="btn btn-primary">
                    <i class="fas fa-plus"></i> إضافة توصية جديدة
                </a>
            </div>
        </div>
    </div>

    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-body">
                    @if($recommendations->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead class="table-dark">
                                    <tr>
                                        <th>العنوان</th>
                                        <th>الوجهة</th>
                                        <th>تاريخ الإنشاء</th>
                                        <th>الحالة</th>
                                        <th>الإجراءات</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($recommendations as $recommendation)
                                        <tr>
                                            <td>
                                                <strong>{{ $recommendation->title }}</strong>
                                                <br>
                                                <small class="text-muted">{{ Str::limit($recommendation->content, 60) }}</small>
                                            </td>
                                            <td>
                                                @if($recommendation->destination)
                                                    <span class="badge bg-info">{{ $recommendation->destination->name }}</span>
                                                @else
                                                    <span class="badge bg-secondary">عام</span>
                                                @endif
                                            </td>
                                            <td>{{ $recommendation->created_at->format('Y/m/d') }}</td>
                                            <td>
                                                @if($recommendation->status === 'active')
                                                    <span class="badge bg-success">نشط</span>
                                                @else
                                                    <span class="badge bg-secondary">غير نشط</span>
                                                @endif
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    <a href="{{ route('admin.recommendations.edit', $recommendation) }}" 
                                                       class="btn btn-sm btn-outline-primary">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    <form action="{{ route('admin.recommendations.delete', $recommendation) }}" 
                                                          method="POST" 
                                                          class="d-inline"
                                                          onsubmit="return confirm('هل أنت متأكد من حذف هذه التوصية؟')">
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
                        @if($recommendations->hasPages())
                            <div class="d-flex justify-content-center mt-4">
                                {{ $recommendations->links() }}
                            </div>
                        @endif
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-lightbulb fa-5x text-muted mb-3"></i>
                            <h3 class="text-muted">لا توجد توصيات</h3>
                            <p class="text-muted mb-4">لم يتم إضافة أي توصية بعد</p>
                            <a href="{{ route('admin.recommendations.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus"></i> إضافة أول توصية
                            </a>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
