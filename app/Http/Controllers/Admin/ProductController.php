<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;

class ProductController extends Controller
{
    public function index($limit = 10)
    {
        $list = Product::with([
            'category:cateid,catename',
            'brand:id,brandname'
        ])
        ->select('id', 'productname', 'price', 'image', 'cateid', 'brandid', 'status')
        ->orderBy('productname')
        ->paginate($limit);

        return view('admin.products.index', compact('list'));
    }

    public function create()
    {
        $categories = Category::select('cateid', 'catename')->get();
        $brands = Brand::select('id', 'brandname')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(Request $request)
    {
        Product::create([
            'productname' => $request->productname,
            'slug' => $request->slug,
            'price' => $request->price,
            'cateid' => $request->cateid,
            'brandid' => $request->brandid,
            'status' => $request->status,
            'image' => null
        ]);

        return redirect()->route('admin.products.index');
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $product = Product::find($id);
        $categories = Category::select('cateid', 'catename')->get();
        $brands = Brand::select('id', 'brandname')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(Request $request, string $id)
    {
        Product::where('id', $id)->update([
            'productname' => $request->productname,
            'slug' => $request->slug,
            'price' => $request->price,
            'cateid' => $request->cateid,
            'brandid' => $request->brandid,
            'status' => $request->status
        ]);

        return redirect()->route('admin.products.index');
    }

    public function destroy(string $id)
    {
        Product::where('id', $id)->delete();

        return redirect()->route('admin.products.index');
    }
}