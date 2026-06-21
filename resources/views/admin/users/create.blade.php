@extends('admin.layouts.admin')

@section('title', 'Thêm người dùng')
@if(session('error'))
    <div class="alert alert-danger">
        {{ session('error') }}
    </div>
@endif
@section('content')
<h2 class="mb-3">THÊM NGƯỜI DÙNG</h2>

<form action="{{ route('admin.users.store') }}" method="POST">
    @csrf

    <input type="hidden" name="status" value="1">

    <div class="mb-3">
        <label>Họ tên</label>
        <input type="text" name="fullname" class="form-control">
    </div>

    <div class="mb-3">
        <label>Tên đăng nhập</label>
        <input type="text" name="username" class="form-control">
    </div>

    <div class="mb-3">
        <label>Email</label>
        <input type="email" name="email" class="form-control">
    </div>

    <div class="mb-3">
        <label>Mật khẩu</label>
        <input type="text" name="password" class="form-control">
    </div>

    <div class="mb-3">
        <label>Số điện thoại</label>
        <input type="text" name="phone" class="form-control">
    </div>

    <button type="submit" class="btn btn-primary">Lưu</button>
</form>
@endsection