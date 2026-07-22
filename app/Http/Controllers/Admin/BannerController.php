<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Banner;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class BannerController extends Controller
{
    public function index()
    {
        $banners = Banner::orderBy('id', 'desc')->paginate(10);
        return view('admin.banners.index', compact('banners'));
    }

    public function create()
    {
        return view('admin.banners.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'required|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        $imagePath = null;
        if ($request->hasFile('image')) {
            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->extension();
            $file->storeAs('banners', $fileName, 'public');
            $imagePath = $fileName;
        }

        Banner::create([
            'title' => $request->title,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Thêm banner thành công.');
    }

    public function edit(Banner $banner)
    {
        return view('admin.banners.edit', compact('banner'));
    }

    public function update(Request $request, Banner $banner)
    {
        $request->validate([
            'title' => 'required|max:255',
            'image' => 'nullable|image|mimes:jpeg,png,jpg,webp|max:2048',
            'status' => 'required|in:0,1',
        ]);

        $imagePath = $banner->image;

        if ($request->hasFile('image')) {
            if ($banner->image && Storage::disk('public')->exists('banners/' . $banner->image)) {
                Storage::disk('public')->delete('banners/' . $banner->image);
            }

            $file = $request->file('image');
            $fileName = time() . '_' . Str::slug($request->title) . '.' . $file->extension();
            $file->storeAs('banners', $fileName, 'public');
            $imagePath = $fileName;
        }

        $banner->update([
            'title' => $request->title,
            'image' => $imagePath,
            'status' => $request->status,
        ]);

        return redirect()->route('admin.banners.index')->with('success', 'Cập nhật banner thành công.');
    }

    public function destroy(Banner $banner)
    {
        if ($banner->image && Storage::disk('public')->exists('banners/' . $banner->image)) {
            Storage::disk('public')->delete('banners/' . $banner->image);
        }
        
        $banner->delete();

        return redirect()->route('admin.banners.index')->with('success', 'Xóa banner thành công.');
    }
}
