@extends('admin.layouts.admin')

@section('title', 'Thêm Trang')

@section('content')
<h2 class="mb-3">THÊM HƯỚNG DẪN / CHÍNH SÁCH</h2>

@if ($errors->any())
<div class="alert alert-danger">
    <ul class="mb-0">
        @foreach ($errors->all() as $error)
        <li>{{ $error }}</li>
        @endforeach
    </ul>
</div>
@endif

<form action="{{ route('admin.pages.store') }}" method="POST">
    @csrf

    <div class="row">
        <div class="col-md-8">
            <div class="mb-3">
                <label class="form-label">Tiêu đề</label>
                <input type="text" name="title" id="title" class="form-control" value="{{ old('title') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Slug</label>
                <input type="text" name="slug" id="slug" class="form-control" value="{{ old('slug') }}" required>
            </div>

            <div class="mb-3">
                <label class="form-label">Nội dung</label>
                <textarea name="content" id="content" class="form-control" rows="10">{{ old('content') }}</textarea>
            </div>
        </div>

        <div class="col-md-4">
            <div class="mb-3">
                <label class="form-label">Phân loại</label>
                <select name="type" class="form-select" required>
                    <option value="policy" {{ old('type') == 'policy' ? 'selected' : '' }}>Chính sách</option>
                    <option value="guide" {{ old('type') == 'guide' ? 'selected' : '' }}>Hướng dẫn</option>
                </select>
            </div>

            <div class="mb-3">
                <label class="form-label">Trạng thái</label>
                <select name="status" class="form-select" required>
                    <option value="1" {{ old('status', 1) == 1 ? 'selected' : '' }}>Hiển thị</option>
                    <option value="0" {{ old('status') == 0 ? 'selected' : '' }}>Ẩn</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary w-100">Lưu lại</button>
            <a href="{{ route('admin.pages.index') }}" class="btn btn-secondary w-100 mt-2">Hủy bỏ</a>
        </div>
    </div>
</form>

@push('scripts')
<!-- CKEditor (Nếu dự án có dùng, có thể cấu hình ở đây) -->
<script>
    document.getElementById('title').addEventListener('keyup', function() {
        var title = this.value;
        var slug = title.toLowerCase()
            .replace(/[áàảãạâấầẩẫậăắằẳẵặ]/g, 'a')
            .replace(/[éèẻẽẹêếềểễệ]/g, 'e')
            .replace(/[íìỉĩị]/g, 'i')
            .replace(/[óòỏõọôốồổỗộơớờởỡợ]/g, 'o')
            .replace(/[úùủũụưứừửữự]/g, 'u')
            .replace(/[ýỳỷỹỵ]/g, 'y')
            .replace(/đ/g, 'd')
            .replace(/\s+/g, '-')
            .replace(/[^a-z0-9-]/g, '')
            .replace(/-+/g, '-');
        document.getElementById('slug').value = slug;
    });
</script>
@endpush
@endsection
