<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Post;
use App\Http\Requests\Admin\PostRequest;
use Illuminate\Support\Str;
use Illuminate\Support\Facades\Storage;
use App\Models\User;

class PostController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index($limit = 10)
    {
        $list = Post::with([
            'user:id,fullname'
        ])
            ->select(
                'id',
                'title',
                'slug',
                'image',
                'userid',
                'status'
            )
            ->orderBy('title')
            ->paginate($limit);

        return view('admin.posts.index', compact('list'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $users = User::select('id', 'fullname')->get();

        return view('admin.posts.create', compact('users'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(PostRequest $request)
    {
        try {
            $fileName = null;

            if ($request->hasFile('img')) {
                $file = $request->file('img');

                $fileName = Str::slug($request->title)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('posts', $fileName, 'public');
            }

            Post::create([
                'title' => $request->title,
                'slug' => $request->slug,
                'image' => $fileName,
                'content' => $request->input('content'),
                // ĐÃ SỬA: Khóa bên trái đổi thành 'userid' (khớp Model), vế phải lấy từ form là 'user_id' (khớp View)
                'userid' => $request->input('user_id'),
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.posts.index')
                ->with('success', 'Thêm bài viết thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Thêm bài viết thất bại: ' . $e->getMessage())
                ->withInput();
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
        $post = Post::findOrFail($id);
        $users = User::select('id', 'fullname')->get();

        return view('admin.posts.edit', compact('post', 'users'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(PostRequest $request, string $id)
    {
        try {
            $post = Post::findOrFail($id);

            $fileName = $post->image;

            if ($request->hasFile('img')) {
                if ($post->image) {
                    Storage::disk('public')->delete('posts/' . $post->image);
                }

                $file = $request->file('img');

                $fileName = Str::slug($request->title)
                    . '-' . time()
                    . '.' . $file->extension();

                $file->storeAs('posts', $fileName, 'public');
            }

            $post->update([
                'title' => $request->title,
                'slug' => $request->slug,
                'image' => $fileName,
                'content' => $request->input('content'),
                // ĐÃ SỬA: Khóa bên trái đổi thành 'userid' (khớp Model), vế phải lấy từ form là 'user_id' (khớp View)
                'userid' => $request->input('user_id'),
                'status' => $request->status,
            ]);

            return redirect()
                ->route('admin.posts.index')
                ->with('success', 'Cập nhật bài viết thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Cập nhật bài viết thất bại: ' . $e->getMessage())
                ->withInput();
        }
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        try {
            $post = Post::findOrFail($id);

            if ($post->image) {
                Storage::disk('public')->delete('posts/' . $post->image);
            }

            $post->delete();

            return redirect()
                ->route('admin.posts.index')
                ->with('success', 'Xóa bài viết thành công');
        } catch (\Exception $e) {
            return redirect()
                ->back()
                ->with('error', 'Xóa bài viết thất bại');
        }
    }
}