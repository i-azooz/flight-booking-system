@extends('layouts.app')

@section('title', 'التوصيات والنصائح - سواح')

@section('content')
<div class="container py-5">
    <!-- Header Section -->
    <div class="row mb-5">
        <div class="col-12 text-center">
            <h1 class="fw-bold mb-3">
                <i class="fas fa-lightbulb text-warning"></i> التوصيات والنصائح
            </h1>
            <p class="lead text-muted">نصائح مفيدة وتوصيات من خبراء السفر لجعل رحلتك أكثر متعة ونجاحاً</p>
        </div>
    </div>

    @if($recommendations->count() > 0)
        <!-- Filter Section -->
        <div class="row mb-4">
            <div class="col-12">
                <div class="card bg-light">
                    <div class="card-body">
                        <div class="row align-items-center">
                            <div class="col-md-6">
                                <h5 class="mb-0">
                                    <i class="fas fa-filter"></i> تصفية التوصيات
                                </h5>
                            </div>
                            <div class="col-md-6">
                                <select class="form-select" id="destinationFilter">
                                    <option value="">جميع التوصيات</option>
                                    <option value="general">توصيات عامة</option>
                                    @foreach($destinations as $destination)
                                        <option value="{{ $destination->id }}">{{ $destination->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Recommendations Grid -->
        <div class="row" id="recommendationsContainer">
            @foreach($recommendations as $recommendation)
                <div class="col-lg-6 mb-4 recommendation-item" 
                     data-destination="{{ $recommendation->destination_id ?? 'general' }}">
                    <div class="card h-100 shadow-sm hover-card">
                        @if($recommendation->image)
                            <img src="{{ $recommendation->image }}" 
                                 class="card-img-top" 
                                 alt="{{ $recommendation->title }}"
                                 style="height: 200px; object-fit: cover;">
                        @else
                            <div class="card-img-top bg-gradient-primary d-flex align-items-center justify-content-center" 
                                 style="height: 200px;">
                                <i class="fas fa-lightbulb fa-3x text-white"></i>
                            </div>
                        @endif
                        
                        <div class="card-body d-flex flex-column">
                            <div class="mb-3">
                                @if($recommendation->destination)
                                    <span class="badge bg-info mb-2">
                                        <i class="fas fa-map-marker-alt"></i> {{ $recommendation->destination->name }}
                                    </span>
                                @else
                                    <span class="badge bg-secondary mb-2">
                                        <i class="fas fa-globe"></i> نصيحة عامة
                                    </span>
                                @endif
                            </div>
                            
                            <h5 class="card-title fw-bold">{{ $recommendation->title }}</h5>
                            
                            <div class="card-text flex-grow-1">
                                <p class="text-muted">{{ Str::limit($recommendation->content, 150) }}</p>
                            </div>
                            
                            <div class="mt-auto">
                                <button type="button" 
                                        class="btn btn-outline-primary w-100" 
                                        data-bs-toggle="modal" 
                                        data-bs-target="#recommendationModal{{ $recommendation->id }}">
                                    <i class="fas fa-eye"></i> قراءة المزيد
                                </button>
                            </div>
                        </div>
                        
                        <div class="card-footer bg-transparent">
                            <small class="text-muted">
                                <i class="fas fa-calendar"></i> {{ $recommendation->created_at->format('Y/m/d') }}
                            </small>
                        </div>
                    </div>
                </div>

                <!-- Recommendation Modal -->
                <div class="modal fade" id="recommendationModal{{ $recommendation->id }}" tabindex="-1">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content">
                            <div class="modal-header">
                                <h5 class="modal-title">{{ $recommendation->title }}</h5>
                                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
                            </div>
                            <div class="modal-body">
                                @if($recommendation->image)
                                    <img src="{{ $recommendation->image }}" 
                                         class="img-fluid rounded mb-3" 
                                         alt="{{ $recommendation->title }}">
                                @endif
                                
                                @if($recommendation->destination)
                                    <div class="mb-3">
                                        <span class="badge bg-info">
                                            <i class="fas fa-map-marker-alt"></i> {{ $recommendation->destination->name }}
                                        </span>
                                    </div>
                                @endif
                                
                                <div class="recommendation-content">
                                    {!! nl2br(e($recommendation->content)) !!}
                                </div>
                            </div>
                            <div class="modal-footer">
                                @if($recommendation->destination)
                                    <a href="{{ route('trips') }}?destination={{ $recommendation->destination->id }}" 
                                       class="btn btn-primary">
                                        <i class="fas fa-plane"></i> استكشف الرحلات لهذه الوجهة
                                    </a>
                                @endif
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">إغلاق</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <!-- No Results Message (Hidden by default) -->
        <div class="row" id="noResultsMessage" style="display: none;">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-search fa-3x text-muted mb-3"></i>
                    <h4 class="text-muted">لا توجد توصيات</h4>
                    <p class="text-muted">لم يتم العثور على توصيات للوجهة المحددة</p>
                </div>
            </div>
        </div>

        <!-- Pagination -->
        @if($recommendations->hasPages())
            <div class="row">
                <div class="col-12">
                    <div class="d-flex justify-content-center">
                        {{ $recommendations->links() }}
                    </div>
                </div>
            </div>
        @endif

        <!-- Call to Action -->
        <div class="row mt-5">
            <div class="col-12">
                <div class="card bg-primary text-white">
                    <div class="card-body text-center py-5">
                        <h3 class="fw-bold mb-3">هل لديك سؤال أو تحتاج نصيحة إضافية؟</h3>
                        <p class="mb-4">فريقنا من خبراء السفر جاهز لمساعدتك في التخطيط لرحلة أحلامك</p>
                        <a href="{{ route('contact') }}" class="btn btn-light btn-lg">
                            <i class="fas fa-envelope"></i> تواصل معنا
                        </a>
                    </div>
                </div>
            </div>
        </div>
    @else
        <!-- Empty State -->
        <div class="row">
            <div class="col-12">
                <div class="text-center py-5">
                    <i class="fas fa-lightbulb fa-5x text-muted mb-4"></i>
                    <h3 class="text-muted">لا توجد توصيات حالياً</h3>
                    <p class="text-muted mb-4">نعمل على إضافة توصيات ونصائح مفيدة قريباً</p>
                    <a href="{{ route('home') }}" class="btn btn-primary">
                        <i class="fas fa-home"></i> العودة للرئيسية
                    </a>
                </div>
            </div>
        </div>
    @endif

    <!-- Tips Section -->
    <div class="row mt-5">
        <div class="col-12">
            <div class="card bg-light">
                <div class="card-body">
                    <h3 class="fw-bold mb-4 text-center">نصائح عامة للسفر</h3>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-passport text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold">تحقق من الوثائق</h6>
                                    <p class="mb-0">تأكد من صحة جواز السفر والتأشيرة قبل السفر</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-shield-alt text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold">التأمين الصحي</h6>
                                    <p class="mb-0">احرص على الحصول على تأمين صحي شامل</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-suitcase text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold">حقائب السفر</h6>
                                    <p class="mb-0">احزم الأساسيات فقط وتجنب الوزن الزائد</p>
                                </div>
                            </div>
                        </div>
                        <div class="col-md-6 mb-3">
                            <div class="d-flex">
                                <i class="fas fa-money-bill text-primary fa-2x me-3"></i>
                                <div>
                                    <h6 class="fw-bold">الميزانية</h6>
                                    <p class="mb-0">خطط لميزانيتك مسبقاً واحتفظ بمبلغ للطوارئ</p>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

@section('styles')
<style>
.hover-card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.hover-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 25px rgba(0,0,0,0.15) !important;
}

.recommendation-content {
    font-size: 1.1rem;
    line-height: 1.7;
    color: #333;
}

.bg-gradient-primary {
    background: linear-gradient(135deg, #007bff 0%, #0056b3 100%);
}

.card-img-top {
    transition: transform 0.3s ease;
}

.hover-card:hover .card-img-top {
    transform: scale(1.05);
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const filter = document.getElementById('destinationFilter');
    const container = document.getElementById('recommendationsContainer');
    const noResults = document.getElementById('noResultsMessage');
    
    if (filter) {
        filter.addEventListener('change', function() {
            const selectedValue = this.value;
            const items = container.querySelectorAll('.recommendation-item');
            let visibleCount = 0;
            
            items.forEach(function(item) {
                const itemDestination = item.getAttribute('data-destination');
                
                if (selectedValue === '' || itemDestination === selectedValue) {
                    item.style.display = 'block';
                    visibleCount++;
                } else {
                    item.style.display = 'none';
                }
            });
            
            // Show/hide no results message
            if (visibleCount === 0) {
                container.style.display = 'none';
                noResults.style.display = 'block';
            } else {
                container.style.display = 'flex';
                noResults.style.display = 'none';
            }
        });
    }
});
</script>
@endsection
@endsection
