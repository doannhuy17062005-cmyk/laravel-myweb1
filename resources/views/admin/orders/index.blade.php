@extends('admin.layouts.admin')

@section('title', 'Đơn hàng')

@section('content')
<h2 class="mb-3">DANH SÁCH ĐƠN HÀNG</h2>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
        <tr>
            <th>STT</th>
            <th>Mã đơn</th>
            <th>Khách hàng</th>
            <th>Tổng tiền</th>
            <th>Ngày đặt</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>
    </thead>

    <tbody>
        @foreach($orders as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>#{{ $item->id }}</td>
            <td>{{ $item->customer->fullname ?? 'N/A' }}</td>
            <td>{{ number_format($item->total, 0, ',', '.') }} VNĐ</td>
            <td>{{ $item->created_at->format('d/m/Y H:i') }}</td>
            <td>
                @if($item->status == 0)
                <span class="badge bg-warning text-dark">Chờ xác nhận</span>
                @elseif($item->status == 1)
                <span class="badge bg-primary">Đang xử lý</span>
                @elseif($item->status == 2)
                <span class="badge bg-info text-dark">Đang giao hàng</span>
                @elseif($item->status == 3)
                <span class="badge bg-success">Đã giao</span>
                @elseif($item->status == 4)
                <span class="badge bg-danger">Đã hủy</span>
                @endif
            </td>
            <td>
                <a href="{{ route('admin.orders.show', $item->id) }}" class="btn btn-info btn-sm text-white">
                    <i class="bi bi-eye"></i> Xem chi tiết
                </a>

                <form action="{{ route('admin.orders.destroy', $item->id) }}"
                    method="POST"
                    style="display:inline-block">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Bạn có chắc muốn xóa đơn hàng này không?')">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $orders->links() }}
</div>
@endsection
