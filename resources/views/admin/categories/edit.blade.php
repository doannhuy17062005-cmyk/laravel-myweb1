@extends('admin.layouts.admin')

@section('title', 'Sửa loại sản phẩm')

@section('content')
<h2 class="mb-3">SỬA LOẠI SẢN PHẨM</h2>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('admin.categories.update', $category->cateid) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Tên loại sản phẩm</label>
        <input type="text" id="catename" name="catename" class="form-control"
               value="{{ old('catename', $category->catename) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control"
               value="{{ old('slug', $category->slug) }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Trạng thái</label>

        <input type="radio" class="btn-check" name="status" id="active" value="1"
            {{ old('status', $category->status) == 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-success" for="active">Hiển thị</label>

        <input type="radio" class="btn-check" name="status" id="inactive" value="0"
            {{ old('status', $category->status) == 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-danger" for="inactive">Ẩn</label>
    </div>

    <button type="submit" class="btn btn-primary">Cập nhật</button>

    <a href="{{ route('admin.categories.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</form>

<script>
    document.getElementById('catename').addEventListener('keyup', function () {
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