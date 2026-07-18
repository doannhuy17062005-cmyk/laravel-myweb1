@extends('client.layouts.app')

@section('title', $title)

@section('content')
<div class="bg-white p-4 rounded shadow-sm">
    <nav aria-label="breadcrumb">
        <ol class="breadcrumb">
            <li class="breadcrumb-item"><a href="{{ route('home') }}" class="text-decoration-none text-danger">Trang chủ</a></li>
            <li class="breadcrumb-item active" aria-current="page">{{ $title }}</li>
        </ol>
    </nav>
    
    <h2 class="mb-4 text-uppercase border-bottom pb-2">{{ $title }}</h2>

    <div class="page-content" style="min-height: 400px; line-height: 1.8;">
        @if(view()->exists("client.pages.content.{$slug}"))
            @include("client.pages.content.{$slug}")
        @else
            <p>Nội dung đang được cập nhật cho trang <strong>{{ $title }}</strong>...</p>
            <p>Cảm ơn quý khách đã quan tâm đến chính sách và hướng dẫn của Lip Beauty. Vui lòng quay lại sau để xem thông tin chi tiết.</p>
        @endif
        
        <div class="mt-5">
            <a href="{{ route('home') }}" class="btn btn-outline-danger"><i class="bi bi-arrow-left"></i> Quay lại trang chủ</a>
        </div>
    </div>
</div>
@endsection
