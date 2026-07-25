@extends('admin.layouts.admin')

@section('title', 'Thêm sản phẩm')

@section('content')
<div class="border rounded bg-white p-4 shadow-sm">
    <h3 class="mb-4">Thêm sản phẩm</h3>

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
    @if (session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
    @endif

    <form action="{{ route('admin.products.store') }}" method="POST" enctype="multipart/form-data">
        @csrf

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text" id="productname" name="productname" class="form-control"
                        value="{{ old('productname') }}">

                    @error('productname')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug" class="form-control"
                        value="{{ old('slug') }}">

                    @error('slug')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3 img-group">
                    <label class="form-label">Hình ảnh chính</label>
                    <input type="file" name="img" class="form-control img-input">

                    <div class="img-preview mt-2"></div>

                    @error('img')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 img-group">
                    <label class="form-label">Hình ảnh phụ</label>
                    <input type="file" name="imgs[]" class="form-control img-input" multiple>

                    <div class="img-preview mt-2"></div>

                    @error('imgs')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror

                    @error('imgs.*')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3">
                    <label class="form-label">Loại sản phẩm</label>
                    <select name="cateid" class="form-select">
                        <option value="">-- Chọn loại sản phẩm --</option>
                        @foreach($categories as $category)
                        <option value="{{ $category->cateid }}"
                            {{ old('cateid') == $category->cateid ? 'selected' : '' }}>
                            {{ $category->catename }}
                        </option>
                        @endforeach
                    </select>

                    @error('cateid')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Thương hiệu</label>
                    <select name="brandid" class="form-select">
                        <option value="">-- Chọn thương hiệu --</option>
                        @foreach($brands as $brand)
                        <option value="{{ $brand->id }}"
                            {{ old('brandid') == $brand->id ? 'selected' : '' }}>
                            {{ $brand->brandname }}
                        </option>
                        @endforeach
                    </select>

                    @error('brandid')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
            </div>

            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Giá</label>
                    <input type="number" name="price" class="form-control"
                        value="{{ old('price') }}">

                    @error('price')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá khuyến mãi</label>
                    <input type="number" name="pricediscount" class="form-control"
                        value="{{ old('pricediscount') }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lượng tồn kho</label>
                    <input type="number" name="StockQuantity" class="form-control"
                        value="{{ old('StockQuantity', 10) }}" min="0">
                    
                    @error('StockQuantity')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Trạng thái</label>

                    <input type="radio" class="btn-check" name="status" id="active" value="1"
                        {{ old('status', '1') == '1' ? 'checked' : '' }}>
                    <label class="btn btn-outline-success" for="active">Hiển thị</label>

                    <input type="radio" class="btn-check" name="status" id="inactive" value="0"
                        {{ old('status') == '0' ? 'checked' : '' }}>
                    <label class="btn btn-outline-danger" for="inactive">Ẩn</label>

                    @error('status')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả sản phẩm</label>
                    <textarea id="summernote" name="description" rows="4" class="form-control">{{ old('description') }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Lưu sản phẩm</button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </form>
</div>

<script>
    document.getElementById('productname').addEventListener('keyup', function() {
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

    document.querySelectorAll('.img-input').forEach(function(input) {
        input.addEventListener('change', function(e) {
            let previewContainer = this.nextElementSibling;
            previewContainer.innerHTML = ''; // Clear previous preview
            if (this.files) {
                for (let i = 0; i < this.files.length; i++) {
                    let reader = new FileReader();
                    reader.onload = function(e) {
                        let img = document.createElement('img');
                        img.src = e.target.result;
                        img.width = 120;
                        img.classList.add('img-thumbnail', 'me-2', 'mb-2');
                        previewContainer.appendChild(img);
                    }
                    reader.readAsDataURL(this.files[i]);
                }
            }
        });
    });
</script>

@push('scripts')
<script>
    $(document).ready(function() {
        $('#summernote').summernote({
            height: 300,
            placeholder: 'Nhập mô tả chi tiết sản phẩm...',
            tabsize: 2
        });
    });
</script>
@endpush
@endsection