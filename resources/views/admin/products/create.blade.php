@extends('admin.layouts.admin')

@section('title', 'Thêm sản phẩm')

@section('content')
<h2 class="mb-3">THÊM SẢN PHẨM</h2>

<form action="{{ route('admin.products.store') }}" method="POST">
    @csrf

    <input type="hidden" name="status" value="1">

    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text" id="productname" name="productname" class="form-control">
    </div>

    <div class="mb-3">
        <label>Slug</label>
        <input type="text" id="slug" name="slug" class="form-control">
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number" name="price" class="form-control">
    </div>

    <div class="mb-3">
        <label>Loại</label>
        <select name="cateid" class="form-control">
            @foreach($categories as $category)
                <option value="{{ $category->cateid }}">{{ $category->catename }}</option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label>Thương hiệu</label>
        <select name="brandid" class="form-control">
            @foreach($brands as $brand)
                <option value="{{ $brand->id }}">{{ $brand->brandname }}</option>
            @endforeach
        </select>
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>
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