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

    public function updateAjax(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->id;
        $quantity = (int) $request->quantity;

        if (isset($cart[$id])) {
            if ($quantity > 0) {
                $cart[$id]['quantity'] = $quantity;
            } else {
                unset($cart[$id]);
            }
            Session::put('cart', $cart);
        }

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return response()->json([
            'success' => true,
            'item_total' => isset($cart[$id]) ? number_format($cart[$id]['price'] * $cart[$id]['quantity'], 0, ',', '.') . ' đ' : '0 đ',
            'cart_total' => number_format($total, 0, ',', '.') . ' đ',
            'cart_count' => collect($cart)->sum('quantity'),
        ]);
    }

    public function removeAjax(Request $request)
    {
        $cart = Session::get('cart', []);
        $ids = $request->ids;

        if (is_array($ids)) {
            foreach ($ids as $id) {
                if (isset($cart[$id])) {
                    unset($cart[$id]);
                }
            }
        } else {
            $id = $ids;
            if (isset($cart[$id])) {
                unset($cart[$id]);
            }
        }
        
        Session::put('cart', $cart);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return response()->json([
            'success' => true,
            'cart_total' => number_format($total, 0, ',', '.') . ' đ',
            'cart_count' => collect($cart)->sum('quantity'),
        ]);
    }

    public function checkout(Request $request)
    {
        $cart = Session::get('cart', []);
        $selectedIds = $request->selected_items;
        
        $checkoutCart = [];
        if (!empty($selectedIds) && is_array($selectedIds)) {
            foreach ($selectedIds as $id) {
                if (isset($cart[$id])) {
                    $checkoutCart[$id] = $cart[$id];
                }
            }
        } else {
            $checkoutCart = $cart; // fallback to all items if none specified
        }
        
        if (empty($checkoutCart)) {
            return redirect()->route('cart.index')->with('error', 'Không có sản phẩm nào để thanh toán');
        }

        Session::put('checkout_cart', $checkoutCart);

        return view('client.cart.checkout', compact('checkoutCart'));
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

        $checkoutCart = Session::get('checkout_cart', []);

        if (empty($checkoutCart)) {
            return redirect()
                ->route('cart.index')
                ->with('error', 'Giỏ hàng đang trống');
        }

        $customer = Customer::firstOrCreate(
            ['phone' => $request->phone],
            [
                'fullname' => $request->fullname,
                'address' => $request->address,
            ]
        );

        $total = 0;

        foreach ($checkoutCart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_id' => $customer->id,
            'total' => $total,
            'status' => 0,
        ]);

        $cart = Session::get('cart', []);

        foreach ($checkoutCart as $id => $item) {
            OrderItem::create([
                'order_id' => $order->id,
                'product_id' => $item['productid'],
                'price' => $item['price'],
                'quantity' => $item['quantity'],
                'total' => $item['price'] * $item['quantity'],
            ]);

            // Remove from main cart
            if (isset($cart[$id])) {
                unset($cart[$id]);
            }
        }

        Session::put('cart', $cart);
        Session::forget('checkout_cart');

        return redirect()
            ->route('cart.checkout')
            ->with('success', 'Đặt hàng thành công!');
    }
}