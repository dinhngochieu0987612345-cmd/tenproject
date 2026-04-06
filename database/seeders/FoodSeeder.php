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
        $products = [
            [
                'name' => 'Nho Xanh',
                'category' => 'Hoa quả',
                'price' => '12.000₫',
                'old_price' => '15.000₫',
                'image' => 'img/grapes.png',
                'description' => 'Nho xanh tươi ngon bản địa, giòn ngọt tự nhiên, giàu chất chống oxy hóa.',
                'sodium' => '10mg', 'fiber' => '2g', 'vitamin_c' => '17mg',
            ],
            [
                'name' => 'Mùng Tơi',
                'category' => 'Rau hữu cơ',
                'price' => '12.000₫',
                'old_price' => '15.000₫',
                'image' => 'img/spinach.png',
                'description' => 'Rau mồng tơi sạch được trồng hữu cơ, tươi non mỗi ngày.',
                'sodium' => '15mg', 'fiber' => '3g', 'vitamin_c' => '25mg',
            ],
            [
                'name' => 'Dứa',
                'category' => 'Hoa quả',
                'price' => '12.000₫',
                'old_price' => '15.000₫',
                'image' => 'img/pineapple.png',
                'description' => 'Dứa mật giòn ngọt, thơm nồng nàn, lựa chọn tuyệt vời cho ngày hè.',
                'sodium' => '5mg', 'fiber' => '1.5g', 'vitamin_c' => '40mg',
            ],
            [
                'name' => 'Củ Dền',
                'category' => 'Rau hữu cơ',
                'price' => '11.000₫',
                'old_price' => '17.000₫',
                'image' => 'https://images.unsplash.com/photo-1590779033100-9f60a05a013d?auto=format&fit=crop&q=80&w=400&h=300',
                'description' => 'Củ dền hữu cơ tươi mới, giàu dưỡng chất tốt cho máu.',
                'sodium' => '12mg', 'fiber' => '2.5g', 'vitamin_c' => '20mg',
            ],
            [
                'name' => 'Cà Rốt',
                'category' => 'Rau hữu cơ',
                'price' => '10.000₫',
                'old_price' => '12.000₫',
                'image' => 'https://images.unsplash.com/photo-1598170845058-32b9d6a5da37?auto=format&fit=crop&q=80&w=400&h=300',
                'description' => 'Cà rốt Đà Lạt giòn ngọt, chứa nhiều beta-carotene.',
                'sodium' => '8mg', 'fiber' => '3g', 'vitamin_c' => '15mg',
            ],
            [
                'name' => 'Cam Sành',
                'category' => 'Sản phẩm nổi bật',
                'price' => '18.000₫',
                'old_price' => '22.000₫',
                'image' => 'https://images.unsplash.com/photo-1557800636-894a64c1696f?q=80&w=400&h=300&auto=format&fit=crop',
                'description' => 'Cam sành Hàm Yên vỏ mỏng, nhiều nước, giải nhiệt cực tốt.',
                'sodium' => '1mg', 'fiber' => '2g', 'vitamin_c' => '50mg',
            ],
            [
                'name' => 'Hạt Điều',
                'category' => 'Thực phẩm khô',
                'price' => '120.000₫',
                'old_price' => '145.000₫',
                'image' => 'https://images.unsplash.com/photo-1569058242252-623df46b5025?q=80&w=400&h=300&auto=format&fit=crop',
                'description' => 'Hạt điều rang muối thơm giòn, giàu chất béo lành mạnh và khoáng chất.',
                'sodium' => '50mg', 'fiber' => '3g', 'vitamin_c' => '0mg',
            ],
        ];

        foreach ($products as $product) {
            Food::create($product);
        }
    }
}
