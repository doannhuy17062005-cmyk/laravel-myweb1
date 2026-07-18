@extends('client.layouts.app')

@section('title', 'Bài viết')

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-danger">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">Bài viết</li>
        </ol>
    </nav>
    
    <h2 class="mb-4 text-uppercase border-bottom pb-2">Góc làm đẹp</h2>

    @if ($posts->count() > 0)
        <div class="row">
            @foreach ($posts as $post)
                <div class="col-md-4 mb-4">
                    <div class="card h-100 border-0 shadow-sm">
                        <a href="{{ route('posts.show', $post->slug) }}">
                            @if ($post->image)
                                <img src="{{ asset('storage/posts/' . $post->image) }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @else
                                <img src="{{ asset('images/default.png') }}" class="card-img-top" style="height: 200px; object-fit: cover;">
                            @endif
                        </a>
                        <div class="card-body">
                            <h5 class="card-title">
                                <a href="{{ route('posts.show', $post->slug) }}" class="text-decoration-none text-dark fw-bold">
                                    {{ $post->title }}
                                </a>
                            </h5>
                            <p class="text-muted small mb-2"><i class="bi bi-calendar3"></i> {{ $post->created_at->format('d/m/Y') }}</p>
                            <p class="card-text text-secondary">{{ Str::limit(strip_tags($post->content), 100) }}</p>
                        </div>
                    </div>
                </div>
            @endforeach
        </div>

        <div class="d-flex justify-content-center mt-4">
            {{ $posts->links('pagination::bootstrap-5') }}
        </div>
    @else
        <div class="alert alert-warning">
            Hiện chưa có bài viết nào.
        </div>
    @endif
</div>
@endsection
