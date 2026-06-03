@extends('admin.layouts.admin')

@section('title', 'Thêm loại sản phẩm')

@section('content')
    <h2 class="mb-3">THÊM LOẠI SẢN PHẨM</h2>

    <form action="{{ route('admin.categories.store') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label>Tên loại sản phẩm</label>
            <input type="text" id="catename" name="catename" class="form-control">
        </div>

        <div class="mb-3">
            <label>Slug</label>
            <input type="text" id="slug" name="slug" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">
            Lưu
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