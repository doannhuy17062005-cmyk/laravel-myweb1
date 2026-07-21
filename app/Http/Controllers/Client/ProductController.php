<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index()
    {
        $products = Product::where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('client.product.index', compact('products'));
    }

    public function show($slug)
    {
        $product = Product::with('images')
            ->where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $category = Category::where('cateid', $product->cateid)->first();

        $brand = Brand::where('id', $product->brandid)->first();

        $relatedProducts = Product::where('status', 1)
            ->where('id', '!=', $product->id)
            ->where(function ($query) use ($product) {
                $query->where('cateid', $product->cateid)
                    ->orWhere('brandid', $product->brandid);
            })
            ->orderBy('id', 'desc')
            ->limit(4)
            ->get();

        return view('client.product.show', compact(
            'product',
            'category',
            'brand',
            'relatedProducts'
        ));
    }

    public function category($slug)
    {
        $category = Category::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $products = Product::where('cateid', $category->cateid)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('client.product.category', compact('category', 'products'));
    }

    public function brand($slug)
    {
        $brand = Brand::where('slug', $slug)
            ->where('status', 1)
            ->firstOrFail();

        $products = Product::where('brandid', $brand->id)
            ->where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(8);

        return view('client.product.brand', compact('brand', 'products'));
    }

    public function search(Request $request)
    {
        $q = $request->q;

        $products = Product::where('status', 1)
            ->where('productname', 'like', '%' . $q . '%')
            ->orderBy('id', 'desc')
            ->paginate(8);

        if ($request->ajax()) {
            return response()->json($products->items());
        }

        return view('client.product.search', compact('products', 'q'));
    }
}
