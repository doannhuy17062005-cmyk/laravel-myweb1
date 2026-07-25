@extends('client.layouts.app')

@section('title', 'Tìm kiếm')

@section('content')
    <h2 class="mb-3">Kết quả tìm kiếm: {{ $q }}</h2>

    <!-- Price Filter -->
    <div class="mb-4 bg-white p-3 rounded border shadow-sm">
        <form action="{{ route('products.search') }}" method="GET" class="d-flex align-items-end gap-3 flex-wrap">
            <input type="hidden" name="q" value="{{ $q }}">
            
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
                    <a href="{{ route('products.search', ['q' => $q]) }}" class="btn btn-outline-secondary ms-2">Bỏ lọc</a>
                @endif
            </div>
        </form>
    </div>

    @if ($products->count() == 0)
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

        {{ $products->appends(['q' => $q])->links() }}
    @endif
@endsection