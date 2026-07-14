@extends('client.layouts.app')

@section('title', $brand->brandname)

@section('content')
    <h2 class="mb-3">Thương hiệu: {{ $brand->brandname }}</h2>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$product" />
            </div>
        @endforeach
    </div>

    {{ $products->links() }}
@endsection