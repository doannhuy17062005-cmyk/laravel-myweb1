@extends('client.layouts.app')

@section('title', 'Trang chủ')

@section('content')

<!-- Banner Slider -->
<div class="home-slider mb-5">
    <div><img src="https://picsum.photos/1200/400?random=1" alt="Banner 1" class="w-100 rounded"></div>
    <div><img src="https://picsum.photos/1200/400?random=2" alt="Banner 2" class="w-100 rounded"></div>
    <div><img src="https://picsum.photos/1200/400?random=3" alt="Banner 3" class="w-100 rounded"></div>
</div>

<h2 class="section-title text-center mb-4"><span class="bg-white px-3 border border-dark rounded shadow-sm">SON MÔI MỚI NHẤT</span></h2>

<div class="row">
    @foreach ($latestProducts as $product)
    <div class="col-md-3 mb-4">
        <x-client.product-card :product="$product" />
    </div>
    @endforeach
</div>

<h2 class="section-title text-center mt-5 mb-4"><span class="bg-white px-3 border border-dark rounded shadow-sm">SON MÔI ĐANG GIẢM GIÁ</span></h2>

<div class="row">
    @foreach ($discountProducts as $product)
    <div class="col-md-3 mb-4">
        <x-client.product-card :product="$product" />
    </div>
    @endforeach
</div>

@push('scripts')
<script>
    $(document).ready(function(){
      $('.home-slider').slick({
        dots: true,
        infinite: true,
        speed: 500,
        fade: true,
        cssEase: 'linear',
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: false
      });
    });
</script>
@endpush
@endsection