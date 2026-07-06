<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Brand;
use App\Http\Requests\Admin\BrandRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class BrandController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($limit = 10)
    {
        $list = Brand::select(
            'id',
            'brandname',
            'slug',
            'image',
            'status'
        )
            ->orderBy('brandname')
            ->paginate($limit);

        return view('admin.brands.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('admin.brands.create');
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(BrandRequest $request)
    {
        try {
            // Upload hình ảnh nếu có chọn file
            $fileName = null;

            if ($request->hasFile('img')) {
                $file = $request->file('img');

                $fileName = Str::slug($request->brandname)
                    . '-' . time()
                    . '.' . $file->extension();

                // Lưu ảnh vào storage/app/public/brands
                $file->storeAs('brands', $fileName, 'public');
            }

            // Thêm dữ liệu thương hiệu
            Brand::create([
                'brandname' => $request->brandname,
                'slug' => $request->slug,
                'status' => $request->status,
                'description' => $request->description,
                'image' => $fileName,
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Thêm thương hiệu thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Thêm thương hiệu thất bại');
        }
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $brand = Brand::findOrFail($id);

        return view('admin.brands.edit', compact('brand'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(BrandRequest $request, string $id)
    {
        try {
            // Tìm thương hiệu theo id
            $brand = Brand::findOrFail($id);

            // Giữ lại hình ảnh cũ
            $fileName = $brand->image;

            // Nếu có chọn hình ảnh mới
            if ($request->hasFile('img')) {
                // Xóa hình ảnh cũ nếu có
                if ($fileName) {
                    Storage::disk('public')->delete('brands/' . $brand->image);
                }

                // Upload hình ảnh mới
                $file = $request->file('img');

                $fileName = Str::slug($request->brandname)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('brands', $fileName, 'public');
            }

            // Cập nhật dữ liệu thương hiệu
            $brand->update([
                'brandname' => $request->brandname,
                'slug' => $request->slug,
                'status' => $request->status,
                'description' => $request->description,
                'image' => $fileName,
            ]);

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Cập nhật thương hiệu thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Cập nhật thương hiệu thất bại');
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $brand = Brand::findOrFail($id);

            if ($brand->image) {
                Storage::disk('public')->delete('brands/' . $brand->image);
            }

            $brand->delete();

            return redirect()
                ->route('admin.brands.index')
                ->with('success', 'Xóa thương hiệu thành công');
        } catch (\Exception $e) {
            return back()
                ->with('error', 'Xóa thương hiệu thất bại');
        }
    }
}