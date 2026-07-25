@extends('layouts.auth')

@section('title', 'Quên mật khẩu')
@section('box-title', 'Quên mật khẩu khách hàng')
@section('box-subtitle', 'Vui lòng nhập email để đặt lại mật khẩu')

@section('content')
    <x-admin.alert></x-admin.alert>

    <form action="{{ route('client.forgotpass.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            <label for="f-email" class="form-label">Email đã đăng ký</label>
            <input type="email"
                   class="form-control"
                   id="f-email"
                   placeholder="nhập email của bạn"
                   name="email"
                   value="{{ old('email') }}"
                   required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
            Gửi yêu cầu
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('client.login') }}" class="forgot-link d-block">
                Quay lại trang Đăng nhập
            </a>
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mt-3 w-100">
                <i class="bi bi-arrow-left"></i> Quay về trang chủ
            </a>
        </div>
    </form>
@endsection
