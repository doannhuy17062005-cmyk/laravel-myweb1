<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Quên mật khẩu</title>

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

        .forgot-box {
            width: 430px;
            background: #ffffff;
            border-radius: 16px;
            box-shadow: 0 15px 35px rgba(0, 0, 0, 0.12);
            padding: 35px;
        }

        .forgot-title {
            text-align: center;
            font-weight: bold;
            margin-bottom: 8px;
            color: #212529;
        }

        .forgot-subtitle {
            text-align: center;
            color: #6c757d;
            margin-bottom: 25px;
            font-size: 14px;
        }

        .form-control {
            height: 44px;
            border-radius: 10px;
        }

        .btn-send {
            height: 44px;
            border-radius: 10px;
            font-weight: 600;
        }

        .back-link {
            display: inline-block;
            margin-top: 12px;
            text-decoration: none;
            font-size: 14px;
        }

        .back-link:hover {
            text-decoration: underline;
        }
    </style>
</head>
<body>
    <div class="forgot-box">
        <h2 class="forgot-title">Quên mật khẩu</h2>
        <p class="forgot-subtitle">Nhập email để gửi yêu cầu khôi phục mật khẩu</p>

        <x-admin.alert></x-admin.alert>

        <form action="{{ route('admin.forgotpass.post') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="email" class="form-label">Email</label>
                <input type="text"
                       name="email"
                       id="email"
                       class="form-control"
                       placeholder="Nhập email"
                       value="{{ old('email') }}">
            </div>

            <button type="submit" class="btn btn-primary w-100 btn-send">
                Gửi yêu cầu
            </button>

            <div class="text-center">
                <a href="{{ route('admin.login') }}" class="back-link">
                    Quay lại đăng nhập
                </a>
            </div>
        </form>
    </div>
</body>
</html>