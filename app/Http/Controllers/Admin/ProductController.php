<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Product;
use App\Models\Category;
use App\Models\Brand;
use App\Http\Requests\Admin\ProductRequest;
use App\Models\ProductImage;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;


class ProductController extends Controller
{
    public function index($limit = 10)
    {
        $list = Product::with([
            'category:cateid,catename',
            'brand:id,brandname'
        ])
            ->select(
                'id',
                'productname',
                'price',
                'StockQuantity',
                'image',
                'status',
                'cateid',
                'brandid'
            )
            ->orderBy('productname')
            ->paginate($limit);

        return view('admin.products.index', compact('list'));
    }

    public function create()
    {
        $categories = Category::select('cateid', 'catename', 'slug')->get();
        $brands = Brand::select('id', 'brandname')->get();

        return view('admin.products.create', compact('categories', 'brands'));
    }

    public function store(ProductRequest $request)
    {
        try {
            // Upload hình ảnh chính
            $fileName = null;

            if ($request->hasFile('img')) {
                $file = $request->file('img');

                $fileName = Str::slug($request->productname)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('products', $fileName, 'public');
            }

            // Lưu sản phẩm
            $product = Product::create([
                'productname' => $request->productname,
                'slug' => $request->slug,
                'cateid' => $request->cateid,
                'brandid' => $request->brandid,
                'price' => $request->price,
                'StockQuantity' => $request->StockQuantity ?? 0,
                'pricediscount' => $request->pricediscount ?? 0,
                'description' => $request->description,
                'status' => $request->status,
                'image' => $fileName,
            ]);

            // Upload hình ảnh phụ
            if ($request->hasFile('imgs')) {
                $i = 1;
                $time = time();

                foreach ($request->file('imgs') as $file) {
                    $fileName = $product->id
                        . '_' . $time
                        . '_' . $i
                        . '.' . $file->extension();

                    $file->storeAs('products', $fileName, 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $fileName,
                    ]);

                    $i++;
                }
            }

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Thêm sản phẩm thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }
    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $product = Product::with('images')->findOrFail($id);

        $categories = Category::select('cateid', 'catename', 'slug')->get();

        $brands = Brand::select('id', 'brandname')->get();

        return view('admin.products.edit', compact('product', 'categories', 'brands'));
    }

    public function update(ProductRequest $request, string $id)
    {
        try {
            $product = Product::findOrFail($id);

            // Giữ lại hình ảnh chính cũ
            $fileName = $product->image;

            // Nếu có chọn hình ảnh chính mới
            if ($request->hasFile('img')) {
                // Xóa hình ảnh chính cũ
                if ($fileName) {
                    Storage::disk('public')->delete('products/' . $product->image);
                }

                // Upload hình ảnh chính mới
                $file = $request->file('img');

                $fileName = Str::slug($request->productname)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('products', $fileName, 'public');
            }

            // Cập nhật thông tin sản phẩm
            $product->update([
                'productname' => $request->productname,
                'slug' => $request->slug,
                'cateid' => $request->cateid,
                'brandid' => $request->brandid,
                'price' => $request->price,
                'StockQuantity' => $request->StockQuantity ?? 0,
                'pricediscount' => $request->pricediscount ?? 0,
                'description' => $request->description,
                'status' => $request->status,
                'image' => $fileName,
            ]);

            // Nếu có chọn thêm hình ảnh phụ mới
            if ($request->hasFile('imgs')) {
                $i = 1;
                $time = time();

                foreach ($request->file('imgs') as $file) {
                    $subFileName = $product->id
                        . '_' . $time
                        . '_' . $i
                        . '.' . $file->extension();

                    $file->storeAs('products', $subFileName, 'public');

                    ProductImage::create([
                        'product_id' => $product->id,
                        'image' => $subFileName,
                    ]);

                    $i++;
                }
            }

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Cập nhật sản phẩm thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', $e->getMessage());
        }
    }

    public function destroyImage(string $id)
    {
        try {
            $image = ProductImage::findOrFail($id);

            // Xóa file hình ảnh trong storage/app/public/products
            if ($image->image) {
                Storage::disk('public')->delete('products/' . $image->image);
            }

            // Xóa bản ghi trong bảng product_images
            $image->delete();

            return back()
                ->with('success', 'Xóa hình ảnh phụ thành công');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Xóa hình ảnh phụ thất bại');
        }
    }

    public function destroy(string $id)
    {
        try {
            $product = Product::with('images')->findOrFail($id);

            // Xóa hình ảnh chính
            if ($product->image) {
                Storage::disk('public')->delete('products/' . $product->image);
            }

            // Xóa các hình ảnh phụ
            foreach ($product->images as $image) {
                if ($image->image) {
                    Storage::disk('public')->delete('products/' . $image->image);
                }
            }

            // Xóa bản ghi (cascade hoặc xóa thủ công)
            $product->images()->delete();
            $product->delete();

            return redirect()
                ->route('admin.products.index')
                ->with('success', 'Xóa sản phẩm thành công');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Lỗi xóa sản phẩm: ' . $e->getMessage());
        }
    }
}
