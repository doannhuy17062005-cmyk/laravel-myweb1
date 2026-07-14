<?php

namespace App\Http\Controllers\Admin;

use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use App\Models\Category;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use App\Http\Requests\Admin\CategoryRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;

class CategoryController extends Controller
{
    public function index($limit = 10)
    {
        $list = Category::select(
            'cateid',
            'catename',
            'slug',
            'image',
            'status'
        )
            ->orderBy('catename')
            ->paginate($limit);

        return view('admin.categories.index', compact('list'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(CategoryRequest $request)
    {
        try {
            $fileName = null;

            if ($request->hasFile('img')) {
                $file = $request->file('img');

                $fileName = Str::slug($request->catename)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('categories', $fileName, 'public');
            }

            Category::create([
                'catename' => $request->catename,
                'slug' => $request->slug,
                'status' => $request->status,
                'description' => $request->description,
                'image' => $fileName,
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Thêm loại sản phẩm thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Thêm loại sản phẩm thất bại');
        }
    }
    public function show(string $id)
    {
        return "Hiển thị chi tiết danh mục có ID: " . $id;
    }

    public function edit(string $id)
    {
        $category = Category::find($id);

        return view('admin.categories.edit', compact('category'));
    }

    public function update(CategoryRequest $request, string $id)
    {
        try {
            $category = Category::findOrFail($id);

            // Giữ lại hình ảnh cũ
            $fileName = $category->image;

            // Nếu có chọn hình ảnh mới
            if ($request->hasFile('img')) {
                // Xóa hình ảnh cũ
                if ($fileName) {
                    Storage::disk('public')->delete('categories/' . $category->image);
                }

                // Upload hình ảnh mới
                $file = $request->file('img');

                $fileName = Str::slug($request->catename)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('categories', $fileName, 'public');
            }

            $category->update([
                'catename' => $request->catename,
                'slug' => $request->slug,
                'status' => $request->status,
                'description' => $request->description,
                'image' => $fileName,
            ]);

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Cập nhật loại sản phẩm thành công');
        } catch (\Exception $e) {
            return back()
                ->withInput()
                ->with('error', 'Cập nhật loại sản phẩm thất bại');
        }
    }

    public function destroy(string $id)
    {
        try {
            Category::findOrFail($id)->delete();

            return redirect()
                ->route('admin.categories.index')
                ->with('success', 'Xóa thành công.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Thực hiện thất bại.');
        }
    }
    public function trash()
    {
        $limit = 10;

        $list = Category::onlyTrashed()
            ->select('cateid', 'catename', 'slug', 'image', 'status', 'deleted_at')
            ->orderBy('catename')
            ->paginate($limit);

        return view('admin.categories.trash', compact('list'));
    }
    // khôi phục dữ liệu đã xóa
    public function restore(string $id)
    {
        try {
            Category::onlyTrashed()->findOrFail($id)->restore();

            return redirect()
                ->route('admin.categories.trash')
                ->with('success', 'Khôi phục thành công.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Khôi phục thất bại.');
        }
    }
    // xóa vĩnh viễn
    public function forceDelete(string $id)
    {
        try {
            Category::onlyTrashed()->findOrFail($id)->forceDelete();

            return redirect()
                ->route('admin.categories.trash')
                ->with('success', 'Xóa vĩnh viễn thành công.');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xóa thất bại.');
        }
    }
}
