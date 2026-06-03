<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function index()
    {
        $list = DB::table('categories')
            ->select('cateid', 'catename', 'slug', 'image', 'status')
            ->where('status', 1)
            ->orderBy('catename')
            ->get();

        return view('admin.categories.index', compact('list'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

    public function store(Request $request)
    {
        DB::table('categories')->insert([
            'catename' => $request->catename,
            'slug' => $request->slug
        ]);

        return redirect()->route('admin.categories.index');
    }

    public function show(string $id)
    {
        return "Hiển thị chi tiết danh mục có ID: " . $id;
    }

    public function edit(string $id)
    {
        return "Hiển thị form sửa danh mục có ID: " . $id;
    }

    public function update(Request $request, string $id)
    {
        return "Cập nhật danh mục có ID: " . $id;
    }

    public function destroy(string $id)
    {
        DB::table('categories')->where('cateid', $id)->delete();

        return redirect()->route('admin.categories.index');
    }
}