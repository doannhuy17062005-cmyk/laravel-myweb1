<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Tạo tài khoản Admin cố định
        DB::table('users')->insert([
            'fullname' => 'Quản trị viên',
            'username' => 'admin',
            'email' => 'admin@gmail.com',
            'password' => Hash::make('123456'),
            'phone' => '0987654321',
            'address' => 'Hà Nội',
            'gender' => 1,
            'birthday' => '2000-01-01',
            'role' => 1,
            'status' => 1,
            'created_at' => now(),
            'updated_at' => now()
        ]);

        for ($i = 2; $i <= 10; $i++) {
            DB::table('users')->insert([
                'fullname' => fake()->name(),
                'username' => fake()->unique()->userName(),
                'email' => fake()->unique()->safeEmail(),
                'password' => Hash::make('123456'),
                'phone' => fake()->unique()->numerify('09########'),
                'address' => fake()->address(),
                'gender' => fake()->numberBetween(0, 2),
                'birthday' => fake()->date(),
                'role' => fake()->numberBetween(1, 2),
                'status' => fake()->numberBetween(0, 1),
                'created_at' => now(),
                'updated_at' => now()
            ]);
        }
    }
}
