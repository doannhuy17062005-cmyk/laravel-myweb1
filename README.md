# 🛒 DoanNhuY_MyWeb - Website Bán Hàng Trực Tuyến

Đây là dự án Website Bán Hàng Trực Tuyến được xây dựng dựa trên kiến trúc **MVC**, sử dụng Framework **Laravel** (PHP). Dự án cung cấp đầy đủ các tính năng cho cả Người dùng cuối (Khách hàng) và Quản trị viên (Admin).

## 🚀 Công nghệ sử dụng

*   **Backend:** PHP 8.2, Laravel Framework 12.x
*   **Frontend:** HTML5, CSS3, JavaScript, TailwindCSS v4, Bootstrap v5.3, Vite (Build tool)
*   **Database:** MySQL (Sử dụng Eloquent ORM của Laravel)
*   **Kiến trúc:** Mô hình MVC (Model - View - Controller)

## 🌟 Chức năng chính

### 1. Dành cho Khách hàng (Client)
*   **Tài khoản:** Đăng ký, Đăng nhập, Đăng xuất.
*   **Sản phẩm:** Xem danh sách, xem chi tiết sản phẩm, lọc theo Danh mục / Thương hiệu, tìm kiếm sản phẩm.
*   **Giỏ hàng:** Thêm vào giỏ hàng, cập nhật số lượng, xóa sản phẩm khỏi giỏ bằng AJAX.
*   **Thanh toán:** Nhập thông tin và tiến hành đặt hàng (Checkout).
*   **Quản lý cá nhân:** Xem lịch sử đơn hàng, xem chi tiết đơn hàng đã đặt, thông báo.
*   **Khác:** Đọc tin tức (Blog), gửi liên hệ, xem các trang chính sách (chính sách bảo hành, hướng dẫn...).

### 2. Dành cho Quản trị viên (Admin)
*   **Phân quyền:** Sử dụng Middleware để bảo vệ trang quản trị, phân quyền theo vai trò (Role-based).
*   **Bảng điều khiển (Dashboard):** Xem thống kê tổng quan.
*   **Quản lý Danh mục (Categories):** Thêm, sửa, xóa. Áp dụng tính năng **Soft Delete** (Xóa mềm) và Thùng rác để khôi phục dữ liệu.
*   **Quản lý Sản phẩm (Products):** Thêm, sửa, xóa, quản lý nhiều hình ảnh cho một sản phẩm.
*   **Quản lý Đơn hàng (Orders):** Theo dõi và cập nhật trạng thái đơn hàng của khách.
*   **Quản lý người dùng:** Quản lý tài khoản Admin, Khách hàng (Customers).
*   **Quản lý Nội dung:** Quản lý Thương hiệu, Bài viết (Posts), Banner quảng cáo, Trang tĩnh (Pages), Liên hệ từ khách hàng.

## ⚙️ Hướng dẫn Cài đặt & Chạy dự án

Thực hiện các bước sau để chạy dự án trên máy tính cục bộ (Localhost) bằng XAMPP:

1. **Clone dự án (hoặc tải mã nguồn) vào thư mục `htdocs` của XAMPP.**
cd c:\xampp\htdocs\DoanNhuY_MyWeb
Cài đặt các thư viện PHP (Composer):
composer install

Cài đặt các thư viện Frontend (NPM):
npm install

Cấu hình môi trường:
Copy file .env.example và đổi tên thành .env
Cấu hình kết nối cơ sở dữ liệu trong file .env (DB_DATABASE, DB_USERNAME, DB_PASSWORD...)

Tạo mã khóa ứng dụng (App Key):
php artisan key:generate

Chạy Migration để tạo các bảng trong Database:
php artisan migrate

Build giao diện Frontend bằng Vite:
npm run build
(Hoặc dùng lệnh npm run dev nếu bạn đang muốn chỉnh sửa code frontend)

Chạy server (nếu không dùng Apache của XAMPP):
php artisan serve

Truy cập vào trang web tại: http://localhost:8000 (Hoặc truy cập trực tiếp qua đường dẫn thư mục htdocs trên trình duyệt: http://localhost/DoanNhuY_MyWeb/public)
