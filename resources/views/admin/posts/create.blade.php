@extends('admin.layouts.admin')

@section('title', 'Thêm bài viết')

@section('content')
<h2 class="mb-3">THÊM BÀI VIẾT</h2>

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

    <div class="mb-3">
        <label class="form-label">Slug</label>
        <input type="text" id="slug" name="slug" class="form-control"
               value="{{ old('slug') }}" required>
    </div>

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
    </div>

    <div class="mb-3">
        <label class="form-label d-block">Trạng thái</label>

        <input type="radio" class="btn-check" name="status" id="active" value="1"
            {{ old('status', 1) == 1 ? 'checked' : '' }}>
        <label class="btn btn-outline-success" for="active">Hiển thị</label>

        <input type="radio" class="btn-check" name="status" id="inactive" value="0"
            {{ old('status', 1) == 0 ? 'checked' : '' }}>
        <label class="btn btn-outline-danger" for="inactive">Ẩn</label>
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>

    <a href="{{ route('admin.posts.index') }}" class="btn btn-secondary">
        Quay lại
    </a>
</form>

<script>
    document.getElementById('title').addEventListener('keyup', function () {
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