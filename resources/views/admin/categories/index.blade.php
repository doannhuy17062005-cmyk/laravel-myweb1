@extends('admin.layouts.admin')

@section('title', 'Loại sản phẩm')

@section('content')
@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif
<h2 class="mb-3">DANH SÁCH LOẠI SẢN PHẨM</h2>

<a href="{{ route('admin.categories.create') }}" class="btn btn-success mb-3">
    + Thêm mới
</a>
<a href="{{ route('admin.categories.trash') }}" class="btn btn-danger mb-2">
    Thùng rác
</a>

<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
        <tr>
            <th>STT</th>
            <th>Mã loại</th>
            <th>Ảnh</th>
            <th>Tên loại</th>
            <th>Slug</th>
            <th>Trạng thái</th>
            <th>Chức năng</th>
        </tr>
    </thead>

    <tbody>
        @foreach($list as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>
            <td>{{ $item->cateid }}</td>

            <td>
                @if($item->image)
                <img src="{{ asset('storage/categories/' . $item->image) }}"
                    width="80"
                    class="img-thumbnail">
                @else
                <img src="{{ asset('images/default.png') }}"
                    width="80"
                    class="img-thumbnail">
                @endif
            </td>

            <td>{{ $item->catename }}</td>
            <td>{{ $item->slug }}</td>

            <td>
                @if($item->status == 1)
                <span class="badge bg-success">Hiển thị</span>
                @else
                <span class="badge bg-danger">Ẩn</span>
                @endif
            </td>

            <td>
                <a href="{{ route('admin.categories.edit', $item->cateid) }}" class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i>
                </a>

                <form action="{{ route('admin.categories.destroy', $item->cateid) }}" method="POST" style="display: inline-block;">
                    @csrf
                    @method('DELETE')

                    <button type="submit" class="btn btn-danger btn-sm">
                        <i class="bi bi-trash"></i>
                    </button>
                </form>
            </td>
        </tr>
        @endforeach
    </tbody>
</table>

<div class="d-flex justify-content-center">
    {{ $list->links() }}
</div>

@endsection