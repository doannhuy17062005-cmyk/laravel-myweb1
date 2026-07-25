@extends('client.layouts.app')

@section('title', 'Đơn hàng của tôi')

@section('content')
    <div class="bg-white p-4 rounded shadow-sm">
        <h2 class="mb-4 text-uppercase border-bottom pb-2">Đơn hàng của tôi</h2>

        @if ($orders->isEmpty())
            <div class="alert alert-info text-center">
                Bạn chưa có đơn hàng nào. <a href="{{ route('home') }}" class="alert-link">Tiếp tục mua sắm</a>
            </div>
        @else
            <div class="table-responsive">
                <table class="table table-bordered table-hover align-middle">
                    <thead class="table-light text-center">
                        <tr>
                            <th>Mã đơn</th>
                            <th>Ngày đặt</th>
                            <th>Tổng tiền</th>
                            <th>Trạng thái</th>
                            <th>Hành động</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($orders as $order)
                            <tr class="text-center">
                                <td><strong>#{{ $order->id }}</strong></td>
                                <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
                                <td class="text-danger fw-bold">{{ number_format($order->total, 0, ',', '.') }} đ</td>
                                <td>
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
                                </td>
                                <td>
                                    <a href="{{ route('client.orders.show', $order->id) }}" class="btn btn-outline-info btn-sm">
                                        <i class="bi bi-eye"></i> Xem chi tiết
                                    </a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>

            <div class="d-flex justify-content-center mt-4">
                {{ $orders->links('pagination::bootstrap-5') }}
            </div>
        @endif

        @if(isset($notifications) && $notifications->isNotEmpty())
            <div class="mt-5">
                <h4 class="mb-3 text-uppercase text-theme-pink border-bottom pb-2">
                    <i class="bi bi-bell-fill"></i> Thông báo từ quản trị viên
                </h4>
                @foreach($notifications as $notification)
                    <div class="alert alert-warning border border-warning shadow-sm">
                        <div class="d-flex justify-content-between align-items-center mb-2">
                            <strong><i class="bi bi-chat-square-quote"></i> Phản hồi liên hệ: {{ $notification->subject }}</strong>
                            <small class="text-muted">{{ \Carbon\Carbon::parse($notification->replied_at)->format('d/m/Y H:i') }}</small>
                        </div>
                        <p class="mb-2"><strong>Bạn:</strong> {{ Str::limit($notification->message, 100) }}</p>
                        <hr>
                        <p class="mb-0 text-dark"><strong>Admin:</strong> {!! nl2br(e($notification->reply)) !!}</p>
                    </div>
                @endforeach
            </div>
        @endif
    </div>
@endsection
