@extends('admin.layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<h2 class="mb-3">SỬA SẢN PHẨM</h2>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif

    <form action="{{ route('admin.products.update',$product->id) }}"
      method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="status" value="{{ $product->status }}">

    <div class="mb-3">
        <label>Tên sản phẩm</label>
        <input type="text"
            id="productname"
            name="productname"
            class="form-control"
            value="{{ old('productname', $product->productname) }}">
    </div>

    <div class="mb-3">
        <label>Slug</label>
        <input type="text"
       id="slug"
       name="slug"
       class="form-control"
       value="{{ old('slug', $product->slug) }}">
    </div>

    <div class="mb-3">
        <label>Giá</label>
        <input type="number"
       name="price"
       class="form-control"
       value="{{ old('price', $product->price) }}">
    </div>
    <div class="mb-3">
        <label class="form-label">Giá khuyến mãi</label>
        <input type="number" name="pricediscount" class="form-control"
            value="{{ old('pricediscount', $product->pricediscount) }}">
    </div>
    <div class="mb-3">
        <label>Loại</label>
        <select name="cateid" class="form-control">
            @foreach($categories as $category)
                <option value="{{ $category->cateid }}"
                    {{ old('cateid', $product->cateid) == $category->cateid ? 'selected' : '' }}>
                    {{ $category->catename }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
    <label class="form-label">Thương hiệu</label>
    <select name="brandid" class="form-select">
        <option value="">-- Chọn thương hiệu --</option>
        @foreach($brands as $brand)
            <option value="{{ $brand->id }}"
                {{ old('brandid', $product->brandid) == $brand->id ? 'selected' : '' }}>
                {{ $brand->brandname }}
            </option>
        @endforeach
    </select>
    </div>
    <div class="mb-3">
    <label class="form-label d-block">Trạng thái</label>

    <input type="radio" class="btn-check" name="status" id="active" value="1"
        {{ old('status', $product->status) == 1 ? 'checked' : '' }}>
    <label class="btn btn-outline-success" for="active">Hiển thị</label>

    <input type="radio" class="btn-check" name="status" id="inactive" value="0"
        {{ old('status', $product->status) == 0 ? 'checked' : '' }}>
    <label class="btn btn-outline-danger" for="inactive">Ẩn</label>
</div>

<div class="mb-3">
    <label class="form-label">Mô tả sản phẩm</label>
    <textarea name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
</div>
    <button type="submit" class="btn btn-primary">Cập nhật</button>
</form>
<a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
    Quay lại
</a>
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