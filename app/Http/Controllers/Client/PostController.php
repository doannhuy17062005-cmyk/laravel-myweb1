<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use App\Models\Post;
use Illuminate\Http\Request;

class PostController extends Controller
{
    public function index()
    {
        $posts = Post::where('status', 1)
            ->orderBy('id', 'desc')
            ->paginate(12);

        return view('client.post.index', compact('posts'));
    }

    public function show($slug)
    {
        $post = Post::where('status', 1)->where('slug', $slug)->firstOrFail();
        
        $relatedPosts = Post::where('status', 1)
            ->where('id', '!=', $post->id)
            ->orderBy('id', 'desc')
            ->limit(5)
            ->get();

        return view('client.post.show', compact('post', 'relatedPosts'));
    }
}
