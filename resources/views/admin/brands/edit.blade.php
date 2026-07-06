@extends('admin.layouts.admin')

@section('title', 'Sửa thương hiệu')

@section('content')
<div class="border rounded bg-white p-4 shadow-sm">
    <h3 class="mb-4">Sửa thương hiệu</h3>

    {{-- Hiển thị tất cả lỗi Validation --}}
    @if ($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- Hiển thị lỗi từ session flash --}}
    @if(session('error'))
        <div class="alert alert-danger">
            {{ session('error') }}
        </div>
    @endif

    <form action="{{ route('admin.brands.update', $brand->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Tên thương hiệu</label>
            <input type="text" id="brandname" name="brandname" class="form-control"
                   value="{{ old('brandname', $brand->brandname) }}">

            @error('brandname')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Slug</label>
            <input type="text" id="slug" name="slug" class="form-control"
                   value="{{ old('slug', $brand->slug) }}">

            @error('slug')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3 img-group">
            <label class="form-label">Hình ảnh</label>
            <input type="file" name="img" class="form-control img-input">

            <div class="img-preview mt-2">
                @if($brand->image)
                    <img src="{{ asset('storage/brands/' . $brand->image) }}"
                         width="120"
                         class="img-thumbnail">
                @endif
            </div>

            @error('img')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Trạng thái</label>

            <input type="radio" class="btn-check" name="status" id="active" value="1"
                {{ old('status', $brand->status) == 1 ? 'checked' : '' }}>
            <label class="btn btn-outline-success" for="active">Hiển thị</label>

            <input type="radio" class="btn-check" name="status" id="inactive" value="0"
                {{ old('status', $brand->status) == 0 ? 'checked' : '' }}>
            <label class="btn btn-outline-danger" for="inactive">Ẩn</label>

            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>

        <a href="{{ route('admin.brands.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </form>
</div>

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