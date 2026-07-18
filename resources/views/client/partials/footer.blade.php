<footer class="footer mt-5 bg-dark text-white pt-5 pb-3">
    <div class="container">
        <div class="row">
            <!-- Logo -->
            <div class="col-md-3 mb-4">
                <h3 class="fw-bold text-danger mb-3"><i class="bi bi-suit-heart-fill"></i> Lip Beauty</h3>
                <p><i class="bi bi-geo-alt me-2"></i> 123 Nguyễn Văn Linh, Quận 7, TP.HCM</p>
                <p><i class="bi bi-telephone me-2"></i> 0909 888 999</p>
                <p><i class="bi bi-envelope me-2"></i> support@lipbeauty.com</p>
            </div>

            <!-- Chính sách -->
            <div class="col-md-3 mb-4">
                <h5 class="mb-3 text-uppercase fw-bold border-bottom border-secondary pb-2">Chính Sách</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('page.show', 'chinh-sach-giao-hang') }}" class="text-white text-decoration-none">Chính sách giao hàng</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'doi-tra-hoan-tien') }}" class="text-white text-decoration-none">Đổi trả & Hoàn tiền</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'bao-hanh-chinh-hang') }}" class="text-white text-decoration-none">Bảo hành chính hãng</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'phuong-thuc-thanh-toan') }}" class="text-white text-decoration-none">Phương thức thanh toán</a></li>
                </ul>
            </div>

            <!-- Hướng dẫn -->
            <div class="col-md-3 mb-4">
                <h5 class="mb-3 text-uppercase fw-bold border-bottom border-secondary pb-2">Hướng Dẫn</h5>
                <ul class="list-unstyled">
                    <li class="mb-2"><a href="{{ route('page.show', 'huong-dan-mua-hang') }}" class="text-white text-decoration-none">Hướng dẫn mua hàng</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'cach-chon-mau-son') }}" class="text-white text-decoration-none">Cách chọn màu son</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'huong-dan-bao-quan') }}" class="text-white text-decoration-none">Hướng dẫn bảo quản</a></li>
                    <li class="mb-2"><a href="{{ route('page.show', 'dieu-khoan-su-dung') }}" class="text-white text-decoration-none">Điều khoản sử dụng</a></li>
                </ul>
            </div>

            <!-- Hỗ trợ & Kết nối -->
            <div class="col-md-3 mb-4">
                <h5 class="mb-3 text-uppercase fw-bold border-bottom border-secondary pb-2">Kết Nối</h5>
                <div class="d-flex gap-3 mb-3">
                    <a href="#" class="text-white fs-4"><i class="bi bi-facebook"></i></a>
                    <a href="#" class="text-white fs-4"><i class="bi bi-instagram"></i></a>
                    <a href="#" class="text-white fs-4"><i class="bi bi-tiktok"></i></a>
                    <a href="#" class="text-white fs-4"><i class="bi bi-youtube"></i></a>
                </div>
                <p class="mb-1">Đăng ký nhận tin khuyến mãi:</p>
                <div class="input-group">
                    <input type="email" class="form-control" placeholder="Email của bạn">
                    <button class="btn btn-danger" type="button">Gửi</button>
                </div>
            </div>
        </div>

        <hr class="border-secondary my-4">

        <div class="text-center text-muted small">
            &copy; {{ date('Y') }} Lip Beauty - Chuyên cung cấp son môi chính hãng. Đồ án Laravel 12.
        </div>
    </div>
</footer>