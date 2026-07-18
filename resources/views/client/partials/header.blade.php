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

        <a href="{{ route('cart.index') }}" class="btn btn-outline-danger position-relative rounded-pill px-4">
            <i class="bi bi-cart3 fs-5 me-1"></i> Giỏ hàng
            <span id="cart-count" class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger border border-light">
                {{ $cartCount }}
                <span class="visually-hidden">sản phẩm</span>
            </span>
        </a>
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
</style>
@endpush