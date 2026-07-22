<nav class="navbar navbar-light bg-light admin-header">
    <div class="container-fluid">
        <div class="d-flex align-items-center">
            <span class="navbar-brand mb-0 h1 me-3">Admin Panel</span>
        </div>

        <div class="d-flex align-items-center gap-3">
            <span>Xin chào <strong>{{ Auth::user()->fullname }}</strong></span>

            <a href="{{ route('admin.password.change') }}" class="text-decoration-none">
                <i class="bi bi-key"></i> Đổi mật khẩu
            </a>

            <form action="{{ route('admin.logout') }}" method="POST" class="m-0">
                @csrf
                <button type="submit" class="btn btn-link p-0 text-decoration-none text-danger">
                    <i class="bi bi-box-arrow-right"></i> Đăng xuất
                </button>
            </form>
        </div>
    </div>
</nav>