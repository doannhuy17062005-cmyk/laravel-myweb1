<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

use Illuminate\Support\Str;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        $postTopics = [
            'Top 10 thỏi son lì lâu trôi nhất định phải thử năm nay',
            'Cách chọn màu son phù hợp với từng tone da',
            'Bí quyết thoa son kem không bị khô môi',
            'Review chi tiết bộ sưu tập son mới của Dior',
            'Son dưỡng có màu - Cứu tinh cho đôi môi nhợt nhạt',
            'Phân biệt son MAC thật giả cực chuẩn',
            'Xu hướng màu son lên ngôi trong mùa thu đông',
            'Các thỏi son màu cam đất hợp mọi tone da',
            'Hướng dẫn tẩy tế bào chết cho môi trước khi thoa son',
            'Những thỏi son đỏ quyền lực phái đẹp nên có'
        ];

        for ($i = 0; $i < 30; $i++) {
            $title = fake()->randomElement($postTopics) . ' ' . fake()->lexify('???');

            DB::table('posts')->insert([
                'title' => $title,
                'slug' => Str::slug($title) . '-' . uniqid(),
                'image' => null,
                'userid' => fake()->numberBetween(1, 2), // Assuming userid 1 or 2 exists (Admin users)
                'status' => 1,
                'content' => "<p>Đây là nội dung chi tiết của bài viết <strong>$title</strong>.</p><p>Son môi luôn là vũ khí sắc đẹp không thể thiếu của chị em phụ nữ. Bài viết này sẽ giúp bạn khám phá những thỏi son chân ái, từ chất son đến màu sắc, phù hợp với phong cách và hoàn cảnh. Đừng quên theo dõi Lip Beauty để cập nhật xu hướng làm đẹp mới nhất nhé!</p>",
                'created_at' => now()->subDays(fake()->numberBetween(1, 30)),
                'updated_at' => now()
            ]);
        }
    }
}