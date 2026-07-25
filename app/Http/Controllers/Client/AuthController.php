<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;
class AuthController extends Controller
{
    public function login()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('home');
        }
        return view('client.auth.login');
    }

    public function postLogin(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ], [
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không đúng định dạng',
            'password.required' => 'Vui lòng nhập mật khẩu',
        ]);

        $credentials = [
            'email' => $request->email,
            'password' => $request->password,
        ];

        if (Auth::guard('customer')->attempt($credentials, $request->has('remember'))) {
            return redirect()->route('home')->with('success', 'Đăng nhập thành công!');
        }

        return redirect()->back()
            ->withInput($request->only('email', 'remember'))
            ->with('error', 'Thông tin đăng nhập không chính xác.');
    }

    public function register()
    {
        if (Auth::guard('customer')->check()) {
            return redirect()->route('home');
        }
        return view('client.auth.register');
    }

    public function postRegister(Request $request)
    {
        $request->validate([
            'fullname' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:customers',
            'phone' => 'required|string|max:20',
            'password' => 'required|string|min:6|confirmed',
        ], [
            'fullname.required' => 'Vui lòng nhập họ tên',
            'email.required' => 'Vui lòng nhập email',
            'email.email' => 'Email không hợp lệ',
            'email.unique' => 'Email đã tồn tại',
            'phone.required' => 'Vui lòng nhập số điện thoại',
            'password.required' => 'Vui lòng nhập mật khẩu',
            'password.min' => 'Mật khẩu phải từ 6 ký tự',
            'password.confirmed' => 'Xác nhận mật khẩu không khớp',
        ]);

        $customer = Customer::create([
            'fullname' => $request->fullname,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
        ]);

        Auth::guard('customer')->login($customer);

        return redirect()->route('home')->with('success', 'Đăng ký tài khoản thành công!');
    }

    public function logout(Request $request)
    {
        Auth::guard('customer')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home')->with('success', 'Đã đăng xuất.');
    }

    public function forgotPassword()
    {
        return view('client.auth.forgot');
    }

    public function postForgotPassword(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
        ], [
            'email.required' => 'Email không được để trống',
            'email.email' => 'Email không đúng định dạng',
        ]);

        $customer = Customer::where('email', $request->email)->first();

        if (!$customer) {
            return back()->with('error', 'Email không tồn tại')->withInput();
        }

        $passrandom = Str::random(10);
        $passencrypted = Hash::make($passrandom);

        $customer->update([
            'password' => $passencrypted,
        ]);

        Mail::send('emails.forgot_password', [
            'customer' => $customer,
            'password' => $passrandom
        ], function ($message) use ($request) {
            $message->to($request->email)
                    ->subject('Đặt lại mật khẩu khách hàng - Lip Beauty');
        });

        return back()->with('success', 'Đã gửi mật khẩu mới. Bạn vui lòng kiểm tra email của bạn');
    }

    public function changePassword()
    {
        return view('client.auth.changepassword');
    }

    public function updatePassword(Request $request)
    {
        $request->validate([
            'old_password' => 'required',
            'password' => 'required|min:6|confirmed',
        ], [
            'required' => ':attribute không được để trống',
            'min' => ':attribute phải từ :min ký tự trở lên',
            'confirmed' => ':attribute xác nhận không khớp',
        ], [
            'old_password' => 'Mật khẩu cũ',
            'password' => 'Mật khẩu mới',
        ]);

        $customer = Auth::guard('customer')->user();

        if (!Hash::check($request->old_password, $customer->password)) {
            return back()->with('error', 'Mật khẩu cũ không đúng');
        }

        Customer::where('id', $customer->id)->update(['password' => Hash::make($request->password)]);

        return back()->with('success', 'Đổi mật khẩu thành công');
    }
}
