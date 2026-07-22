<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ExtraProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $categories = \App\Models\Category::all();
        $brand = \App\Models\Brand::first(); // Lấy brand đầu tiên nếu có

        if (!$brand) {
            $brand = \App\Models\Brand::create([
                'brandname' => 'Thương hiệu mặc định',
                'slug' => 'thuong-hieu-mac-dinh',
                'status' => 1
            ]);
        }

        foreach ($categories as $category) {
            for ($i = 1; $i <= 5; $i++) {
                $name = $category->catename . ' - Mẫu mới ' . $i . ' (' . rand(100, 999) . ')';
                \App\Models\Product::create([
                    'productname' => $name,
                    'slug' => \Illuminate\Support\Str::slug($name),
                    'cateid' => $category->cateid,
                    'brandid' => $brand->id,
                    'price' => rand(10, 50) * 10000, // 100.000 - 500.000
                    'pricediscount' => rand(5, 9) * 10000,
                    'description' => '<p>Đây là sản phẩm ' . $name . ' thuộc danh mục ' . $category->catename . '. Chất lượng cực tốt, phù hợp mọi lứa tuổi.</p>',
                    'status' => 1,
                    // Giữ image null hoặc gán mặc định
                ]);
            }
        }
    }
}
