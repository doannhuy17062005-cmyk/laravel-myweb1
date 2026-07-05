@extends('admin.layouts.admin')

@section('title', 'Sửa người dùng')

@section('content')
<div class="border rounded bg-white p-4 shadow-sm">
    <h3 class="mb-4">Sửa người dùng</h3>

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

    <form action="{{ route('admin.users.update', $user->id) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label class="form-label">Họ tên</label>
            <input type="text" name="fullname" class="form-control"
                   value="{{ old('fullname', $user->fullname) }}">
            @error('fullname')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Tên đăng nhập</label>
            <input type="text" name="username" class="form-control"
                   value="{{ old('username', $user->username) }}">
            @error('username')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Email</label>
            <input type="email" name="email" class="form-control"
                   value="{{ old('email', $user->email) }}">
            @error('email')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label">Số điện thoại</label>
            <input type="text" name="phone" class="form-control"
                   value="{{ old('phone', $user->phone) }}">
            @error('phone')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Giới tính</label>

            <input type="radio" class="btn-check" name="gender" id="male" value="1"
                {{ old('gender', $user->gender) == 1 ? 'checked' : '' }}>
            <label class="btn btn-outline-primary" for="male">Nam</label>

            <input type="radio" class="btn-check" name="gender" id="female" value="0"
                {{ old('gender', $user->gender) == 0 ? 'checked' : '' }}>
            <label class="btn btn-outline-danger" for="female">Nữ</label>
        </div>

        <div class="mb-3">
            <label class="form-label d-block">Trạng thái</label>

            <input type="radio" class="btn-check" name="status" id="active" value="1"
                {{ old('status', $user->status) == 1 ? 'checked' : '' }}>
            <label class="btn btn-outline-success" for="active">Hiển thị</label>

            <input type="radio" class="btn-check" name="status" id="inactive" value="0"
                {{ old('status', $user->status) == 0 ? 'checked' : '' }}>
            <label class="btn btn-outline-danger" for="inactive">Ẩn</label>

            @error('status')
                <span class="text-danger">{{ $message }}</span>
            @enderror
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>

        <a href="{{ route('admin.users.index') }}" class="btn btn-secondary">
            Quay lại
        </a>
    </form>
</div>
@endsection