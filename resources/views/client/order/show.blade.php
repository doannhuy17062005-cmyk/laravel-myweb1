@extends('client.layouts.app')

@section('title', 'Chi tiết đơn hàng #' . $order->id)

@section('content')
    <div class="bg-white p-4 rounded shadow-sm">
        <div class="d-flex justify-content-between align-items-center mb-4 border-bottom pb-2">
            <h2 class="text-uppercase mb-0">Chi tiết đơn hàng #{{ $order->id }}</h2>
            <a href="{{ route('client.orders') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left"></i> Quay lại
            </a>
        </div>

        <div class="row mb-4">
            <div class="col-md-6">
                <h5 class="fw-bold">Thông tin người nhận</h5>
                <p class="mb-1"><strong>Họ tên:</strong> {{ $order->customer->fullname }}</p>
                <p class="mb-1"><strong>Số điện thoại:</strong> {{ $order->customer->phone }}</p>
                <p class="mb-1"><strong>Địa chỉ:</strong> {{ $order->customer->address }}</p>
            </div>
            <div class="col-md-6 text-md-end">
                <h5 class="fw-bold">Trạng thái đơn hàng</h5>
                <p class="mb-1"><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i') }}</p>
                <p class="mb-1"><strong>Trạng thái:</strong> 
                    @if ($order->status == 0)
                        <span class="badge bg-warning text-dark">Đang chờ xử lý</span>
                    @elseif ($order->status == 1)
                        <span class="badge bg-primary">Đã xác nhận</span>
                    @elseif ($order->status == 2)
                        <span class="badge bg-info text-dark">Đang giao hàng</span>
                    @elseif ($order->status == 3)
                        <span class="badge bg-success">Đã giao thành công</span>
                    @else
                        <span class="badge bg-danger">Đã hủy</span>
                    @endif
                </p>
            </div>
        </div>

        <h5 class="fw-bold mb-3">Danh sách sản phẩm</h5>
        <div class="table-responsive">
            <table class="table table-bordered align-middle">
                <thead class="table-light text-center">
                    <tr>
                        <th>STT</th>
                        <th>Ảnh</th>
                        <th>Tên sản phẩm</th>
                        <th>Đơn giá</th>
                        <th>Số lượng</th>
                        <th>Thành tiền</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($order->items as $index => $item)
                        <tr class="text-center">
                            <td>{{ $index + 1 }}</td>
                            <td>
                                @if ($item->product && $item->product->image && file_exists(public_path('storage/products/' . $item->product->image)))
                                    <img src="{{ asset('storage/products/' . $item->product->image) }}" width="60" class="img-thumbnail">
                                @else
                                    <img src="{{ asset('images/default.png') }}" width="60" class="img-thumbnail">
                                @endif
                            </td>
                            <td class="text-start">
                                @if ($item->product)
                                    <a href="{{ route('products.show', $item->product->slug) }}" class="text-decoration-none text-dark fw-bold">
                                        {{ $item->product->productname }}
                                    </a>
                                @else
                                    Sản phẩm không còn tồn tại
                                @endif
                            </td>
                            <td>{{ number_format($item->price, 0, ',', '.') }} đ</td>
                            <td>{{ $item->quantity }}</td>
                            <td class="text-danger fw-bold">{{ number_format($item->total, 0, ',', '.') }} đ</td>
                        </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr>
                        <td colspan="5" class="text-end fw-bold fs-5">Tổng cộng:</td>
                        <td class="text-center text-danger fw-bold fs-5">{{ number_format($order->total, 0, ',', '.') }} đ</td>
                    </tr>
                </tfoot>
            </table>
        </div>
    </div>
@endsection
