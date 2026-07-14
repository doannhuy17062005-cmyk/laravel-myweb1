@extends('admin.layouts.admin')

@section('title', 'Thêm bài viết')

@section('content')
<h2 class="mb-3">THÊM BÀI VIẾT</h2>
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

@if(session('error'))
<div class="alert alert-danger">
    {{ session('error') }}
</div>
@endif

<form action="{{ route('admin.posts.store') }}" method="POST" enctype="multipart/form-data">
    @csrf

    <div class="mb-3">
        <label class="form-label">Tiêu đề</label>
        <input type="text" id="title" name="title" class="form-control"
            value="{{ old('title') }}" required>
    </div>
    @error('title')
    <span class="text-danger">{{ $message }}</span>
    @enderror

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control"
            value="{{ old('slug') }}" required>
    </div>
    @error('slug')
    <span class="text-danger">{{ $message }}</span>
    @enderror

    <div class="mb-3">
        <label for="img">Ảnh</label>
        <input type="file" name="img" id="img" class="form-control">
        @error('img')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>
    <div class="mb-3">
        <label for="content">Nội dung bài viết</label>
        <textarea name="content" id="content" class="form-control" rows="8">{{ old('content') }}</textarea>

        @error('content')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="user_id">Người viết</label>
        <select name="user_id" id="user_id" class="form-control">
            <option value="">-- Chọn người viết --</option>

            @foreach ($users as $user)
            <option value="{{ $user->id }}" {{ old('user_id') == $user->id ? 'selected' : '' }}>
                {{ $user->fullname }}
            </option>
            @endforeach
        </select>

        @error('user_id')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Trạng thái</label>


        <input type="radio" class="btn-check" name="status" id="active" value="1"
            {{ old('status') == '1' ? 'checked' : '' }}>
        <label class="btn btn-outline-success" for="active">Hiển thị</label>

        <input type="radio" class="btn-check" name="status" id="inactive" value="0"
            {{ old('status') == '0' ? 'checked' : '' }}>
        <label class="btn btn-outline-danger" for="inactive">Ẩn</label>

        @error('status')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>


    <button type="submit" class="btn btn-primary">Lưu</button>

    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</form>

<script>
    document.getElementById('title').addEventListener('keyup', function() {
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
<!-- jQuery -->
<script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>

<!-- Summernote Lite -->
<link href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css" rel="stylesheet">
<script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

<script>
    $(document).ready(function() {
        $('#content').summernote({
            placeholder: 'Nhập nội dung bài viết...',
            height: 300
        });
    });
</script>

@endsection