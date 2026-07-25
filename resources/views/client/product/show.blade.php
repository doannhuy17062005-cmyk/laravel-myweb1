@extends('client.layouts.app')

@section('title', $product->productname)

@section('content')
    <div class="product-detail-box bg-white p-4 rounded shadow-sm">
        <div class="row">
            <div class="col-md-5">
                <!-- Main Image Slider -->
                <div class="product-main-slider mb-3">
                    @if ($product->image && file_exists(public_path('storage/products/' . $product->image)))
                        <div><img src="{{ asset('storage/products/' . $product->image) }}" class="img-fluid w-100 rounded"></div>
                    @else
                        <div><img src="{{ asset('images/default.png') }}" class="img-fluid w-100 rounded"></div>
                    @endif
                    @foreach($product->images as $img)
                        @if ($img->image && file_exists(public_path('storage/products/' . $img->image)))
                            <div><img src="{{ asset('storage/products/' . $img->image) }}" class="img-fluid w-100 rounded"></div>
                        @endif
                    @endforeach
                </div>
                
                <!-- Thumbnails Slider -->
                <div class="product-nav-slider">
                    @if ($product->image && file_exists(public_path('storage/products/' . $product->image)))
                        <div class="px-1"><img src="{{ asset('storage/products/' . $product->image) }}" class="img-fluid w-100 rounded cursor-pointer" style="cursor: pointer;"></div>
                    @else
                        <div class="px-1"><img src="{{ asset('images/default.png') }}" class="img-fluid w-100 rounded cursor-pointer" style="cursor: pointer;"></div>
                    @endif
                    @foreach($product->images as $img)
                        @if ($img->image && file_exists(public_path('storage/products/' . $img->image)))
                            <div class="px-1"><img src="{{ asset('storage/products/' . $img->image) }}" class="img-fluid w-100 rounded cursor-pointer" style="cursor: pointer;"></div>
                        @endif
                    @endforeach
                </div>
            </div>

            <div class="col-md-7 ps-md-4">
                <h2 class="product-detail-title fw-bold text-dark">{{ $product->productname }}</h2>

                <div class="mb-3">
                    @if ($category)
                        <span class="badge bg-light text-dark border">
                            Danh mục: {{ $category->catename }}
                        </span>
                    @endif

                    @if ($brand)
                        <span class="badge bg-light text-dark border ms-2">
                            Thương hiệu: {{ $brand->brandname }}
                        </span>
                    @endif
                </div>

                @if ($product->pricediscount > 0)
                    <h3 class="text-danger fw-bold">
                        {{ number_format($product->pricediscount, 0, ',', '.') }} đ
                    </h3>

                    <p class="text-muted text-decoration-line-through fs-5">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </p>
                @else
                    <h3 class="text-danger fw-bold">
                        {{ number_format($product->price, 0, ',', '.') }} đ
                    </h3>
                @endif

                <div class="mt-4 mb-4 bg-light p-3 rounded">
                    <h5 class="fw-bold mb-3">Mô tả sản phẩm</h5>

                    <div class="product-description" style="max-height: 300px; overflow-y: auto;">
                        {!! $product->description !!}
                    </div>
                </div>

                <div class="mb-4 d-flex align-items-center gap-3">
                    <div>
                        <label for="quantity" class="form-label fw-bold mb-1">Số lượng</label>
                        <input type="number"
                               name="quantity"
                               id="quantity"
                               class="form-control"
                               style="width: 100px;"
                               value="1"
                               min="1"
                               data-stock="{{ $product->StockQuantity }}">
                    </div>
                    <div class="mt-4 text-muted">
                        Kho: <span id="stock-display" class="fw-bold {{ $product->StockQuantity == 0 ? 'text-danger' : 'text-success' }}">{{ $product->StockQuantity }}</span> sản phẩm
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <form action="{{ route('cart.buyNow', $product->id) }}"
                          method="POST"
                          onsubmit="return validateStockBeforeSubmit(this);">
                        @csrf
                        <input type="hidden" name="quantity" id="buy-quantity" value="1">
                        <button type="submit"
                                class="btn btn-danger px-4 py-2"
                                {{ $product->StockQuantity == 0 ? 'disabled' : '' }}>
                            <i class="bi bi-cart-check"></i> Mua ngay
                        </button>
                    </form>

                    <button type="button"
                            class="btn btn-outline-danger px-4 py-2"
                            onclick="addToCartAjax({{ $product->id }})"
                            {{ $product->StockQuantity == 0 ? 'disabled' : '' }}>
                        <i class="bi bi-cart-plus"></i> Thêm vào giỏ hàng
                    </button>
                </div>
            </div>
        </div>
    </div>

    <h3 class="mt-5 mb-4 text-center"><span class="bg-white px-3 border rounded shadow-sm text-uppercase">Sản phẩm liên quan</span></h3>

    <div class="row">
        @forelse ($relatedProducts as $item)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$item" />
            </div>
        @empty
            <div class="col-12 text-center text-muted">Không có sản phẩm liên quan.</div>
        @endforelse
    </div>

    @push('scripts')
    <script>
        $(document).ready(function(){
            $('.product-main-slider').slick({
                slidesToShow: 1,
                slidesToScroll: 1,
                arrows: false,
                fade: true,
                asNavFor: '.product-nav-slider'
            });
            $('.product-nav-slider').slick({
                slidesToShow: 4,
                slidesToScroll: 1,
                asNavFor: '.product-main-slider',
                dots: false,
                centerMode: false,
                focusOnSelect: true,
                arrows: true
            });
            
            // Limit input based on stock
            $('#quantity').on('change keyup', function() {
                let stock = parseInt($(this).data('stock'));
                let val = parseInt($(this).val());
                if (val > stock) {
                    Swal.fire({
                        icon: 'warning',
                        title: 'Thông báo!',
                        text: 'Số lượng sản phẩm trong kho không đủ!',
                    });
                    $(this).val(stock);
                }
                if (val < 1 || isNaN(val)) {
                    $(this).val(1);
                }
            });
        });

        function validateStockBeforeSubmit(form) {
            let quantity = parseInt(document.getElementById('quantity').value);
            let stock = parseInt(document.getElementById('quantity').getAttribute('data-stock'));
            
            if (quantity > stock) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Số lượng sản phẩm trong kho không đủ!',
                });
                return false;
            }
            
            document.getElementById('buy-quantity').value = quantity;
            return true;
        }

        function addToCartAjax(productId) {
            let quantity = parseInt(document.getElementById('quantity').value);
            let stock = parseInt(document.getElementById('quantity').getAttribute('data-stock'));

            if (quantity > stock) {
                Swal.fire({
                    icon: 'error',
                    title: 'Lỗi!',
                    text: 'Số lượng sản phẩm trong kho không đủ!',
                });
                return;
            }
            
            $.ajax({
                url: `/cart/add/${productId}`,
                type: 'POST',
                data: {
                    _token: $('meta[name="csrf-token"]').attr('content'),
                    quantity: quantity
                },
                success: function(response) {
                    if (response.status) {
                        Swal.fire({
                            icon: 'success',
                            title: 'Thành công!',
                            text: response.message,
                            timer: 1500,
                            showConfirmButton: false
                        });
                        // Update cart count if exists in navbar
                        let cartCount = document.getElementById('cart-count');
                        if (cartCount) {
                            cartCount.innerText = response.cartCount;
                        }
                    }
                },
                error: function(err) {
                    Swal.fire({
                        icon: 'error',
                        title: 'Lỗi!',
                        text: 'Có lỗi xảy ra khi thêm vào giỏ hàng.',
                    });
                }
            });
        }
    </script>
    @endpush
@endsection