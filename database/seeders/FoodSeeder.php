<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

use App\Models\Food;

class FoodSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Xóa dữ liệu cũ trước khi seed mới (tùy chọn)
        // Food::truncate();

        // Tạo 10 bản ghi ngẫu nhiên bằng Factory và Faker
        Food::factory()->count(10)->create();
    }
}
