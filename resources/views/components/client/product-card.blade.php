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

        <form action="{{ route('cart.add', $product->id) }}"
              method="POST"
              class="add-to-cart-form">
            @csrf

            <button type="submit" class="btn btn-primary w-100">
                Thêm vào giỏ hàng
            </button>
        </form>
    </div>
</div>