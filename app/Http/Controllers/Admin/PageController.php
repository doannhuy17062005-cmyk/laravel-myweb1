<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Page;
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class PageController extends Controller
{
    public function index($limit = 10)
    {
        $list = Page::select('id', 'title', 'slug', 'type', 'status')
            ->orderBy('type')
            ->orderBy('title')
            ->paginate($limit);

        return view('admin.pages.index', compact('list'));
    }

    public function create()
    {
        return view('admin.pages.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug',
            'type' => 'required|in:guide,policy',
            'status' => 'required|in:0,1',
        ]);

        try {
            Page::create([
                'title' => $request->title,
                'slug' => $request->slug,
                'type' => $request->type,
                'content' => $request->input('content'),
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.pages.index')
                ->with('success', 'Thêm trang thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Thêm trang thất bại: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function show(string $id)
    {
        //
    }

    public function edit(string $id)
    {
        $page = Page::findOrFail($id);
        return view('admin.pages.edit', compact('page'));
    }

    public function update(Request $request, string $id)
    {
        $page = Page::findOrFail($id);

        $request->validate([
            'title' => 'required|string|max:255',
            'slug' => 'required|string|max:255|unique:pages,slug,' . $page->id,
            'type' => 'required|in:guide,policy',
            'status' => 'required|in:0,1',
        ]);

        try {
            $page->update([
                'title' => $request->title,
                'slug' => $request->slug,
                'type' => $request->type,
                'content' => $request->input('content'),
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.pages.index')
                ->with('success', 'Cập nhật trang thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Cập nhật trang thất bại: ' . $e->getMessage())
                ->withInput();
        }
    }

    public function destroy(string $id)
    {
        try {
            $page = Page::findOrFail($id);
            $page->delete();

            return redirect()
                ->route('admin.pages.index')
                ->with('success', 'Xóa trang thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xóa trang thất bại');
        }
    }
}
