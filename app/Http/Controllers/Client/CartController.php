<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Customer;
use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Session;

class CartController extends Controller
{
    public function index()
    {
        $cart = Session::get('cart', []);

        return view('client.cart.index', compact('cart'));
    }

    private function addToCart($id, $quantity = 1)
    {
        $product = Product::where('status', 1)->findOrFail($id);

        $cart = Session::get('cart', []);

        $price = $product->pricediscount > 0
            ? $product->pricediscount
            : $product->price;

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] += $quantity;
        } else {
            $cart[$id] = [
                'productid' => $product->id,
                'proname' => $product->productname,
                'quantity' => $quantity,
                'price' => $price,
                'image' => $product->image,
                'slug' => $product->slug,
            ];
        }

        Session::put('cart', $cart);

        return $cart;
    }

    public function add(Request $request, $id)
    {
        $quantity = $request->quantity ?? 1;

        $cart = $this->addToCart($id, (int) $quantity);

        if ($request->expectsJson()) {
            return response()->json([
                'success' => true,
                'message' => 'Thêm vào giỏ hàng thành công',
                'cart_count' => collect($cart)->sum('quantity'),
            ]);
        }

        return redirect()
            ->route('cart.index')
            ->with('success', 'Thêm vào giỏ hàng thành công');
    }

    public function buyNow(Request $request, $id)
    {
        $quantity = $request->quantity ?? 1;

        $this->addToCart($id, (int) $quantity);

        return redirect()
            ->route('cart.checkout');
    }

    public function checkout()
    {
        $cart = Session::get('cart', []);

        return view('client.cart.checkout', compact('cart'));
    }

    public function postCheckout(Request $request)
    {
        $request->validate(
            [
                'fullname' => 'required',
                'phone' => 'required',
                'address' => 'required',
            ],
            [
                'required' => ':attribute không được để trống',
            ],
            [
                'fullname' => 'Họ tên',
                'phone' => 'Số điện thoại',
                'address' => 'Địa chỉ',
            ]
        );

        $cart = Session::get('cart', []);

        if (empty($cart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống');
        }

        $customer = Customer::create([
            'fullname' => $request->fullname,
            'phone' => $request->phone,
            'address' => $request->address,
        ]);

        $total = 0;

        foreach ($cart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'total' => $total,
            'status' => 0,
        ]);

        foreach ($cart as $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['productid'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);
        }

        Session::forget('cart');

        return redirect()
            ->route('home')
            ->with('success', 'Đặt hàng thành công');
    }
}