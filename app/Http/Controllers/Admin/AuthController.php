<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;


class AuthController extends Controller
{
    // Hiển thị trang đăng nhập
    public function login()
    {
        // Kiểm tra đã lưu đăng nhập chưa thì chuyển đến Dashboard
        if (Auth::check()) {
            return redirect()->route('admin.dashboard');
        }

        return view('admin.auth.login');
    }

    // Xử lý đăng nhập
    public function postLogin(Request $request)
    {
        // validate - kiểm tra dữ liệu đầu vào
        $request->validate(
            [
                'username' => 'required',
                'password' => 'required',
            ],
            [
                'required' => ':attribute không được để trống',
            ],
            [
                'username' => 'Tên đăng nhập',
                'password' => 'Mật khẩu',
            ]
        );

        // first(): lấy ra record đầu tiên khi truy vấn dữ liệu
        $user = User::where('username', $request->username)->first();

        // Nếu không tìm thấy người dùng trong bảng users
        if (!$user) {
            return back()
                ->with('message', 'Username không tồn tại')
                ->withInput();
        }

        // Kiểm tra nếu mật khẩu trong DB chưa được mã hóa Bcrypt (không bắt đầu bằng $2y$)
        if (!str_starts_with($user->password ?? '', '$2y$')) {
            $check = ($request->password === $user->password);
            
            // Tự động mã hóa và cập nhật mật khẩu vào DB nếu mật khẩu đúng
            if ($check) {
                $user->password = Hash::make($request->password);
                $user->save();
            }
        } else {
            // Nếu tìm thấy người dùng thì kiểm tra mật khẩu đã được mã hóa
            $check = Hash::check($request->password, $user->password);
        }

        // trường hợp mật khẩu không khớp
        if (!$check) {
            return back()
                ->with('message', 'Mật khẩu không đúng')
                ->withInput();
        }

        // Nếu biến remember có giá trị true
        $remember = $request->has('remember') ? true : false;

        Auth::login($user, $remember);

        // sử dụng intended để điều hướng về URL mà người dùng muốn truy cập
        return redirect()->intended(route('admin.dashboard'));
    }

    // Đăng xuất
    public function logout(Request $request)
    {
        // Đăng xuất user
        Auth::logout();

        // Xóa session hiện tại
        $request->session()->invalidate();

        // Tạo lại CSRF token mới
        $request->session()->regenerateToken();

        // Redirect về trang login
        return redirect()->route('admin.login');
    }

    // Hiển thị trang Quên mật khẩu
    public function forgotPassword()
    {
        return view('admin.users.forgotpassword');
    }

    // Xử lý quên mật khẩu
    // Xử lý quên mật khẩu
    public function postForgotPassword(Request $request)
    {
        // validate - kiểm tra dữ liệu đầu vào
        $request->validate(
            [
                'email' => 'required|email',
            ],
            [
                'email.required' => 'Email không được để trống',
                'email.email' => 'Email không đúng định dạng',
            ]
        );

        // Kiểm tra email tồn tại
        $user = User::where('email', $request->email)->first();

        if (!$user) {
            return back()
                ->with('error', 'Email không tồn tại')
                ->withInput();
        }

        // Tạo mật khẩu mới
        $passrandom = Str::random(10);

        // Mã hóa mật khẩu
        $passencrypted = Hash::make($passrandom);

        // Lưu vào DB
        $user->update([
            'password' => $passencrypted,
        ]);

        // Nội dung email
        $html = "<h2>Mật khẩu mới của bạn là: $passrandom</h2>
             <p>Vui lòng đổi mật khẩu sau khi đăng nhập.</p>";

        // Gửi email
        Mail::html($html, function ($message) use ($request) {
            $message->to($request->email)
                ->subject('Đặt lại mật khẩu');
        });

        // điều hướng về page forgot kèm thông báo
        return back()
            ->with('message', 'Đã Gửi mật khẩu mới. Bạn vui lòng kiểm tra email của bạn');
    }

    // Hiển thị trang đổi mật khẩu
    public function changePassword()
    {
        return view('admin.auth.changepassword');
    }

    // Xử lý đổi mật khẩu
    public function updatePassword(Request $request)
    {
        $request->validate(
            [
                'old_password' => 'required',
                'password' => 'required|min:6|confirmed',
            ],
            [
                'required' => ':attribute không được để trống',
                'min' => ':attribute phải từ :min ký tự trở lên',
                'confirmed' => ':attribute xác nhận không khớp',
            ],
            [
                'old_password' => 'Mật khẩu cũ',
                'password' => 'Mật khẩu mới',
            ]
        );

        $user = Auth::user();

        if (!Hash::check($request->old_password, $user->password)) {
            return back()->with('message', 'Mật khẩu cũ không đúng');
        }

        // ĐÃ RÚT GỌN: Chỉ cần gọi User:: thay vì \App\Models\User::
        User::where('id', Auth::id())->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Đổi mật khẩu thành công');
    }
}
