@php
    $menuCategories = \App\Models\Category::where('status', 1)
        ->orderBy('catename')
        ->get();

    $menuBrands = \App\Models\Brand::where('status', 1)
        ->orderBy('brandname')
        ->get();
@endphp

<nav class="navbar navbar-expand-lg client-navbar">
    <div class="container">
        <a class="navbar-brand" href="{{ route('home') }}">Trang chủ</a>

        <div class="collapse navbar-collapse show">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link fw-bold" href="{{ route('shop.index') }}">Cửa hàng</a>
                </li>
                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Loại sản phẩm
                    </a>

                    <ul class="dropdown-menu">
                        @foreach ($menuCategories as $category)
                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('products.category', $category->slug) }}">
                                    {{ $category->catename }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item dropdown">
                    <a class="nav-link dropdown-toggle" href="#" data-bs-toggle="dropdown">
                        Thương hiệu
                    </a>

                    <ul class="dropdown-menu">
                        @foreach ($menuBrands as $brand)
                            <li>
                                <a class="dropdown-item"
                                   href="{{ route('products.brand', $brand->slug) }}">
                                    {{ $brand->brandname }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                </li>

                <li class="nav-item">
                    <a class="nav-link" href="{{ route('posts.index') }}">Bài viết</a>
                </li>
            </ul>
        </div>
    </div>
</nav>