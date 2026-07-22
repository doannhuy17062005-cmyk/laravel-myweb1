@extends('client.layouts.app')

@section('title', isset($pageTitle) ? $pageTitle : 'Thương hiệu sản phẩm')

@section('content')
    <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
        <h2 class="text-uppercase mb-0">{{ isset($pageTitle) ? $pageTitle : 'Thương hiệu sản phẩm' }}</h2>
    </div>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$product" />
            </div>
        @endforeach
    </div>

    {{ $products->links() }}
@endsection