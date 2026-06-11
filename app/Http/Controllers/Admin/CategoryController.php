<?php

namespace App\Http\Controllers\Admin;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Http\Request;
use App\Models\Category;

class CategoryController extends Controller
{
    public function index($limit = 10)
    {
        $list = Category::select('cateid', 'catename', 'slug', 'image', 'status')
            ->orderBy('catename')
            ->paginate($limit);

        return view('admin.categories.index', compact('list'));
    }

    public function create()
    {
        return view('admin.categories.create');
    }

   public function store(Request $request)
    {
    Category::create([
        'catename' => $request->catename,
        'slug' => $request->slug,
        'status' => $request->status
    ]);

    return redirect()->route('admin.categories.index');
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

    public function update(Request $request, string $id)
    {
        Category::where('cateid', $id)->update([
            'catename' => $request->catename,
            'slug' => $request->slug,
            'status' => $request->status
        ]);

        return redirect()->route('admin.categories.index');
    }

    public function destroy(string $id)
    {
        DB::table('categories')->where('cateid', $id)->delete();

        return redirect()->route('admin.categories.index');
    }
}