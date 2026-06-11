<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class PostSeeder extends Seeder
{
    public function run(): void
    {
        for ($i = 1; $i <= 30; $i++) {
            DB::table('posts')->insert([
                'title' => fake()->sentence(4),
                'slug' => fake()->unique()->slug(),
                'image' => null,
                'userid' => fake()->numberBetween(1, 10),
                'status' => fake()->numberBetween(0, 1),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}