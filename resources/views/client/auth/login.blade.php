@extends('layouts.auth')

@section('title', 'Đăng nhập')
@section('box-title', 'Đăng nhập khách hàng')
@section('box-subtitle', 'Vui lòng nhập thông tin để mua hàng')

@section('content')
    {{-- hiển thị thông báo lỗi nếu có --}}
    <x-admin.alert></x-admin.alert>

    <form action="{{ route('client.login.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="f-email" class="form-label">Email</label>
            <input type="email"
                   class="form-control"
                   id="f-email"
                   placeholder="nhập email của bạn"
                   name="email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <div class="mb-3">
            <label for="f-password" class="form-label">Mật khẩu</label>
            <input type="password"
                   class="form-control"
                   id="f-password"
                   placeholder="nhập mật khẩu"
                   name="password"
                   required>
        </div>

        <div class="form-check mb-3">
            <label class="form-check-label">
                <input class="form-check-input" type="checkbox" name="remember">
                Ghi nhớ đăng nhập
            </label>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
            Đăng nhập
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('client.forgotpass') }}" class="forgot-link d-block mb-2">
                Quên mật khẩu?
            </a>
            <a href="{{ route('client.register') }}" class="forgot-link d-block">
                Chưa có tài khoản? Đăng ký ngay
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mt-3 w-100">
                <i class="bi bi-arrow-left"></i> Quay về trang chủ
            </a>
        </div>
    </form>
@endsection
