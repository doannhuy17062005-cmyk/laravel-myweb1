@extends('client.layouts.app')

@section('title', $post->title)

@section('content')
<div class="row">
    <div class="col-md-8">
        <div class="bg-white p-4 rounded shadow-sm">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-danger">Trang chủ</a></li>
                    <li class="breadcrumb-item"><a href="{{ route('posts.index') }}" class="text-decoration-none text-danger">Bài viết</a></li>
                    <li class="breadcrumb-item active" aria-current="page">{{ Str::limit($post->title, 30) }}</li>
                </ol>
            </nav>
            
            <h1 class="mb-3 fw-bold">{{ $post->title }}</h1>
            
            <p class="text-muted mb-4 border-bottom pb-3">
                <i class="bi bi-calendar3"></i> Đăng lúc: {{ $post->created_at->format('H:i d/m/Y') }}
            </p>

            <div class="post-content" style="line-height: 1.8;">
                {!! $post->content !!}
            </div>
            
            <div class="mt-5">
                <a href="{{ route('posts.index') }}" class="btn btn-outline-danger"><i class="bi bi-arrow-left"></i> Quay lại danh sách</a>
            </div>
        </div>
    </div>
    
    <div class="col-md-4 mt-4 mt-md-0">
        <div class="bg-white p-4 rounded shadow-sm">
            <h4 class="border-bottom pb-2 mb-3 text-uppercase">Bài viết khác</h4>
            
            @if ($relatedPosts->count() > 0)
                <ul class="list-unstyled">
                    @foreach ($relatedPosts as $relPost)
                        <li class="mb-3 d-flex align-items-center gap-3 border-bottom pb-2">
                            @if ($relPost->image)
                                <img src="{{ asset('storage/posts/' . $relPost->image) }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default.png') }}" class="rounded" style="width: 80px; height: 60px; object-fit: cover;">
                            @endif
                            <a href="{{ route('posts.show', $relPost->slug) }}" class="text-decoration-none text-dark fw-bold" style="font-size: 0.95rem;">
                                {{ Str::limit($relPost->title, 50) }}
                            </a>
                        </li>
                    @endforeach
                </ul>
            @else
                <p class="text-muted">Không có bài viết nào khác.</p>
            @endif
        </div>
    </div>
</div>
@endsection
