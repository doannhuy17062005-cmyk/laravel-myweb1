<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function index(Request $request)
    {
        $categories = Category::where('status', 1)->get();

        $newProducts = Product::where('status', 1)
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        $discountProducts = Product::where('status', 1)
            ->where('pricediscount', '>', 0)
            ->whereColumn('pricediscount', '<', 'price')
            ->orderBy('id', 'desc')
            ->take(8)
            ->get();

        $query = Product::where('status', 1);

        if ($request->has('category') && $request->category != '') {
            $query->whereHas('category', function ($q) use ($request) {
                $q->where('slug', $request->category);
            });
        }

        if ($request->has('min_price') && $request->min_price != '') {
            $query->where(function($q) use ($request) {
                $q->where('pricediscount', '>=', $request->min_price)
                  ->where('pricediscount', '>', 0)
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('pricediscount', 0)
                          ->where('price', '>=', $request->min_price);
                  });
            });
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where(function($q) use ($request) {
                $q->where(function($sub) use ($request) {
                      $sub->where('pricediscount', '>', 0)
                          ->where('pricediscount', '<=', $request->max_price);
                  })
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('pricediscount', 0)
                          ->where('price', '<=', $request->max_price);
                  });
            });
        }

        $products = $query->orderBy('id', 'desc')->paginate(8)->withQueryString();

        $currentCategory = $request->category;
        $minPrice = $request->min_price;
        $maxPrice = $request->max_price;

        return view('client.product.index', compact('categories', 'newProducts', 'discountProducts', 'products', 'currentCategory', 'minPrice', 'maxPrice'));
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
            'id', 'cateid', 'brandid', 'productname', 'slug', 'price', 'pricediscount', 'image', 'description', 'StockQuantity'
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

    public function category($slug, $limit = 8)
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

    public function brand($slug, $limit = 8)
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
        $minPrice = $request->min_price;
        $maxPrice = $request->max_price;

        $query = Product::where('status', 1)
            ->where('productname', 'like', '%' . $q . '%');

        if ($request->has('min_price') && $request->min_price != '') {
            $query->where(function($qBuilder) use ($request) {
                $qBuilder->where('pricediscount', '>=', $request->min_price)
                  ->where('pricediscount', '>', 0)
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('pricediscount', 0)
                          ->where('price', '>=', $request->min_price);
                  });
            });
        }

        if ($request->has('max_price') && $request->max_price != '') {
            $query->where(function($qBuilder) use ($request) {
                $qBuilder->where(function($sub) use ($request) {
                      $sub->where('pricediscount', '>', 0)
                          ->where('pricediscount', '<=', $request->max_price);
                  })
                  ->orWhere(function($sub) use ($request) {
                      $sub->where('pricediscount', 0)
                          ->where('price', '<=', $request->max_price);
                  });
            });
        }

        $products = $query->orderBy('id', 'desc')->paginate(8)->withQueryString();

        if ($request->ajax()) {
            return response()->json($products->items());
        }

        return view('client.product.search', compact('products', 'q', 'minPrice', 'maxPrice'));
    }
}
