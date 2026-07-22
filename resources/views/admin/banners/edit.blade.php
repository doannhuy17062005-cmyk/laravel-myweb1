@extends('admin.layouts.admin')

@section('title', 'Sửa Banner')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
    <h3 class="text-uppercase text-secondary m-0">CẬP NHẬT BANNER</h3>
</div>

<div class="card border-0 shadow-sm">
    <div class="card-body">
        <form action="{{ route('admin.banners.update', $banner->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="row">
                <div class="col-md-8">
                    <div class="mb-3">
                        <label class="form-label">Tiêu đề Banner <span class="text-danger">*</span></label>
                        <input type="text" name="title" class="form-control @error('title') is-invalid @enderror" value="{{ old('title', $banner->title) }}" required>
                        @error('title')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                    </div>
                </div>

                <div class="col-md-4">
                    <div class="mb-3">
                        <label class="form-label d-block">Trạng thái</label>
                        <input type="radio" class="btn-check" name="status" id="active" value="1" {{ old('status', $banner->status) == '1' ? 'checked' : '' }}>
                        <label class="btn btn-outline-success" for="active">Hiển thị</label>

                        <input type="radio" class="btn-check" name="status" id="inactive" value="0" {{ old('status', $banner->status) == '0' ? 'checked' : '' }}>
                        <label class="btn btn-outline-danger" for="inactive">Ẩn</label>
                    </div>

                    <div class="mb-3">
                        <label class="form-label">Hình ảnh thay thế (bỏ trống nếu không đổi)</label>
                        <input type="file" name="image" class="form-control @error('image') is-invalid @enderror img-input">
                        @error('image')
                            <div class="invalid-feedback">{{ $message }}</div>
                        @enderror
                        
                        <div class="img-preview mt-2">
                            @if($banner->image)
                                <img src="{{ asset('storage/banners/' . $banner->image) }}" class="img-thumbnail" width="300" alt="Current Image">
                            @endif
                        </div>
                    </div>
                </div>
            </div>

            <hr>

            <button type="submit" class="btn btn-primary">Cập nhật</button>
            <a href="{{ route('admin.banners.index') }}" class="btn btn-secondary">Quay lại</a>
        </form>
    </div>
</div>

<script>
    document.querySelectorAll('.img-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            let previewContainer = this.nextElementSibling;
            if(previewContainer && previewContainer.classList.contains('invalid-feedback')) {
                previewContainer = previewContainer.nextElementSibling;
            }
            
            if(previewContainer) previewContainer.innerHTML = ''; 
            
            if (this.files && this.files[0]) {
                let reader = new FileReader();
                reader.onload = function(e) {
                    let img = document.createElement('img');
                    img.src = e.target.result;
                    img.width = 300;
                    img.classList.add('img-thumbnail', 'mt-2');
                    previewContainer.appendChild(img);
                }
                reader.readAsDataURL(this.files[0]);
            }
        });
    });
</script>
@endsection
