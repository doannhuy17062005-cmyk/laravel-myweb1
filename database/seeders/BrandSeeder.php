<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class BrandSeeder extends Seeder
{
    public function run(): void
    {
        $lipstickBrands = [
            "MAC Cosmetics", "3CE (3 Concept Eyes)", "Dior", "Chanel", "Yves Saint Laurent (YSL)", 
            "Tom Ford", "Gucci", "Shu Uemura", "Charlotte Tilbury", "NARS", 
            "Giorgio Armani", "Givenchy", "Lancôme", "Estée Lauder", "Clinique", 
            "Maybelline", "L'Oréal Paris", "Revlon", "NYX Professional Makeup", "Bbia", 
            "Black Rouge", "Romand", "Merzy", "Innisfree", "The Face Shop", 
            "Etude House", "Peripera", "Fenty Beauty", "Rare Beauty", "Huda Beauty"
        ];

        foreach ($lipstickBrands as $index => $name) {
            DB::table('brands')->insert([
                'brandname' => $name,
                'slug' => Str::slug($name),
                'status' => 1,
                'sort_order' => $index + 1,
                'description' => "Thương hiệu son môi " . $name . " nổi tiếng toàn cầu, mang đến cho bạn những thỏi son chất lượng, bảng màu đa dạng và thiết kế sang trọng.",
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}