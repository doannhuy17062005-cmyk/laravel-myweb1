@props(['product'])

<div class="card product-card h-100">
    <a href="{{ route('products.show', $product->slug) }}">
        @if ($product->image && file_exists(public_path('storage/products/' . $product->image)))
            <img src="{{ asset('storage/products/' . $product->image) }}"
                 class="card-img-top product-img">
        @else
            <img src="{{ asset('images/default.png') }}"
                 class="card-img-top product-img">
        @endif
    </a>

    <div class="card-body d-flex flex-column">
        <h5 class="card-title product-name">
            <a href="{{ route('products.show', $product->slug) }}"
               class="text-decoration-none text-dark">
                {{ $product->productname }}
            </a>
        </h5>

        @if ($product->pricediscount > 0)
            <p class="mb-1">
                <span class="text-danger fw-bold">
                    {{ number_format($product->pricediscount, 0, ',', '.') }} đ
                </span>
            </p>

            <p class="text-muted text-decoration-line-through small">
                {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
        @else
            <p class="text-danger fw-bold">
                {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
        @endif

        <div class="mt-auto d-flex gap-2">
            <a href="{{ route('products.show', $product->slug) }}"
               class="btn btn-outline-secondary w-50">
                Xem chi tiết
            </a>

            <form action="{{ route('cart.buyNow', $product->id) }}"
                  method="POST"
                  class="w-50">
                @csrf

                <button type="submit" class="btn btn-danger w-100">
                    Mua ngay
                </button>
            </form>
        </div>
    </div>
</div>