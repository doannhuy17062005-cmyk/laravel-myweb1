@extends('admin.layouts.admin')

@section('title', 'Sản phẩm')

@section('content')
<h2 class="mb-3">DANH SÁCH SẢN PHẨM</h2>
<a href="{{ route('admin.products.create') }}" class="btn btn-primary mb-2">
    <i class="bi bi-plus-circle"></i>
    Thêm mới
</a>

@if(session('success'))
<div class="alert alert-success">
    {{ session('success') }}
</div>
@endif

<table class="table table-bordered table-hover table-striped">
    <thead class="table-dark">
        <tr>
            <th>STT</th>
            <th>Tên sản phẩm</th>
            <th>Loại</th>
            <th>Thương hiệu</th>
            <th>Giá</th>
            <th>Tồn kho</th>
            <th>Ảnh</th>
            <th>Trạng thái</th>
            <th>Thao tác</th>
        </tr>
    </thead>

    <tbody>
        @foreach($list as $item)
        <tr>
            <td>{{ $loop->iteration }}</td>

            <td>{{ $item->productname }}</td>

            <td>{{ $item->category?->catename }}</td>

            <td>{{ $item->brand?->brandname }}</td>

            <td>
                {{ number_format($item->price, 0, ',', '.') }} đ
            </td>

            <td>
                {{ $item->StockQuantity }}
            </td>

            <td>
                @if($item->image && file_exists(public_path('storage/products/' . $item->image)))
                <img src="{{ asset('storage/products/' . $item->image) }}"
                    width="80"
                    class="img-thumbnail">
                @else
                <img src="{{ asset('images/default.png') }}"
                    width="80"
                    class="img-thumbnail">
                @endif
            </td>

            <td>
                @if($item->status == 1)
                <span class="badge bg-success">Hiện</span>
                @else
                <span class="badge bg-danger">Ẩn</span>
                @endif
            </td>

            <td>
                <a href="{{ route('admin.products.edit', $item->id) }}"
                    class="btn btn-warning btn-sm">
                    <i class="bi bi-pencil-square"></i>
                </a>

                <form action="{{ route('admin.products.destroy', $item->id) }}"
                    method="POST"
                    style="display:inline-block">
                    @csrf
                    @method('DELETE')

                    <button type="submit"
                        class="btn btn-danger btn-sm"
                        onclick="return confirm('Bạn có chắc muốn xóa sản phẩm này không?')">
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