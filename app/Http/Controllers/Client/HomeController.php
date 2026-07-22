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
        // Sản phẩm mới nhất (lấy 8 sản phẩm mới nhất)
        $newProducts = Product::where('status', 1)
            ->select(
                'id',
                'productname',
                'price',
                'pricediscount',
                'image',
                'status', 'slug'
            )
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        // Sản phẩm giảm giá (lấy 8 sản phẩm mới nhất)
        $saleProducts = Product::where('status', 1)
            ->select(
                'id',
                'productname',
                'price',
                'pricediscount',
                'image',
                'status', 'slug'
            )
            ->where('pricediscount', '>', 0)
            ->orderByDesc('created_at')
            ->take(8)
            ->get();

        $banners = Banner::where('status', 1)->get();

        return view('client.home.index', compact('newProducts', 'saleProducts', 'banners'));
    }
}