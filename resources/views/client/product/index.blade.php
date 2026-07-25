@extends('client.layouts.app')

@section('title', 'Cửa hàng')

@push('styles')
<style>
    /* Category Bar Styling */
    .category-scroll-wrapper {
        position: relative;
        display: flex;
        align-items: center;
    }
    .category-scroll-container {
        display: flex;
        overflow-x: auto;
        white-space: nowrap;
        padding-bottom: 5px;
        -ms-overflow-style: none; /* IE and Edge */
        scrollbar-width: none; /* Firefox */
        align-items: center;
        gap: 15px;
        scroll-behavior: smooth;
        flex-grow: 1;
    }
    .category-scroll-container::-webkit-scrollbar {
        display: none;
    }
    .category-item {
        padding: 8px 20px;
        background-color: #fff;
        color: #333;
        border-radius: 20px;
        text-decoration: none;
        font-weight: 500;
        transition: all 0.3s ease;
        border: 1px solid #ddd;
    }
    .category-item:hover, .category-item.active {
        background-color: var(--theme-pink, #f36);
        color: #fff;
        border-color: var(--theme-pink, #f36);
    }
    .scroll-btn {
        background-color: #fff;
        border: 1px solid #ddd;
        border-radius: 50%;
        width: 36px;
        height: 36px;
        display: flex;
        align-items: center;
        justify-content: center;
        cursor: pointer;
        z-index: 10;
        color: #333;
        transition: all 0.3s ease;
    }
    .scroll-btn:hover {
        background-color: var(--theme-pink, #f36);
        color: #fff;
        border-color: var(--theme-pink, #f36);
    }
</style>
@endpush

@section('content')

    <!-- Category Bar -->
    @if(isset($categories) && $categories->count() > 0)
    <div class="mb-4 bg-light p-3 rounded category-scroll-wrapper">
        <button class="scroll-btn me-2" id="scroll-left" type="button"><i class="bi bi-chevron-left"></i></button>
        
        <div class="category-scroll-container" id="category-container">
            <a href="{{ route('shop.index', request()->except(['category', 'page'])) }}" class="category-item {{ empty($currentCategory) ? 'active' : '' }}">Tất cả</a>
            @foreach($categories as $cat)
                <a href="{{ route('shop.index', array_merge(request()->except('page'), ['category' => $cat->slug])) }}" class="category-item {{ (isset($currentCategory) && $currentCategory == $cat->slug) ? 'active' : '' }}">{{ $cat->catename }}</a>
            @endforeach
        </div>

        <button class="scroll-btn ms-2" id="scroll-right" type="button"><i class="bi bi-chevron-right"></i></button>
    </div>
    @endif

    <!-- Price Filter -->
    <div class="mb-4 bg-white p-3 rounded border shadow-sm">
        <form action="{{ route('shop.index') }}" method="GET" class="d-flex align-items-end gap-3 flex-wrap">
            @if(isset($currentCategory))
                <input type="hidden" name="category" value="{{ $currentCategory }}">
            @endif
            
            <div>
                <label class="form-label fw-bold text-muted small mb-1">Giá từ</label>
                <input type="number" name="min_price" class="form-control" placeholder="0" value="{{ $minPrice ?? '' }}" min="0">
            </div>
            <div>
                <label class="form-label fw-bold text-muted small mb-1">Đến</label>
                <input type="number" name="max_price" class="form-control" placeholder="1.000.000" value="{{ $maxPrice ?? '' }}" min="0">
            </div>
            <div>
                <button type="submit" class="btn btn-danger px-4">
                    <i class="bi bi-filter"></i> Lọc Giá
                </button>
                @if(isset($minPrice) || isset($maxPrice))
                    <a href="{{ route('shop.index', request()->except(['min_price', 'max_price', 'page'])) }}" class="btn btn-outline-secondary ms-2">Bỏ lọc</a>
                @endif
            </div>
        </form>
    </div>

    <!-- TẤT CẢ SẢN PHẨM -->
    <div class="mb-5">
        <h3 class="mb-4 text-uppercase border-bottom pb-2 border-danger text-danger">Tất Cả Sản Phẩm</h3>
        
        @if ($products->isEmpty())
            <div class="text-center py-5">
                <img src="https://cdn-icons-png.flaticon.com/512/11544/11544256.png" alt="Empty" width="150" class="mb-3 opacity-50">
                <h5 class="text-muted">Không tìm thấy sản phẩm nào phù hợp với tiêu chí của bạn</h5>
            </div>
        @else
            <div class="row">
                @foreach ($products as $product)
                    <div class="col-md-3 mb-4">
                        <x-client.product-card :product="$product" />
                    </div>
                @endforeach
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $products->links() }}
            </div>
        @endif
    </div>

    <!-- SON MÔI MỚI NHẤT -->
    @if(isset($newProducts) && $newProducts->count() > 0)
    <div class="mb-5">
        <h3 class="mb-4 text-uppercase border-bottom pb-2 border-danger text-danger">Son Môi Mới Nhất</h3>
        <div class="row">
            @foreach ($newProducts as $product)
                <div class="col-md-3 mb-4">
                    <x-client.product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </div>
    @endif

    <!-- SON MÔI ĐANG GIẢM GIÁ -->
    @if(isset($discountProducts) && $discountProducts->count() > 0)
    <div class="mb-5">
        <h3 class="mb-4 text-uppercase border-bottom pb-2 border-danger text-danger">Son Môi Đang Giảm Giá</h3>
        <div class="row">
            @foreach ($discountProducts as $product)
                <div class="col-md-3 mb-4">
                    <x-client.product-card :product="$product" />
                </div>
            @endforeach
        </div>
    </div>
    @endif

@endsection

@push('scripts')
<script>
    document.addEventListener('DOMContentLoaded', function() {
        const container = document.getElementById('category-container');
        const scrollLeftBtn = document.getElementById('scroll-left');
        const scrollRightBtn = document.getElementById('scroll-right');

        if(container && scrollLeftBtn && scrollRightBtn) {
            scrollLeftBtn.addEventListener('click', () => {
                container.scrollBy({ left: -200, behavior: 'smooth' });
            });

            scrollRightBtn.addEventListener('click', () => {
                container.scrollBy({ left: 200, behavior: 'smooth' });
            });
        }
    });
</script>
@endpush
