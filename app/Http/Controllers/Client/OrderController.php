<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Contact;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class OrderController extends Controller
{
    public function index()
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('client.login')->with('error', 'Vui lòng đăng nhập để xem đơn hàng.');
        }

        $orders = Order::where('customer_id', $customer->id)
            ->orderBy('id', 'desc')
            ->paginate(10);

        $notifications = Contact::where(function($query) use ($customer) {
                $query->where('customer_id', $customer->id)
                      ->orWhere('email', $customer->email);
            })
            ->where('status', 1)
            ->orderBy('replied_at', 'desc')
            ->get();

        return view('client.order.index', compact('orders', 'notifications'));
    }

    public function notifications()
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('client.login')->with('error', 'Vui lòng đăng nhập để xem thông báo.');
        }

        $notifications = Contact::where(function($query) use ($customer) {
                $query->where('customer_id', $customer->id)
                      ->orWhere('email', $customer->email);
            })
            ->where('status', 1)
            ->orderBy('replied_at', 'desc')
            ->paginate(10);

        return view('client.notifications.index', compact('notifications'));
    }

    public function show($id)
    {
        $customer = Auth::guard('customer')->user();

        if (!$customer) {
            return redirect()->route('client.login')->with('error', 'Vui lòng đăng nhập để xem đơn hàng.');
        }

        $order = Order::with('items.product')->where('customer_id', $customer->id)->findOrFail($id);

        return view('client.order.show', compact('order'));
    }
}
