@props(['product'])

<div class="card h-100">
    <a href="{{ route('products.show', $product->slug) }}">
        @if ($product->image)
            <img src="{{ asset('storage/products/' . $product->image) }}"
                 class="card-img-top"
                 style="height: 180px; object-fit: cover;">
        @else
            <img src="{{ asset('images/default.png') }}"
                 class="card-img-top"
                 style="height: 180px; object-fit: cover;">
        @endif
    </a>

    <div class="card-body">
        <h5 class="card-title">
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

            <p class="text-muted text-decoration-line-through">
                {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
        @else
            <p class="text-danger fw-bold">
                {{ number_format($product->price, 0, ',', '.') }} đ
            </p>
        @endif

        <div class="d-flex gap-2 mt-3">
            <form action="{{ route('cart.buyNow', $product->id) }}"
                  method="POST"
                  class="flex-grow-1">
                @csrf
                <button type="submit" class="btn btn-danger w-100">
                    <i class="bi bi-cart-check"></i> Mua ngay
                </button>
            </form>
            <a href="{{ route('products.show', $product->slug) }}" class="btn btn-outline-secondary">
                <i class="bi bi-eye"></i>
            </a>
        </div>
    </div>
</div>