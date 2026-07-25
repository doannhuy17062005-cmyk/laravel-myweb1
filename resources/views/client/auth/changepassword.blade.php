@extends('layouts.auth')

@section('title', 'Đổi mật khẩu')
@section('box-title', 'Đổi mật khẩu')
@section('box-subtitle', 'Vui lòng nhập mật khẩu cũ và mới')

@section('content')
    <x-admin.alert></x-admin.alert>

    <form action="{{ route('client.password.update') }}" method="POST">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="old_password" class="form-label">Mật khẩu cũ</label>
            <input type="password"
                   class="form-control"
                   id="old_password"
                   placeholder="Nhập mật khẩu cũ"
                   name="old_password"
                   required>
        </div>

        <div class="mb-3">
            <label for="password" class="form-label">Mật khẩu mới</label>
            <input type="password"
                   class="form-control"
                   id="password"
                   placeholder="Nhập mật khẩu mới"
                   name="password"
                   required>
        </div>

        <div class="mb-3">
            <label for="password_confirmation" class="form-label">Xác nhận mật khẩu mới</label>
            <input type="password"
                   class="form-control"
                   id="password_confirmation"
                   placeholder="Nhập lại mật khẩu mới"
                   name="password_confirmation"
                   required>
        </div>

        <button type="submit" class="btn btn-primary w-100 btn-login">
            Cập nhật mật khẩu
        </button>

        <div class="text-center mt-3">
            <a href="{{ route('home') }}" class="btn btn-outline-secondary btn-sm mt-3 w-100">
                <i class="bi bi-arrow-left"></i> Quay về trang chủ
            </a>
        </div>
    </form>
@endsection
