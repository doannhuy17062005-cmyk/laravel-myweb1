@extends('layouts.auth')

@section('title', 'Đăng ký tài khoản')
@section('box-title', 'Đăng ký tài khoản')
@section('box-subtitle', 'Vui lòng nhập thông tin đăng ký')

@section('content')
    {{-- hiển thị thông báo lỗi nếu có --}}
    <x-admin.alert></x-admin.alert>

    <form action="{{ route('client.register.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="f-fullname" class="form-label">Họ và tên</label>
            <input type="text"
                   class="form-control"
                   id="f-fullname"
                   placeholder="Nhập họ và tên"
                   name="fullname"
                   value="{{ old('fullname') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="f-email" class="form-label">Email</label>
            <input type="email"
                   class="form-control"
                   id="f-email"
                   placeholder="Nhập email"
                   name="email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="f-phone" class="form-label">Số điện thoại</label>
            <input type="text"
                   class="form-control"
                   id="f-phone"
                   placeholder="Nhập số điện thoại"
                   name="phone"
                   value="{{ old('phone') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="f-password" class="form-label">Mật khẩu</label>
            <input type="password"
                   class="form-control"
                   id="f-password"
                   placeholder="Nhập mật khẩu"
                   name="password"
                   required>
        </div>

        <div class="mb-3">
            <label for="f-password-confirm" class="form-label">Xác nhận mật khẩu</label>
            <input type="password"
                   class="form-control"
                   id="f-password-confirm"
                   placeholder="Nhập lại mật khẩu"
                   name="password_confirmation"
                   required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
            Đăng ký
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('client.login') }}" class="forgot-link d-block">
                Đã có tài khoản? Đăng nhập ngay
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mt-3 w-100">
                <i class="bi bi-arrow-left"></i> Quay về trang chủ
            </a>
        </div>
    </form>
@endsection
