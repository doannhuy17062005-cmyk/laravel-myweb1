<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        $lipstickCategories = [
            "Son Lì", "Son Kem", "Son Bóng", "Son Tint", "Son Dưỡng", 
            "Son Thỏi", "Son Nước", "Son Bút Chì", "Son Cushion", "Son Satin", 
            "Son Nhũ", "Son Gió", "Son Kem Lì", "Son Tint Nước", "Son Dưỡng Có Màu", 
            "Son Bấm", "Son Dạng Lỏng", "Son Dạng Sáp", "Son Đất", "Son Đỏ", 
            "Son Cam", "Son Hồng", "Son Nude", "Son Đỏ Rượu", "Son Đỏ Đất", 
            "Son Cam Đất", "Son Hồng Đào", "Son Coral", "Son Hai Đầu", "Son Lâu Trôi"
        ];

        foreach ($lipstickCategories as $index => $name) {
            DB::table('categories')->insert([
                'catename' => $name,
                'slug' => Str::slug($name),
                'status' => 1,
                'sort_order' => $index + 1,
                'description' => "Danh mục các sản phẩm " . mb_strtolower($name) . " chính hãng, chất lượng cao, màu lên chuẩn, giúp tôn lên vẻ đẹp quyến rũ của bạn.",
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}