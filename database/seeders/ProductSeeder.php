<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $colors = ['Đỏ Thuần', 'Đỏ Cam', 'Cam Đất', 'Đỏ Gạch', 'Hồng Nude', 'Cam Cháy', 'Hồng Đào', 'Đỏ Rượu', 'Hồng Đất', 'Cam San Hô'];
        $types = ['Lì', 'Kem', 'Tint', 'Bóng', 'Dưỡng', 'Thỏi'];

        for ($i = 1; $i <= 30; $i++) {
            $name = "Son " . fake()->randomElement($types) . " " . fake()->company() . " màu " . fake()->randomElement($colors) . " " . fake()->lexify('???');

            DB::table('products')->insert([
                'productname' => $name,
                'cateid' => fake()->numberBetween(1, 30),
                'brandid' => fake()->numberBetween(1, 30),
                'slug' => Str::slug($name) . '-' . uniqid(),
                'price' => fake()->numberBetween(15, 95) * 10000,
                'pricediscount' => fake()->randomElement([0, 0, fake()->numberBetween(10, 14) * 10000]),
                'image' => null,
                'status' => 1,
                'description' => "Thỏi $name chính hãng với chất son mềm mịn, lên màu chuẩn xác, không gây khô môi. Giúp đôi môi luôn tươi tắn và quyến rũ suốt cả ngày dài. Sản phẩm được yêu thích bởi hàng ngàn tín đồ làm đẹp.",
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}