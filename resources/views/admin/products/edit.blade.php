@extends('admin.layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<h2 class="mb-3">SỬA SẢN PHẨM</h2>

<form action="{{ route('admin.products.update', $product->id) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="status" value="{{ $product->status }}">

    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" id="productname" name="productname" class="form-control" value="{{ $product->productname }}">
    </div>

    <div class="mb-3">
        <label>Slug</label>
        <input type="text" id="slug" name="slug" class="form-control" value="{{ $product->slug }}">
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" class="form-control" value="{{ $product->price }}">
    </div>

    <div class="mb-3">
        <label>Loại</label>
        <select name="cateid" class="form-control">
            @foreach($categories as $category)
                <option value="{{ $category->cateid }}" {{ $product->cateid == $category->cateid ? 'selected' : '' }}>
                    {{ $category->catename }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Thương hiệu</label>
        <select name="brandid" class="form-control">
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}" {{ $product->brandid == $brand->id ? 'selected' : '' }}>
                    {{ $brand->brandname }}
                </option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>

<script>
    document.getElementById('productname').addEventListener('keyup', function () {
        let text = this.value;

        text = text.toLowerCase()
            .normalize('NFD')
            .replace(/[\u0300-\u036f]/g, '')
            .replace(/đ/g, 'd')
            .replace(/Đ/g, 'D')
            .replace(/[^a-z0-9 ]/g, '')
            .replace(/\s+/g, '-');

        document.getElementById('slug').value = text;
    });
</script>
@endsection