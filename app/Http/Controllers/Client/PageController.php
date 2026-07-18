<?php

namespace App\Http\Controllers\Client;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class PageController extends Controller
{
    private $pages = [
        'chinh-sach-giao-hang' => 'Chính sách giao hàng',
        'doi-tra-hoan-tien' => 'Đổi trả & Hoàn tiền',
        'bao-hanh-chinh-hang' => 'Bảo hành chính hãng',
        'phuong-thuc-thanh-toan' => 'Phương thức thanh toán',
        'huong-dan-mua-hang' => 'Hướng dẫn mua hàng',
        'cach-chon-mau-son' => 'Cách chọn màu son',
        'huong-dan-bao-quan' => 'Hướng dẫn bảo quản',
        'dieu-khoan-su-dung' => 'Điều khoản sử dụng',
    ];

    public function show($slug)
    {
        if (!array_key_exists($slug, $this->pages)) {
            abort(404);
        }

        $title = $this->pages[$slug];
        
        return view('client.pages.show', compact('title', 'slug'));
    }
}
