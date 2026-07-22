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

    public function newProducts()
    {
        $products = Product::where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(12);

        $pageTitle = 'Sản phẩm mới nhất';

        return view('client.product.category', compact('products', 'pageTitle'));
    }

    public function show($slug)
    {
        $product = Product::select(
            'id', 'cateid', 'brandid', 'productname', 'slug', 'price', 'pricediscount', 'image', 'description'
        )
        ->with([
            'category:cateid,catename',
            'brand:id,brandname',
            'images:id,product_id,image'
        ])
        ->where('slug', $slug)
        ->firstOrFail();

        $relatedProducts = Product::where('cateid', $product->cateid)
            ->where('id', '<>', $product->id)
            ->where('status', 1)
            ->take(4)
            ->get();

        $category = $product->category;
        $brand = $product->brand;

        return view('client.product.show', compact(
            'product',
            'category',
            'brand',
            'relatedProducts'
        ));
    }

    public function category($slug, $limit = 12)
    {
        $products = Product::select(
            'products.id',
            'products.productname',
            'products.slug',
            'products.price',
            'products.pricediscount',
            'products.image',
            'categories.catename'
        )
        ->join('categories', 'products.cateid', '=', 'categories.cateid')
        ->where('categories.slug', $slug)
        ->where('products.status', 1)
        ->paginate($limit);

        $pageTitle = $products->isNotEmpty() ? $products->first()->catename : 'Danh mục';

        return view('client.product.category', compact('products', 'pageTitle'));
    }

    public function brand($slug, $limit = 12)
    {
        $products = Product::select(
            'products.id',
            'products.productname',
            'products.slug',
            'products.price',
            'products.pricediscount',
            'products.image',
            'brands.brandname'
        )
        ->join('brands', 'products.brandid', '=', 'brands.id')
        ->where('brands.slug', $slug)
        ->where('products.status', 1)
        ->paginate($limit);

        $pageTitle = $products->isNotEmpty() ? $products->first()->brandname : 'Thương hiệu';

        return view('client.product.brand', compact('products', 'pageTitle'));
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
