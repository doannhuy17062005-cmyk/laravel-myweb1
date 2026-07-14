@extends('client.layouts.app')

@section('title', 'Tìm kiếm')

@section('content')
    <h2 class="mb-3">Kết quả tìm kiếm: {{ $q }}</h2>

    @if ($products->count() == 0)
        <div class="alert alert-warning">
            Không tìm thấy sản phẩm phù hợp.
        </div>
    @else
        <div class="row">
            @foreach ($products as $product)
                <div class="col-md-3 mb-4">
                    <x-client.product-card :product="$product" />
                </div>
            @endforeach
        </div>

        {{ $products->appends(['q' => $q])->links() }}
    @endif
@endsection