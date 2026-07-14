@extends('client.layouts.app')

@section('title', $category->catename)

@section('content')
    <h2 class="mb-3">Danh mục: {{ $category->catename }}</h2>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$product" />
            </div>
        @endforeach
    </div>

    {{ $products->links() }}
@endsection