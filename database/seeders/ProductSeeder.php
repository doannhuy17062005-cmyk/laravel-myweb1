<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 50; $i++) {
            DB::table('products')->insert([
                'productname' => fake()->sentence(3),
                'cateid' => fake()->numberBetween(1, 10),
                'brandid' => fake()->numberBetween(1, 10),
                'slug' => fake()->unique()->slug(),
                'price' => fake()->numberBetween(10000, 1000000),
                'image' => null,
                'status' => fake()->numberBetween(0, 1),
                'description' => fake()->text(100),
                'created_at' => now(),
                'updated_at' => now(),
            ]);
        }
    }
}