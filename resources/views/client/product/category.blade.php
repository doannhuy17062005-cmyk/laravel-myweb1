@extends('client.layouts.app')

@section('title', isset($pageTitle) ? $pageTitle : 'Danh mục sản phẩm')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="text-uppercase mb-0">{{ isset($pageTitle) ? $pageTitle : 'Danh mục sản phẩm' }}</h2>
        <a href="{{ route('home') }}" class="btn btn-outline-danger">
            <i class="bi bi-arrow-left me-1"></i> Quay lại trang chủ
        </a>
    </div>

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

        {{ $products->links() }}
    @endif
@endsection