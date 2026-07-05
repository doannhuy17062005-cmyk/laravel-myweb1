@extends('admin.layouts.admin')

@section('title', 'Thêm người dùng')

@section('content')
<h2 class="mb-3">THÊM NGƯỜI DÙNG</h2>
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

<form action="{{ route('admin.users.store') }}" method="POST">
    @csrf

    <div class="mb-3">
        <label>Họ tên</label>
        <input type="text" name="fullname" class="form-control"
            value="{{ old('fullname') }}">
    </div>
    @error('fullname')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label>Tên đăng nhập</label>
        <input type="text" name="username" class="form-control"
            value="{{ old('username') }}">
    </div>
    @error('username')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control"
            value="{{ old('email') }}">
    </div>
    @error('email')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label>Mật khẩu</label>
        <input type="password" name="password" class="form-control"
            value="{{ old('password') }}">
    </div>
    @error('password')
    <span class="text-danger">{{ $message }}</span>
    @enderror
    <div class="mb-3">
        <label>Số điện thoại</label>
        <input type="text" name="phone" class="form-control"
            value="{{ old('phone') }}">
    </div>
    @error('phone')
    <span class="text-danger d-block">{{ $message }}</span>
    @enderror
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
    <div class="mt-3">
        <button type="submit" class="btn btn-primary">Lưu</button>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </div>
</form>
@endsection