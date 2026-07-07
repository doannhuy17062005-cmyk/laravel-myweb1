<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta http-equiv="X-UA-Compatible" content="ie=edge">
    <title>Đăng nhập hệ thống</title>

    {{-- CDN Bootstrap CSS --}}
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.8/dist/css/bootstrap.min.css" rel="stylesheet">

    <style>
        body {
            min-height: 100vh;
            background: linear-gradient(135deg, #e3f2fd, #f8f9fa);
            display: flex;
            align-items: center;
            justify-content: center;
            font-family: Arial, sans-serif;
        }

        .login-box {
            width: 430px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            padding: 35px;
        }

        .login-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            color: #212529;
        }

        .login-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-control {
            height: 44px;
            border-radius: 10px;
        }

        .btn-login {
            height: 44px;
            border-radius: 10px;
            font-weight: 600;
        }

        .forgot-link {
            display: inline-block;
            margin-top: 12px;
            text-decoration: none;
            font-size: 14px;
        }

        .forgot-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="login-box">
        <h2 class="login-title">Đăng nhập hệ thống</h2>
        <p class="login-subtitle">Vui lòng nhập thông tin tài khoản quản trị</p>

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

            <div class="text-center">
                <a href="{{ route('admin.forgotpass') }}" class="forgot-link">
                    Quên mật khẩu
                </a>
            </div>
        </form>
    </div>
</body>
</html>