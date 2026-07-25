@php
    $cartCount = collect(session('cart', []))->sum('quantity');
@endphp

<div class="top-header py-3 bg-white shadow-sm sticky-top">
    <div class="container d-flex align-items-center justify-content-between">
        <a href="{{ route('home') }}" class="text-decoration-none">
            <div class="brand-logo text-danger fw-bold fs-3"><i class="bi bi-suit-heart-fill"></i> Lip Beauty</div>
        </a>

        <div class="position-relative w-50">
            <form action="{{ route('products.search') }}" method="GET" class="d-flex">
                <input type="text"
                       name="q"
                       id="search-input"
                       class="form-control rounded-pill pe-5"
                       placeholder="Tìm son môi, thương hiệu..."
                       value="{{ request('q') }}"
                       autocomplete="off">
                <button class="btn btn-danger rounded-pill position-absolute end-0 top-0 bottom-0 px-4" type="submit" style="z-index: 10;">
                    <i class="bi bi-search"></i>
                </button>
            </form>
            <div id="search-results" class="position-absolute w-100 bg-white border rounded mt-1 shadow-lg d-none" style="z-index: 1000; max-height: 400px; overflow-y: auto;">
                <!-- Results will be injected here via AJAX -->
            </div>
        </div>

        <div class="d-flex align-items-center gap-3">
            @if(Auth::guard('customer')->check())
                <div class="dropdown">
                    <a href="#" class="text-decoration-none text-dark dropdown-toggle fw-bold" data-bs-toggle="dropdown">
                        <i class="bi bi-person-circle fs-5 text-theme-pink me-1"></i> Xin chào, {{ Auth::guard('customer')->user()->fullname }}
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end shadow border-0 mt-2">
                        <li><a class="dropdown-item" href="{{ route('client.orders') }}">Đơn hàng của tôi</a></li>
                        <li><a class="dropdown-item" href="{{ route('client.password.change') }}">Đổi mật khẩu</a></li>
                        <li><a class="dropdown-item" href="{{ route('client.notifications') }}">Thông báo</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li>
                            <form action="{{ route('client.logout') }}" method="POST">
                                @csrf
                                <button class="dropdown-item text-danger" type="submit"><i class="bi bi-box-arrow-right me-2"></i>Đăng xuất</button>
                            </form>
                        </li>
                    </ul>
                </div>
            @else
                <div class="text-end">
                    <a href="{{ route('client.login') }}" class="text-decoration-none text-dark fw-bold hover-theme-pink">Đăng nhập</a>
                    <span class="text-muted mx-1">|</span>
                    <a href="{{ route('client.register') }}" class="text-decoration-none text-dark fw-bold hover-theme-pink">Đăng ký</a>
                </div>
            @endif

            <a href="{{ route('cart.index') }}" class="btn btn-outline-danger position-relative rounded-pill px-4">
                <i class="bi bi-cart3 fs-5 me-1"></i> Giỏ hàng
                <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                    {{ $cartCount }}
                    <span class="visually-hidden">sản phẩm</span>
                </span>
            </a>
        </div>
    </div>
</div>

@push('scripts')
<script>
    $(document).ready(function() {
        let searchTimeout;
        $('#search-input').on('keyup', function() {
            clearTimeout(searchTimeout);
            let q = $(this).val();
            
            if(q.length >= 2) {
                searchTimeout = setTimeout(function() {
                    $.ajax({
                        url: '{{ route("products.search") }}',
                        type: 'GET',
                        data: { q: q },
                        success: function(res) {
                            let html = '';
                            if(res.length > 0) {
                                res.forEach(product => {
                                    let img = product.image ? `/storage/products/${product.image}` : '/images/default.png';
                                    let price = new Intl.NumberFormat('vi-VN').format(product.pricediscount > 0 ? product.pricediscount : product.price) + ' đ';
                                    html += `
                                        <a href="/product/${product.slug}" class="d-flex align-items-center p-2 border-bottom text-decoration-none text-dark hover-bg-light">
                                            <img src="${img}" alt="${product.productname}" width="50" height="50" class="object-fit-cover rounded me-3">
                                            <div>
                                                <h6 class="mb-0 text-truncate" style="max-width: 300px;">${product.productname}</h6>
                                                <span class="text-danger fw-bold small">${price}</span>
                                            </div>
                                        </a>
                                    `;
                                });
                            } else {
                                html = '<div class="p-3 text-center text-muted">Không tìm thấy sản phẩm nào.</div>';
                            }
                            $('#search-results').html(html).removeClass('d-none');
                        }
                    });
                }, 500); // 500ms delay
            } else {
                $('#search-results').addClass('d-none');
            }
        });

        // Hide results when clicking outside
        $(document).on('click', function(e) {
            if(!$(e.target).closest('.position-relative').length) {
                $('#search-results').addClass('d-none');
            }
        });
        
        // Show results when focusing back on input if it has value
        $('#search-input').on('focus', function() {
            if($(this).val().length >= 2 && $('#search-results').html().trim() !== '') {
                $('#search-results').removeClass('d-none');
            }
        });
    });
</script>
<style>
    .hover-bg-light:hover {
        background-color: #f8f9fa;
    }
    .hover-theme-pink:hover {
        color: var(--theme-pink) !important;
    }
</style>
@endpush