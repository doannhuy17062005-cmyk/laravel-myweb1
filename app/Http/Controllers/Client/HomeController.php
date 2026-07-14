<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Product;

class HomeController extends Controller
{
    public function index()
    {
        $latestProducts = Product::where('status', 1)
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();

        $discountProducts = Product::where('status', 1)
            ->where('pricediscount', '>', 0)
            ->orderBy('id', 'desc')
            ->limit(8)
            ->get();

        return view('client.home.index', compact('latestProducts', 'discountProducts'));
    }
}