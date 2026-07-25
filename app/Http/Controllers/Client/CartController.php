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

    private function addToCartLogic($id, $quantity = 1)
    {
        $product = Product::where('status', 1)->findOrFail($id);

        $cart = Session::get('cart', []);

        $price = $product->pricediscount > 0
            ? $product->pricediscount
            : $product->price;

        $currentQty = isset($cart[$id]) ? $cart[$id]['quantity'] : 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $product->StockQuantity) {
            throw new \Exception('Số lượng sản phẩm trong kho không đủ!');
        }

        if (isset($cart[$id])) {
            $cart[$id]['quantity'] = $newQty;
        } else {
            $cart[$id] = [
                'productid' => $product->id,
                'proname' => $product->productname,
                'quantity' => $newQty,
                'price' => $price,
                'image' => $product->image,
                'slug' => $product->slug,
            ];
        }

        Session::put('cart', $cart);

        return $cart;
    }

    public function addToCart(Request $request, $id)
    {
        try {
            $quantity = max(1, (int) ($request->quantity ?? 1));
            $cart = $this->addToCartLogic($id, $quantity);

            if ($request->expectsJson()) {
                return response()->json([
                    'status' => true,
                    'message' => 'Đã thêm sản phẩm vào giỏ hàng.',
                    'cartCount' => collect($cart)->sum('quantity'),
                ]);
            }

            return redirect()
                ->route('cart.index')
                ->with('success', 'Thêm vào giỏ hàng thành công');
        } catch (\Exception $e) {
            if ($request->expectsJson()) {
                return response()->json([
                    'status' => false,
                    'message' => $e->getMessage(),
                ], 400);
            }
            return back()->with('error', $e->getMessage());
        }
    }

    public function buyNow(Request $request, $id)
    {
        try {
            $quantity = max(1, (int) ($request->quantity ?? 1));
            $this->addToCartLogic($id, $quantity);

            return redirect()
                ->route('cart.checkout', ['selected_items' => [$id]]);
        } catch (\Exception $e) {
            return back()->with('error', $e->getMessage());
        }
    }

    public function updateAjax(Request $request)
    {
        $cart = Session::get('cart', []);
        $id = $request->id;
        $quantity = max(1, (int) $request->quantity);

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
            'status' => true,
            'item_total' => isset($cart[$id]) ? number_format($cart[$id]['price'] * $cart[$id]['quantity'], 0, ',', '.') . ' đ' : '0 đ',
            'cart_total' => number_format($total, 0, ',', '.') . ' đ',
            'cartCount' => collect($cart)->sum('quantity'),
        ]);
    }

    public function removeCart(Request $request, $id = null)
    {
        $cart = Session::get('cart', []);
        
        if ($id) {
            $ids = [$id];
        } else {
            $ids = $request->ids;
        }

        if (is_array($ids)) {
            foreach ($ids as $remId) {
                if (isset($cart[$remId])) {
                    unset($cart[$remId]);
                }
            }
        } else {
            $remId = $ids;
            if (isset($cart[$remId])) {
                unset($cart[$remId]);
            }
        }
        
        Session::put('cart', $cart);

        $total = collect($cart)->sum(function ($item) {
            return $item['price'] * $item['quantity'];
        });

        return response()->json([
            'status' => true,
            'message' => 'Đã xóa sản phẩm.',
            'cartCount' => collect($cart)->sum('quantity'),
            'total' => number_format($total, 0, ',', '.') . ' đ',
            'isEmpty' => empty($cart)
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

        $customer = Customer::where('phone', $request->phone)->first();
        $customerid = null;
        if (empty($customer)) {
            $cus_afterinsert = Customer::create([
                'fullname' => $request->fullname,
                'phone' => $request->phone,
                'address' => $request->address,
                'email' => $request->email ?? ''
            ]);
            $customerid = $cus_afterinsert->id;
        } else {
            $customerid = $customer->id;
        }

        $total = 0;

        foreach ($checkoutCart as $item) {
            $total += $item['price'] * $item['quantity'];
        }

        $order = Order::create([
            'customer_id' => $customerid,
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