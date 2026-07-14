@extends('client.layouts.app')

@section('title', 'Giỏ hàng')

@section('content')
    <h2 class="mb-3">Giỏ hàng</h2>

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
        <div class="alert alert-warning">
            Giỏ hàng đang trống
        </div>
    @else
        <table class="table table-bordered">
            <thead class="table-dark">
                <tr>
                    <th>Ảnh</th>
                    <th>Sản phẩm</th>
                    <th>Giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>

            <tbody>
                @php $total = 0; @endphp

                @foreach ($cart as $item)
                    @php
                        $subtotal = $item['price'] * $item['quantity'];
                        $total += $subtotal;
                    @endphp

                    <tr>
                        <td>
                            @if ($item['image'])
                                <img src="{{ asset('storage/products/' . $item['image']) }}"
                                     width="70"
                                     class="img-thumbnail">
                            @endif
                        </td>

                        <td>{{ $item['proname'] }}</td>

                        <td>{{ number_format($item['price'], 0, ',', '.') }} đ</td>

                        <td>{{ $item['quantity'] }}</td>

                        <td>{{ number_format($subtotal, 0, ',', '.') }} đ</td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        <h4 class="text-end">
            Tổng tiền: {{ number_format($total, 0, ',', '.') }} đ
        </h4>

        <div class="text-end">
            <a href="{{ route('cart.checkout') }}" class="btn btn-success">
                Tiến hành đặt hàng
            </a>
        </div>
    @endif
@endsection