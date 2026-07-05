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

<form action="{{ route('admin.posts.store') }}" method="POST">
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
        <label class="form-label">Ảnh</label>
        <input type="text" name="image" class="form-control"
            value="{{ old('image') }}">
    </div>

    <div class="mb-3">
        <label class="form-label">Người viết</label>
        <select name="userid" class="form-select">
            @foreach($users as $user)
            <option value="{{ $user->id }}"
                {{ old('userid') == $user->id ? 'selected' : '' }}>
                {{ $user->fullname }}
            </option>
            @endforeach
        </select>
        @error('userid')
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
@endsection