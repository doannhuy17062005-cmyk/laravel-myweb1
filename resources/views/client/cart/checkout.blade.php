@extends('client.layouts.app')

@section('title', 'Thanh toán')

@section('content')
    <h2 class="mb-3">Thanh toán</h2>

    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @if (empty($cart))
        <div class="alert alert-warning">
            Giỏ hàng đang trống
        </div>
    @else
        <form action="{{ route('cart.postCheckout') }}" method="POST" class="w-50">
            @csrf

            <div class="mb-3">
                <label for="fullname">Họ tên</label>
                <input type="text"
                       name="fullname"
                       id="fullname"
                       class="form-control"
                       value="{{ old('fullname') }}">
            </div>

            <div class="mb-3">
                <label for="phone">Số điện thoại</label>
                <input type="text"
                       name="phone"
                       id="phone"
                       class="form-control"
                       value="{{ old('phone') }}">
            </div>

            <div class="mb-3">
                <label for="address">Địa chỉ</label>
                <input type="text"
                       name="address"
                       id="address"
                       class="form-control"
                       value="{{ old('address') }}">
            </div>

            <button type="submit" class="btn btn-primary">
                Đặt hàng
            </button>
        </form>
    @endif
@endsection