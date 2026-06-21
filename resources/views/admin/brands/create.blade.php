@extends('admin.layouts.admin')

@section('title', 'Thêm thương hiệu')

@section('content')
<h2 class="mb-3">THÊM THƯƠNG HIỆU</h2>

@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif

<form action="{{ route('admin.brands.store') }}" method="POST">
    @csrf

    <input type="hidden" name="status" value="1">

    <div class="mb-3">
        <label class="form-label">Tên thương hiệu</label>
        <input type="text" id="brandname" name="brandname" class="form-control"
               value="{{ old('brandname') }}" required>
    </div>

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control"
               value="{{ old('slug') }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>

    <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</form>

<script>
    document.getElementById('brandname').addEventListener('keyup', function () {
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