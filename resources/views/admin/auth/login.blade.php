@extends('layouts.auth')

@section('title', 'Đăng nhập hệ thống')
@section('box-title', 'Đăng nhập hệ thống')
@section('box-subtitle', 'Vui lòng nhập thông tin tài khoản quản trị')

@section('content')
    {{-- hiển thị thông báo lỗi nếu có --}}
    <x-admin.alert></x-admin.alert>

    <form action="{{ route('admin.login.post') }}" method="POST">
        @csrf

        <div class="mb-3">
            {{-- Có thể đăng nhập theo username hoặc email --}}
            <label for="f-username" class="form-label">username</label>
            <input type="text"
                   class="form-control"
                   id="f-username"
                   placeholder="nhập username"
                   name="username"
                   value="{{ old('username') }}">
        </div>

        <div class="mb-3">
            <label for="f-password" class="form-label">Mật khẩu</label>
            <input type="password"
                   class="form-control"
                   id="f-password"
                   placeholder="nhập mật khẩu"
                   name="password">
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
            <a href="{{ route('admin.forgotpass') }}" class="forgot-link d-block">
                Quên mật khẩu
            </a>
        </div>
    </form>
@endsection