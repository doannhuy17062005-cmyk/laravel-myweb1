<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category; // 1. Bổ sung dòng này để import Model Category
use App\Models\Banner;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(20)
            ->get();

        $discountProducts = Product::where('status', 1)
            ->where('pricediscount', '>', 0)
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();

        // 2. Truy vấn lấy danh mục (có thể tuỳ chỉnh lại điều kiện where nếu muốn)
        $categories = Category::all(); 

        $banners = Banner::where('status', 1)->get();

        // 3. Truyền thêm 'categories' vào view
        return view('client.home.index', compact('latestProducts', 'discountProducts', 'categories', 'banners'));
    }
}