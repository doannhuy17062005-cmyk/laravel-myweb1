@extends('client.layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
    <div class="bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4 text-uppercase border-bottom pb-2">Giỏ hàng của bạn</h2>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        @if (session('error'))
            <div class="alert alert-danger">
                {{ session('error') }}
            </div>
        @endif

        @if (empty($cart))
            <div class="alert alert-warning text-center">
                <i class="bi bi-cart-x fs-1 d-block mb-2"></i>
                Giỏ hàng đang trống. <a href="{{ route('home') }}" class="alert-link">Tiếp tục mua sắm</a>
            </div>
        @else
            <form action="{{ route('cart.checkout') }}" method="GET" id="cart-form">
                <div class="mb-3 d-flex justify-content-between align-items-center">
                    <div>
                        <button type="button" class="btn btn-outline-danger btn-sm" id="btn-delete-selected">
                            <i class="bi bi-trash"></i> Xóa đã chọn
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-bordered table-hover align-middle">
                        <thead class="table-light text-center">
                            <tr>
                                <th><input type="checkbox" class="form-check-input" id="check-all"></th>
                                <th>Ảnh</th>
                                <th>Sản phẩm</th>
                                <th>Giá</th>
                                <th>Số lượng</th>
                                <th>Thành tiền</th>
                                <th>Xóa</th>
                            </tr>
                        </thead>

                        <tbody>
                            @php $total = 0; @endphp

                            @foreach ($cart as $id => $item)
                                @php
                                    $subtotal = $item['price'] * $item['quantity'];
                                    $total += $subtotal;
                                @endphp

                                <tr id="cart-item-{{ $id }}">
                                    <td class="text-center">
                                        <input type="checkbox" class="form-check-input item-check" name="selected_items[]" value="{{ $id }}" checked>
                                    </td>
                                    <td class="text-center">
                                        @if ($item['image'] && file_exists(public_path('storage/products/' . $item['image'])))
                                            <img src="{{ asset('storage/products/' . $item['image']) }}"
                                                 width="70"
                                                 class="img-thumbnail">
                                        @else
                                            <img src="{{ asset('images/default.png') }}"
                                                 width="70"
                                                 class="img-thumbnail">
                                        @endif
                                    </td>

                                    <td><a href="{{ route('products.show', $item['slug']) }}" class="text-decoration-none text-dark fw-bold">{{ $item['proname'] }}</a></td>

                                    <td class="text-center text-danger fw-bold">{{ number_format($item['price'], 0, ',', '.') }} đ</td>

                                    <td class="text-center" style="width: 150px;">
                                        <div class="input-group input-group-sm">
                                            <button class="btn btn-outline-secondary btn-minus" type="button" data-id="{{ $id }}">-</button>
                                            <input type="number" class="form-control text-center input-qty" data-id="{{ $id }}" value="{{ $item['quantity'] }}" min="1">
                                            <button class="btn btn-outline-secondary btn-plus" type="button" data-id="{{ $id }}">+</button>
                                        </div>
                                    </td>

                                    <td class="text-center text-danger fw-bold item-total" id="item-total-{{ $id }}">{{ number_format($subtotal, 0, ',', '.') }} đ</td>
                                    
                                    <td class="text-center">
                                        <button type="button" class="btn btn-danger btn-sm btn-delete" data-id="{{ $id }}">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="d-flex justify-content-between align-items-center mt-4 p-3 bg-light rounded">
                    <a href="{{ route('home') }}" class="btn btn-outline-secondary">
                        <i class="bi bi-arrow-left"></i> Tiếp tục mua sắm
                    </a>
                    <div class="text-end">
                        <h4 class="mb-3">
                            Tổng tiền: <span class="text-danger fw-bold" id="cart-total">{{ number_format($total, 0, ',', '.') }} đ</span>
                        </h4>
                        <button type="submit" class="btn btn-success btn-lg px-5">
                            <i class="bi bi-credit-card"></i> Đặt hàng
                        </button>
                    </div>
                </div>
            </form>
        @endif
    </div>

    @push('scripts')
    <script>
        $(document).ready(function() {
            // CSRF Token setup for AJAX
            $.ajaxSetup({
                headers: {
                    'X-CSRF-TOKEN': $('meta[name="csrf-token"]').attr('content')
                }
            });

            // Update quantity
            function updateCart(id, qty) {
                $.ajax({
                    url: '{{ route("cart.updateAjax") }}',
                    type: 'POST',
                    data: { id: id, quantity: qty },
                    success: function(res) {
                        if(res.status) {
                            $('#item-total-' + id).text(res.item_total);
                            recalculateTotal();
                            let cartCount = document.getElementById('cart-count');
                            if (cartCount) cartCount.innerText = res.cartCount;
                        }
                    }
                });
            }

            // Remove cart item
            function removeCart(ids) {
                $.ajax({
                    url: '{{ route("cart.removeAjax") }}',
                    type: 'POST',
                    data: { ids: ids },
                    success: function(res) {
                        if(res.status) {
                            if(Array.isArray(ids)) {
                                ids.forEach(id => $('#cart-item-' + id).remove());
                            } else {
                                $('#cart-item-' + ids).remove();
                            }
                            recalculateTotal();
                            let cartCount = document.getElementById('cart-count');
                            if (cartCount) cartCount.innerText = res.cartCount;
                            
                            if($('.item-check').length === 0) {
                                location.reload(); // Reload to show empty cart message
                            }
                        }
                    }
                });
            }

            // Recalculate total based on checked items
            function recalculateTotal() {
                let total = 0;
                $('.item-check:checked').each(function() {
                    let id = $(this).val();
                    // Lấy text của thành tiền (xóa " đ" và dấu chấm)
                    let itemTotalText = $('#item-total-' + id).text().replace(/[^0-9]/g, '');
                    total += parseInt(itemTotalText);
                });
                
                // Format total
                let formattedTotal = new Intl.NumberFormat('vi-VN').format(total) + ' đ';
                $('#cart-total').text(formattedTotal);
            }

            $('.btn-minus').click(function() {
                let id = $(this).data('id');
                let input = $('input.input-qty[data-id="' + id + '"]');
                let qty = parseInt(input.val()) - 1;
                if(qty >= 1) {
                    input.val(qty);
                    updateCart(id, qty);
                }
            });

            $('.btn-plus').click(function() {
                let id = $(this).data('id');
                let input = $('input.input-qty[data-id="' + id + '"]');
                let qty = parseInt(input.val()) + 1;
                input.val(qty);
                updateCart(id, qty);
            });

            $('input.input-qty').change(function() {
                let id = $(this).data('id');
                let qty = parseInt($(this).val());
                if(qty >= 1) {
                    updateCart(id, qty);
                } else {
                    $(this).val(1);
                    updateCart(id, 1);
                }
            });

            $('.btn-delete').click(function() {
                let id = $(this).data('id');
                Swal.fire({
                    title: 'Bạn có chắc chắn?',
                    text: "Sản phẩm sẽ bị xóa khỏi giỏ hàng!",
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#d33',
                    cancelButtonColor: '#3085d6',
                    confirmButtonText: 'Có, xóa!',
                    cancelButtonText: 'Hủy'
                }).then((result) => {
                    if (result.isConfirmed) {
                        removeCart(id);
                    }
                });
            });

            $('#check-all').change(function() {
                $('.item-check').prop('checked', $(this).prop('checked'));
                recalculateTotal();
            });

            $('.item-check').change(function() {
                if($('.item-check:checked').length === $('.item-check').length) {
                    $('#check-all').prop('checked', true);
                } else {
                    $('#check-all').prop('checked', false);
                }
                recalculateTotal();
            });

            $('#btn-delete-selected').click(function() {
                let ids = [];
                $('.item-check:checked').each(function() {
                    ids.push($(this).val());
                });

                if(ids.length > 0) {
                    Swal.fire({
                        title: 'Xóa các sản phẩm đã chọn?',
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonColor: '#d33',
                        cancelButtonColor: '#3085d6',
                        confirmButtonText: 'Đồng ý',
                        cancelButtonText: 'Hủy'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            removeCart(ids);
                        }
                    });
                } else {
                    Swal.fire('Thông báo', 'Vui lòng chọn sản phẩm để xóa', 'info');
                }
            });

            $('#cart-form').submit(function(e) {
                if($('.item-check:checked').length === 0) {
                    e.preventDefault();
                    Swal.fire('Thông báo', 'Vui lòng chọn ít nhất một sản phẩm để đặt hàng', 'warning');
                }
            });
        });
    </script>
    @endpush
@endsection