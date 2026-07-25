@extends('admin.layouts.admin')

@section('title', 'Sửa sản phẩm')

@section('content')
<div class="border rounded bg-white p-4 shadow-sm">
    <h3 class="mb-4">Sửa sản phẩm</h3>
    @if(session('success'))
    <div class="alert alert-success">
        {{ session('success') }}
    </div>
    @endif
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

    <form action="{{ route('admin.products.update', $product->id) }}" method="POST" enctype="multipart/form-data">
        @csrf
        @method('PUT')

        <div class="row">
            <div class="col-md-6">
                <div class="mb-3">
                    <label class="form-label">Tên sản phẩm</label>
                    <input type="text" id="productname" name="productname" class="form-control"
                        value="{{ old('productname', $product->productname) }}">

                    @error('productname')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Slug</label>
                    <input type="text" id="slug" name="slug" class="form-control"
                        value="{{ old('slug', $product->slug) }}">

                    @error('slug')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>
                <div class="mb-3 img-group">
                    <label class="form-label">Hình ảnh chính</label>
                    <input type="file" name="img" class="form-control img-input">

                    <div class="img-preview mt-2">
                        @if($product->image)
                        <img src="{{ asset('storage/products/' . $product->image) }}"
                            width="120"
                            class="img-thumbnail">
                        @endif
                    </div>

                    @error('img')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3 img-group">
                    <label class="form-label">Hình ảnh phụ</label>
                    <input type="file" name="imgs[]" class="form-control img-input" multiple>

                    <div class="img-preview mt-2">
                        @foreach($product->images as $image)
                        <div class="d-inline-block position-relative me-2 mb-2">
                            <img src="{{ asset('storage/products/' . $image->image) }}"
                                width="100"
                                class="img-thumbnail">

                            <button type="button"
                                class="btn btn-danger btn-sm mt-1"
                                onclick="if(confirm('Bạn có chắc muốn xóa hình ảnh phụ này không?')) document.getElementById('delete-image-{{ $image->id }}').submit();">
                                <i class="bi bi-trash"></i>
                            </button>
                        </div>
                        @endforeach
                    </div>
                    <div class="new-img-preview mt-2"></div>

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
                            {{ old('cateid', $product->cateid) == $category->cateid ? 'selected' : '' }}>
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
                            {{ old('brandid', $product->brandid) == $brand->id ? 'selected' : '' }}>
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
                        value="{{ old('price', $product->price) }}">

                    @error('price')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Giá khuyến mãi</label>
                    <input type="number" name="pricediscount" class="form-control"
                        value="{{ old('pricediscount', $product->pricediscount) }}">
                </div>

                <div class="mb-3">
                    <label class="form-label">Số lượng tồn kho</label>
                    <input type="number" name="StockQuantity" class="form-control"
                        value="{{ old('StockQuantity', $product->StockQuantity) }}" min="0">
                    
                    @error('StockQuantity')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label d-block">Trạng thái</label>

                    <input type="radio" class="btn-check" name="status" id="active" value="1"
                        {{ old('status', $product->status) == 1 ? 'checked' : '' }}>
                    <label class="btn btn-outline-success" for="active">Hiển thị</label>

                    <input type="radio" class="btn-check" name="status" id="inactive" value="0"
                        {{ old('status', $product->status) == 0 ? 'checked' : '' }}>
                    <label class="btn btn-outline-danger" for="inactive">Ẩn</label>

                    @error('status')
                    <span class="text-danger">{{ $message }}</span>
                    @enderror
                </div>

                <div class="mb-3">
                    <label class="form-label">Mô tả sản phẩm</label>
                    <textarea id="summernote" name="description" rows="4" class="form-control">{{ old('description', $product->description) }}</textarea>
                </div>
            </div>
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>

        <a href="{{ route('admin.products.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </form>
    @foreach($product->images as $image)
    <form id="delete-image-{{ $image->id }}"
        action="{{ route('admin.products.images.destroy', $image->id) }}"
        method="POST"
        style="display:none">
        @csrf
        @method('DELETE')
    </form>
    @endforeach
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
            // Find the closest new-img-preview, if exists. Else use the next element.
            let previewContainer = this.parentElement.querySelector('.new-img-preview') || this.nextElementSibling;
            
            // If it's the main image (doesn't have new-img-preview), we just clear the old one
            if(!this.parentElement.querySelector('.new-img-preview')) {
                previewContainer.innerHTML = ''; 
            } else {
                previewContainer.innerHTML = ''; // Clear only the NEW preview container for multiple
            }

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