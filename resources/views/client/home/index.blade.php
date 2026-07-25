@extends('client.layouts.app')

@section('title', 'Trang chủ')

@section('content')

<!-- Banner Slider -->
<div class="home-slider mb-5">
    @if($banners->count() > 0)
        @foreach($banners as $banner)
            <div>
                @if($banner->link)
                    <a href="{{ $banner->link }}" target="_blank">
                        <img src="{{ asset('storage/banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-100 rounded" style="max-height: 400px; object-fit: cover;">
                    </a>
                @else
                    <img src="{{ asset('storage/banners/' . $banner->image) }}" alt="{{ $banner->title }}" class="w-100 rounded" style="max-height: 400px; object-fit: cover;">
                @endif
            </div>
        @endforeach
    @else
        <div><img src="https://picsum.photos/1200/400?random=1" alt="Banner Default 1" class="w-100 rounded" style="max-height: 400px; object-fit: cover;"></div>
        <div><img src="https://picsum.photos/1200/400?random=2" alt="Banner Default 2" class="w-100 rounded" style="max-height: 400px; object-fit: cover;"></div>
    @endif
</div>

<h2 class="section-title text-center mb-4"><span class="bg-white px-3 border border-dark rounded shadow-sm">DANH MỤC SẢN PHẨM</span></h2>

<div class="category-slider mb-5 px-3">
    @foreach ($categories as $category)
    <div class="px-2">
        <a href="{{ route('products.category', $category->slug) }}" class="text-decoration-none text-dark">
            <div class="card border-0 shadow-sm text-center h-100 py-3">
                <div class="card-body d-flex flex-column align-items-center justify-content-center">
                    @if($category->image)
                        <img src="{{ asset('storage/categories/' . $category->image) }}" class="img-fluid rounded-circle mb-3" alt="{{ $category->catename }}" style="width: 120px; height: 120px; object-fit: cover;">
                    @else
                        <div class="bg-light rounded-circle d-flex align-items-center justify-content-center mb-3" style="width: 120px; height: 120px;">
                            <i class="bi bi-image text-muted fs-1"></i>
                        </div>
                    @endif
                    <h6 class="card-title fw-bold m-0">{{ $category->catename }}</h6>
                </div>
            </div>
        </a>
    </div>
    @endforeach
</div>

<div class="position-relative d-flex justify-content-center align-items-center mb-4 border-bottom pb-3">
    <h2 class="section-title mb-0 text-center"><span class="bg-white px-3 border border-dark rounded shadow-sm">SON MÔI MỚI NHẤT</span></h2>
    <a href="{{ route('products.new') }}" class="btn btn-outline-danger btn-sm rounded-pill px-3 position-absolute end-0">Xem tất cả <i class="bi bi-chevron-right"></i></a>
</div>

<div class="row">
    @foreach ($newProducts as $product)
    <div class="col-md-3 mb-4">
        <x-client.product-card :product="$product" />
    </div>
    @endforeach
</div>

<h2 class="section-title text-center mt-5 mb-4"><span class="bg-white px-3 border border-dark rounded shadow-sm">SON MÔI ĐANG GIẢM GIÁ</span></h2>

<div class="row">
    @foreach ($saleProducts as $product)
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

      $('.category-slider').slick({
        dots: false,
        infinite: true,
        speed: 500,
        slidesToShow: 5,
        slidesToScroll: 1,
        autoplay: true,
        autoplaySpeed: 3000,
        arrows: true,
        prevArrow: '<button type="button" class="slick-prev text-dark fs-4" style="left: -25px; z-index: 1;"><i class="bi bi-chevron-left"></i></button>',
        nextArrow: '<button type="button" class="slick-next text-dark fs-4" style="right: -25px; z-index: 1;"><i class="bi bi-chevron-right"></i></button>',
        responsive: [
          {
            breakpoint: 1024,
            settings: {
              slidesToShow: 4,
              slidesToScroll: 1,
            }
          },
          {
            breakpoint: 768,
            settings: {
              slidesToShow: 3,
              slidesToScroll: 1
            }
          },
          {
            breakpoint: 576,
            settings: {
              slidesToShow: 2,
              slidesToScroll: 1
            }
          }
        ]
      });
    });
</script>
@endpush
@endsection