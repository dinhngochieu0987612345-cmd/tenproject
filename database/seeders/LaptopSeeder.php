<?php
namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class LaptopSeeder extends Seeder
{
    public function run(): void
    {
        DB::table('products')->truncate();
        
        DB::table('products')->insert([
            [
                'name' => 'MacBook Pro M3 14 inch',
                'id_type' => 1,
                'description' => 'Chip M3 mới nhất, RAM 8GB, SSD 512GB',
                'unit_price' => 39990000,
                'promotion_price' => 37990000,
                'image' => 'https://images.unsplash.com/photo-1517336714731-489689fd1ca8?w=800&q=80',
                'unit' => 'chiếc',
                'new' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Dell XPS 13 9315',
                'id_type' => 2,
                'description' => 'Intel Core i5, RAM 8GB, SSD 256GB, Màn hình 13.4 inch',
                'unit_price' => 25000000,
                'promotion_price' => 0,
                'image' => 'https://images.unsplash.com/photo-1593642632823-8f785ba67e45?w=800&q=80',
                'unit' => 'chiếc',
                'new' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'ASUS ROG Zephyrus G14',
                'id_type' => 3,
                'description' => 'Ryzen 9, RTX 4060, RAM 16GB, SSD 1TB',
                'unit_price' => 45000000,
                'promotion_price' => 42000000,
                'image' => 'https://images.unsplash.com/photo-1603302576837-37561b2e2302?w=800&q=80',
                'unit' => 'chiếc',
                'new' => 0,
                'created_at' => now(),
                'updated_at' => now(),
            ],
            [
                'name' => 'Lenovo Legion 5',
                'id_type' => 3,
                'description' => 'Intel Core i7, RTX 3060, RAM 16GB, SSD 512GB',
                'unit_price' => 32000000,
                'promotion_price' => 29000000,
                'image' => 'https://images.unsplash.com/photo-1593640408182-31c70c8268f5?w=800&q=80',
                'unit' => 'chiếc',
                'new' => 1,
                'created_at' => now(),
                'updated_at' => now(),
            ]
        ]);
    }
}
