@extends('admin.layouts.admin')

@section('title', 'Chi tiết đơn hàng')

@section('content')
<h2 class="mb-3">CHI TIẾT ĐƠN HÀNG #{{ $order->id }}</h2>

<a href="{{ route('admin.orders.index') }}" class="btn btn-secondary mb-3"><i class="bi bi-arrow-left"></i> Quay lại</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<div class="row">
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                Thông tin khách hàng
            </div>
            <div class="card-body">
                <p><strong>Họ tên:</strong> {{ $order->customer->fullname ?? 'N/A' }}</p>
                <p><strong>Số điện thoại:</strong> {{ $order->customer->phone ?? 'N/A' }}</p>
                <p><strong>Địa chỉ:</strong> {{ $order->customer->address ?? 'N/A' }}</p>
                <p><strong>Ngày đặt:</strong> {{ $order->created_at->format('d/m/Y H:i:s') }}</p>
            </div>
        </div>
    </div>
    
    <div class="col-md-6">
        <div class="card mb-4">
            <div class="card-header bg-dark text-white">
                Cập nhật trạng thái đơn hàng
            </div>
            <div class="card-body">
                <form action="{{ route('admin.orders.update', $order->id) }}" method="POST">
                    @csrf
                    @method('PUT')
                    <div class="mb-3">
                        <select name="status" class="form-select">
                            <option value="0" {{ $order->status == 0 ? 'selected' : '' }}>Chờ xác nhận</option>
                            <option value="1" {{ $order->status == 1 ? 'selected' : '' }}>Đang xử lý</option>
                            <option value="2" {{ $order->status == 2 ? 'selected' : '' }}>Đang giao hàng</option>
                            <option value="3" {{ $order->status == 3 ? 'selected' : '' }}>Đã giao</option>
                            <option value="4" {{ $order->status == 4 ? 'selected' : '' }}>Đã hủy</option>
                        </select>
                    </div>
                    <button type="submit" class="btn btn-primary">Cập nhật</button>
                </form>
            </div>
        </div>
    </div>
</div>

<div class="card">
    <div class="card-header bg-dark text-white">
        Danh sách sản phẩm
    </div>
    <div class="card-body">
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>STT</th>
                    <th>Hình ảnh</th>
                    <th>Tên sản phẩm</th>
                    <th>Đơn giá</th>
                    <th>Số lượng</th>
                    <th>Thành tiền</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td>{{ $loop->iteration }}</td>
                    <td>
                        @if($item->product && $item->product->image && file_exists(public_path('storage/products/' . $item->product->image)))
                            <img src="{{ asset('storage/products/' . $item->product->image) }}" width="60" alt="{{ $item->product->productname }}">
                        @else
                            <img src="{{ asset('images/default.png') }}" width="60">
                        @endif
                    </td>
                    <td>{{ $item->product ? $item->product->productname : 'Sản phẩm đã bị xóa' }}</td>
                    <td>{{ number_format($item->price, 0, ',', '.') }} VNĐ</td>
                    <td>{{ $item->quantity }}</td>
                    <td>{{ number_format($item->total, 0, ',', '.') }} VNĐ</td>
                </tr>
                @endforeach
                <tr>
                    <td colspan="5" class="text-end text-danger fs-5"><strong>Tổng tiền đơn hàng:</strong></td>
                    <td class="text-danger fs-5"><strong>{{ number_format($order->total, 0, ',', '.') }} VNĐ</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

@endsection
