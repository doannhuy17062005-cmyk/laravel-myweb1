@extends('client.layouts.app')

@section('title', 'Cửa hàng')

@section('content')
    <div class="d-flex justify-content-between align-items-center border-bottom mb-4 pb-2">
        <h2 class="mb-0 text-uppercase">Cửa hàng</h2>
    </div>

    <div class="row">
        @foreach ($products as $product)
            <div class="col-md-3 mb-4">
                <x-client.product-card :product="$product" />
            </div>
        @endforeach
    </div>

    <div class="d-flex justify-content-center mt-4">
        {{ $products->links() }}
    </div>
@endsection
