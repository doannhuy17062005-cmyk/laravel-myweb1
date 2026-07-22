@extends('client.layouts.app')

@section('title', 'Thanh toán')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <h2 class="mb-4 text-uppercase border-bottom pb-2">Thanh toán đơn hàng</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (session('success'))
        <div class="text-center py-5">
            <i class="bi bi-check-circle text-success" style="font-size: 5rem;"></i>
            <h3 class="mt-3 text-success">Đặt hàng thành công!</h3>
            <p>Cảm ơn bạn đã mua sắm tại cửa hàng chúng tôi. Đơn hàng của bạn đang được xử lý.</p>
            <a href="{{ route('home') }}" class="btn btn-primary mt-3"><i class="bi bi-arrow-left"></i> Tiếp tục mua sắm</a>
        </div>
    @elseif (empty($checkoutCart))
        <div class="alert alert-warning">
            Không có sản phẩm nào để thanh toán
        </div>
    @else
        <div class="row">
            <div class="col-md-7">
                <h4 class="mb-3">Thông tin giao hàng</h4>
                <form action="{{ route('cart.postCheckout') }}" method="POST" id="checkout-form">
                    @csrf

                    <div class="mb-3">
                        <label for="fullname" class="form-label">Họ tên <span class="text-danger">*</span></label>
                        <input type="text"
                               name="fullname"
                               id="fullname"
                               class="form-control"
                               placeholder="Nhập họ tên đầy đủ"
                               value="{{ old('fullname') }}">
                    </div>

                    <div class="mb-3">
                        <label for="phone" class="form-label">Số điện thoại <span class="text-danger">*</span></label>
                        <input type="text"
                               name="phone"
                               id="phone"
                               class="form-control"
                               placeholder="Nhập số điện thoại"
                               value="{{ old('phone') }}">
                    </div>

                    <div class="mb-3">
                        <label for="address" class="form-label">Địa chỉ giao hàng <span class="text-danger">*</span></label>
                        <textarea name="address"
                               id="address"
                               class="form-control"
                               rows="3"
                               placeholder="Nhập địa chỉ nhận hàng chi tiết">{{ old('address') }}</textarea>
                    </div>

                    <button type="submit" class="btn btn-success btn-lg mt-3 w-100">
                        <i class="bi bi-check-circle"></i> Đặt hàng ngay
                    </button>
                </form>
            </div>
            <div class="col-md-5">
                <div class="card bg-light">
                    <div class="card-header bg-dark text-white">
                        <h5 class="mb-0">Đơn hàng của bạn</h5>
                    </div>
                    <div class="card-body">
                        <ul class="list-group list-group-flush mb-3">
                            @php $total = 0; @endphp
                            @foreach($checkoutCart as $item)
                                @php $total += $item['price'] * $item['quantity']; @endphp
                                <li class="list-group-item d-flex justify-content-between lh-sm bg-transparent px-0">
                                    <div>
                                        <h6 class="my-0">{{ $item['proname'] }}</h6>
                                        <small class="text-muted">Số lượng: {{ $item['quantity'] }}</small>
                                    </div>
                                    <span class="text-muted">{{ number_format($item['price'] * $item['quantity'], 0, ',', '.') }} đ</span>
                                </li>
                            @endforeach
                        </ul>
                        
                        <div class="d-flex justify-content-between align-items-center border-top pt-3">
                            <span class="fs-5 fw-bold">Tổng cộng:</span>
                            <span class="fs-4 text-danger fw-bold">{{ number_format($total, 0, ',', '.') }} đ</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @endif
</div>
@endsection