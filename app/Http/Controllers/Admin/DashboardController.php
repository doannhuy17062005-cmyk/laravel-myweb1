<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Product;
use App\Models\User;
use App\Models\Customer;

class DashboardController extends Controller
{
    public function index()
    {
        $totalProducts = Product::count();
        $totalUsers = User::count();
        $totalOrders = Order::count();
        $totalRevenue = Order::where('status', 3)->sum('total'); // 3 = Đã giao

        $recentOrders = Order::with('customer')->orderBy('id', 'desc')->take(5)->get();
        $recentProducts = Product::orderBy('id', 'desc')->take(5)->get();

        return view('admin.dashboard', compact(
            'totalProducts',
            'totalUsers',
            'totalOrders',
            'totalRevenue',
            'recentOrders',
            'recentProducts'
        ));
    }
}