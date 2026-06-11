@extends('admin.layouts.admin')

@section('title', 'Sửa loại sản phẩm')

@section('content')
<h2 class="mb-3">SỬA LOẠI SẢN PHẨM</h2>

<form action="{{ route('admin.categories.update', $category->cateid) }}" method="POST">
    @csrf
    @method('PUT')

    <input type="hidden" name="status" value="{{ $category->status }}">

    <div class="mb-3">
        <label>Tên loại sản phẩm</label>
        <input type="text" id="catename" name="catename" class="form-control" value="{{ $category->catename }}">
    </div>

    <div class="mb-3">
        <label>Slug</label>
        <input type="text" id="slug" name="slug" class="form-control" value="{{ $category->slug }}">
    </div>

    <button type="submit" class="btn btn-primary">
        Cập nhật
    </button>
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