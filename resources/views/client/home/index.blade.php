@extends('client.layouts.app')

@section('title', 'Trang chủ')

@section('content')
<h2 class="section-title">Son môi mới nhất</h2>

<div class="row">
    @foreach ($latestProducts as $product)
    <div class="col-md-3 mb-4">
        <x-client.product-card :product="$product" />
    </div>
    @endforeach
</div>

<h2 class="section-title mt-4">Son môi đang giảm giá</h2>

<div class="row">
    @foreach ($discountProducts as $product)
    <div class="col-md-3 mb-4">
        <x-client.product-card :product="$product" />
    </div>
    @endforeach
</div>
@endsection