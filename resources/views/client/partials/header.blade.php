@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<div class="top-header py-3">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <div class="brand-logo">Lip Beauty</div>
        </a>

        <form action="{{ route('products.search') }}" method="GET" class="d-flex w-50">
            <input type="text"
                   name="q"
                   class="form-control"
                   placeholder="Tìm son môi, thương hiệu..."
                   value="{{ request('q') }}">

            <button class="btn btn-danger ms-2" type="submit">
                Tìm
            </button>
        </form>

        <a href="{{ route('cart.index') }}" class="btn btn-outline-danger">
            Giỏ hàng
            <span id="cart-count" class="badge bg-danger">{{ $cartCount }}</span>
        </a>
    </div>
</div>