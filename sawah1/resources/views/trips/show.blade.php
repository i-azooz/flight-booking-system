@extends('layouts.app')

@section('title', $trip->title . ' - سواح')

@section('content')
<div class="container py-5">
    <div class="row">
        <div class="col-lg-8">
            <!-- Trip Image -->
            <div class="mb-4">
                @if($trip->image)
                    <img src="{{ asset($trip->image) }}" class="img-fluid rounded" alt="{{ $trip->title }}" style="width: 100%; height: 400px; object-fit: cover;">
                @else
                    <div class="bg-light rounded d-flex align-items-center justify-content-center" style="height: 400px;">
                        <i class="fas fa-image fa-5x text-muted"></i>
                    </div>
                @endif
            </div>

            <!-- Trip Details -->
            <div class="mb-4">
                <h1 class="fw-bold">{{ $trip->title }}</h1>
                <p class="text-muted fs-5">
                    <i class="fas fa-map-marker-alt"></i> {{ $trip->destination->name }}, {{ $trip->destination->country }}
                </p>
                
                <div class="row mb-4">
                    <div class="col-md-3 col-6 text-center">
                        <div class="border rounded p-3">
                            <i class="fas fa-calendar-alt fa-2x text-primary mb-2"></i>
                            <h6 class="mb-1">المدة</h6>
                            <p class="mb-0">{{ $trip->duration }} أيام</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="border rounded p-3">
                            <i class="fas fa-users fa-2x text-primary mb-2"></i>
                            <h6 class="mb-1">المشاركين</h6>
                            <p class="mb-0">{{ $trip->max_participants }} شخص</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="border rounded p-3">
                            <i class="fas fa-play fa-2x text-primary mb-2"></i>
                            <h6 class="mb-1">تاريخ البداية</h6>
                            <p class="mb-0">{{ $trip->start_date->format('Y/m/d') }}</p>
                        </div>
                    </div>
                    <div class="col-md-3 col-6 text-center">
                        <div class="border rounded p-3">
                            <i class="fas fa-stop fa-2x text-primary mb-2"></i>
                            <h6 class="mb-1">تاريخ النهاية</h6>
                            <p class="mb-0">{{ $trip->end_date->format('Y/m/d') }}</p>
                        </div>
                    </div>
                </div>

                <h3 class="fw-bold mb-3">وصف الرحلة</h3>
                <p class="fs-6 lh-lg">{{ $trip->description }}</p>

                <h3 class="fw-bold mb-3">عن الوجهة</h3>
                <p class="fs-6 lh-lg">{{ $trip->destination->description }}</p>
                
                <div class="d-flex align-items-center">
                    <span class="me-2">تقييم الوجهة:</span>
                    @for($i = 1; $i <= 5; $i++)
                        @if($i <= $trip->destination->rating)
                            <i class="fas fa-star text-warning"></i>
                        @else
                            <i class="far fa-star text-warning"></i>
                        @endif
                    @endfor
                    <span class="ms-2">{{ $trip->destination->rating }}/5</span>
                </div>
            </div>
        </div>

        <div class="col-lg-4">
            <!-- Price Card -->
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <h2 class="text-primary fw-bold mb-3">{{ number_format($trip->price) }} ريال</h2>
                    <p class="text-muted">للشخص الواحد</p>
                    
                    @auth
                        @if($trip->isActive())
                            <button type="button" class="btn btn-primary btn-lg w-100" data-bs-toggle="modal" data-bs-target="#requestModal">
                                <i class="fas fa-paper-plane"></i> طلب الرحلة
                            </button>
                        @else
                            <button class="btn btn-secondary btn-lg w-100" disabled>
                                الرحلة غير متاحة
                            </button>
                        @endif
                    @else
                        <a href="{{ route('login') }}" class="btn btn-primary btn-lg w-100">
                            <i class="fas fa-sign-in-alt"></i> سجل دخولك لطلب الرحلة
                        </a>
                    @endauth
                </div>
            </div>

            <!-- Contact Card -->
            <div class="card shadow">
                <div class="card-body">
                    <h5 class="card-title">
                        <i class="fas fa-headset"></i> تحتاج مساعدة؟
                    </h5>
                    <p class="card-text">تواصل معنا للحصول على المزيد من المعلومات</p>
                    <a href="{{ route('contact') }}" class="btn btn-outline-primary w-100">
                        <i class="fas fa-envelope"></i> تواصل معنا
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>

@auth
<!-- Request Modal -->
<div class="modal fade" id="requestModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">طلب الرحلة</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form method="POST" action="{{ route('trips.request', $trip) }}">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="participants_count" class="form-label">عدد المشاركين</label>
                        <select class="form-select" id="participants_count" name="participants_count" required>
                            @for($i = 1; $i <= $trip->max_participants; $i++)
                                <option value="{{ $i }}">{{ $i }} {{ $i == 1 ? 'شخص' : 'أشخاص' }}</option>
                            @endfor
                        </select>
                    </div>
                    
                    <div class="mb-3">
                        <label for="message" class="form-label">رسالة إضافية</label>
                        <textarea class="form-control" id="message" name="message" rows="4" 
                                  placeholder="أضف أي ملاحظات أو طلبات خاصة..." required></textarea>
                    </div>
                    
                    <div class="alert alert-info">
                        <i class="fas fa-info-circle"></i>
                        سيتم مراجعة طلبك والتواصل معك خلال 24 ساعة
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إلغاء</button>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-paper-plane"></i> إرسال الطلب
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endauth
@endsection
