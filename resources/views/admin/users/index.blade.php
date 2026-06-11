@extends('admin.layouts.admin')

@section('title', 'Người dùng')

@section('content')
<h2 class="mb-3">DANH SÁCH NGƯỜI DÙNG</h2>

<a href="{{ route('admin.users.create') }}" class="btn btn-success mb-3">
    + Thêm mới
</a>

<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
        <tr>
            <th>STT</th>
            <th>Mã người dùng</th>
            <th>Ảnh</th>
            <th>Họ tên</th>
            <th>Tên đăng nhập</th>
            <th>Email</th>
            <th>Số điện thoại</th>
            <th>Trạng thái</th>
        </tr>
    </thead>

    <tbody>
        @foreach($list as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->id }}</td>

            <td>
                <img src="{{ asset('images/default.png') }}" width="60">
            </td>

            <td>{{ $item->fullname }}</td>

            <td>{{ $item->username }}</td>

            <td>{{ $item->email }}</td>

            <td>{{ $item->phone }}</td>

            <td>
                @if($item->status == 1)
                    <span class="badge bg-success">Hiển thị</span>
                @else
                    <span class="badge bg-danger">Ẩn</span>
                @endif
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $list->links() }}
</div>
@endsection