@extends('admin.layouts.admin')

@section('title', 'Sửa bài viết')

@section('content')
<h2 class="mb-3">SỬA BÀI VIẾT</h2>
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

<form action="{{ route('admin.posts.update', $post->id) }}" method="POST" enctype="multipart/form-data">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label class="form-label">Tiêu đề</label>
        <input type="text" id="title" name="title" class="form-control"
            value="{{ old('title', $post->title) }}" required>
    </div>
    @error('title')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control"
            value="{{ old('slug', $post->slug) }}" required>
    </div>
    @error('slug')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label for="img">Ảnh</label>
        <input type="file" name="img" id="img" class="form-control">

        @if ($post->image)
        <div class="mt-2">
            <img src="{{ asset('storage/posts/' . $post->image) }}"
                width="120"
                class="img-thumbnail">
        </div>
        @endif

        @error('img')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label for="content">Nội dung bài viết</label>
        <textarea name="content" id="content" class="form-control" rows="8">{{ old('content', $post->content) }}</textarea>

        @error('content')
        <span class="text-danger">{{ $message }}</span>
        @enderror
    </div>

    <div class="mb-3">
        <label class="form-label">Người viết</label>
        <select name="user_id" class="form-select">
            @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('user_id', $post->userid) == $user->id ? 'selected' : '' }}>
                {{ $user->fullname }}
            </option>
            @endforeach
        </select>
    </div>
    @error('user_id')
    <span class="text-danger">{{ $message }}</span>
    @enderror

    <div class="mb-3">
        <label class="form-label d-block">Trạng thái</label>

        <input type="radio" class="btn-check" name="status" id="active" value="1"
            {{ old('status', $post->status) == 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-success" for="active">Hiển thị</label>

        <input type="radio" class="btn-check" name="status" id="inactive" value="0"
            {{ old('status', $post->status) == 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-danger" for="inactive">Ẩn</label>
    </div>
    @error('status')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <button type="submit" class="btn btn-primary">Cập nhật</button>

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