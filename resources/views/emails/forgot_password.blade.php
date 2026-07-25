<!DOCTYPE html>
<html>
<head>
    <style>
        body {
            font-family: 'Helvetica Neue', Helvetica, Arial, sans-serif;
            background-color: #f4f7f6;
            margin: 0;
            padding: 0;
        }
        .container {
            width: 100%;
            max-width: 600px;
            margin: 40px auto;
            background-color: #ffffff;
            border-radius: 10px;
            box-shadow: 0 5px 15px rgba(0,0,0,0.05);
            overflow: hidden;
        }
        .header {
            background-color: #e83e8c;
            color: #ffffff;
            text-align: center;
            padding: 25px 20px;
        }
        .header h1 {
            margin: 0;
            font-size: 28px;
            letter-spacing: 1px;
        }
        .content {
            padding: 40px 30px;
            color: #444444;
            line-height: 1.6;
            font-size: 16px;
        }
        .content h2 {
            color: #e83e8c;
            font-size: 22px;
            margin-top: 0;
            margin-bottom: 20px;
        }
        .password-box {
            background-color: #f8f9fa;
            border: 2px dashed #e83e8c;
            border-radius: 8px;
            padding: 20px;
            margin: 30px 0;
            font-size: 26px;
            font-weight: bold;
            letter-spacing: 3px;
            text-align: center;
            color: #e83e8c;
        }
        .btn {
            display: inline-block;
            background-color: #e83e8c;
            color: #ffffff !important;
            text-decoration: none;
            padding: 14px 30px;
            border-radius: 5px;
            font-weight: bold;
            font-size: 16px;
            margin-top: 20px;
        }
        .footer {
            background-color: #f8f9fa;
            text-align: center;
            padding: 20px;
            font-size: 14px;
            color: #888888;
            border-top: 1px solid #eeeeee;
        }
    </style>
</head>
<body>
    <div class="container">
        <div class="header">
            <h1>LIP BEAUTY</h1>
        </div>
        <div class="content">
            <h2>Xin chào, {{ $customer->fullname }}!</h2>
            <p>Chúng tôi đã nhận được yêu cầu đặt lại mật khẩu cho tài khoản của bạn tại <strong>Lip Beauty</strong>.</p>
            <p>Dưới đây là mật khẩu mới của bạn:</p>
            
            <div class="password-box">
                {{ $password }}
            </div>
            
            <p>Vui lòng đăng nhập bằng mật khẩu này và lập tức <strong>đổi lại mật khẩu mới</strong> để đảm bảo an toàn cho tài khoản của bạn.</p>
            
            <div style="text-align: center;">
                <a href="{{ route('client.login') }}" class="btn">Đăng nhập ngay</a>
            </div>
            
            <p style="margin-top: 40px; font-size: 13px; color: #999999;">
                Nếu bạn không yêu cầu đổi mật khẩu, vui lòng bỏ qua email này hoặc liên hệ ngay với bộ phận hỗ trợ của chúng tôi để được trợ giúp.
            </p>
        </div>
        <div class="footer">
            &copy; {{ date('Y') }} Lip Beauty. Tất cả các quyền được bảo lưu.
        </div>
    </div>
</body>
</html>
