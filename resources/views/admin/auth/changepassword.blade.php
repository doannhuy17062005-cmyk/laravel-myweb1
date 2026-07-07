@extends('admin.layouts.admin')

@section('title', 'Đổi mật khẩu')

@section('content')
    <h1>Đổi mật khẩu</h1>

    <x-admin.alert></x-admin.alert>

    <div class="mb-3">
        <strong>Người dùng:</strong> {{ Auth::user()->fullname }}
    </div>

    <form action="{{ route('admin.password.update') }}" method="POST" class="w-50">
        @csrf
        @method('PUT')

        <div class="mb-3">
            <label for="old_password">Mật khẩu cũ</label>
            <input type="password" name="old_password" id="old_password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password">Mật khẩu mới</label>
            <input type="password" name="password" id="password" class="form-control">
        </div>

        <div class="mb-3">
            <label for="password_confirmation">Xác nhận mật khẩu mới</label>
            <input type="password" name="password_confirmation" id="password_confirmation" class="form-control">
        </div>

        <button type="submit" class="btn btn-primary">Cập nhật</button>
    </form>
@endsection