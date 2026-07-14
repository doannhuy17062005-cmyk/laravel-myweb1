@extends('client.layouts.app')

@section('title', $product->productname)

@section('content')
    <div class="product-detail-box">
        <div class="row">
            <div class="col-md-5">
                @if ($product->image)
                    <img src="{{ asset('storage/products/' . $product->image) }}"
                         class="img-fluid product-detail-img">
                @else
                    <img src="{{ asset('images/default.png') }}"
                         class="img-fluid product-detail-img">
                @endif
            </div>

            <div class="col-md-7">
                <h2 class="product-detail-title">{{ $product->productname }}</h2>

                <div class="mb-3">
                    @if ($category)
                        <span class="badge bg-light text-dark border">
                            Danh mục: {{ $category->catename }}
                        </span>
                    @endif

                    @if ($brand)
                        <span class="badge bg-light text-dark border">
                            Thương hiệu: {{ $brand->brandname }}
                        </span>
                    @endif
                </div>

                @if ($product->pricediscount > 0)
                    <h4 class="text-danger fw-bold">
                        {{ number_format($product->pricediscount, 0, ',', '.') }} đ
                    </h4>

                    <p class="text-muted text-decoration-line-through">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </p>
                @else
                    <h4 class="text-danger fw-bold">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </h4>
                @endif

                <div class="mt-3 mb-3">
                    <h5>Mô tả sản phẩm</h5>

                    <div class="product-description">
                        {!! $product->description !!}
                    </div>
                </div>

                <div class="mb-3">
                    <label for="quantity" class="form-label">Số lượng</label>
                    <input type="number"
                           name="quantity"
                           id="quantity"
                           class="form-control w-25"
                           value="1"
                           min="1">
                </div>

                <div class="d-flex gap-2">
                    <form action="{{ route('cart.add', $product->id) }}"
                          method="POST">
                        @csrf

                        <input type="hidden" name="quantity" id="add-quantity" value="1">

                        <button type="submit"
                                class="btn btn-outline-danger"
                                onclick="document.getElementById('add-quantity').value = document.getElementById('quantity').value">
                            Thêm vào giỏ hàng
                        </button>
                    </form>

                    <form action="{{ route('cart.buyNow', $product->id) }}"
                          method="POST">
                        @csrf

                        <input type="hidden" name="quantity" id="buy-quantity" value="1">

                        <button type="submit"
                                class="btn btn-danger"
                                onclick="document.getElementById('buy-quantity').value = document.getElementById('quantity').value">
                            Mua ngay
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-5 mb-3">Sản phẩm liên quan</h3>

    <div class="row">
        @foreach ($relatedProducts as $item)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$item" />
            </div>
        @endforeach
    </div>
@endsection