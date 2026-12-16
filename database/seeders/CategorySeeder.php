<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class CategorySeeder extends Seeder
{
    public function run(): void
    {
        DB::table('categories')->insert([
            [
                'name' => 'Điện thoại',
                'slug' => 'dien-thoai',
                'description' => 'Điện thoại và phụ kiện',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Ví tiền',
                'slug' => 'vi-tien',
                'description' => 'Ví tiền và tiền mặt',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Giấy tờ',
                'slug' => 'giay-to',
                'description' => 'Giấy tờ cá nhân và tài liệu',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Chìa khóa',
                'slug' => 'chia-khoa',
                'description' => 'Các loại chìa khóa',
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Khác',
                'slug' => 'khac',
                'description' => 'Các đồ vật khác',
                'created_at' => now(),
                'updated_at' => now(),
            ],
        ]);
    }
}
