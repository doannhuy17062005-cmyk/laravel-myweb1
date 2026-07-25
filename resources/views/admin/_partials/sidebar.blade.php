<div class="admin-sidebar bg-dark text-white p-3 vh-100">
    <h4 class="mb-4">
        <i class="bi bi-speedometer2"></i>
        Admin
    </h4>

    <ul class="nav flex-column">
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.dashboard') }}">
                <i class="bi bi-house-door"></i> Dashboard
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.orders.index') }}">
                <i class="bi bi-cart"></i> Đơn hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.customers.index') }}">
                <i class="bi bi-people"></i> Khách hàng
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.products.index') }}">
                <i class="bi bi-box-seam"></i> Sản phẩm
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.categories.index') }}">
                <i class="bi bi-tags"></i> Loại sản phẩm
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.brands.index') }}">
                <i class="bi bi-bookmark-star"></i> Thương hiệu
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.contacts.index') }}">
                <i class="bi bi-envelope"></i> Liên hệ
            </a>
        </li>
        
        @if(Auth::user()->role == 1)
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.users.index') }}">
                <i class="bi bi-person-badge"></i> Người dùng
            </a>
        </li>
        @endif

        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.posts.index') }}">
                <i class="bi bi-file-earmark-text"></i> Bài viết
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.banners.index') }}">
                <i class="bi bi-images"></i> Quản lý Banner
            </a>
        </li>
        <li class="nav-item">
            <a class="nav-link text-white" href="{{ route('admin.pages.index') }}">
                <i class="bi bi-file-earmark-medical"></i> Hướng dẫn & Chính sách
            </a>
        </li>
    </ul>
</div>