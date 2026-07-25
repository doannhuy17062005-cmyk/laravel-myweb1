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
                        @foreach ($categories as $category)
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
                        @foreach ($brands as $brand)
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
                <li class="nav-item">
                    <a class="nav-link fw-bold text-warning" href="{{ route('contact.index') }}">Liên hệ</a>
                </li>
            </ul>
        </div>
    </div>
</nav>