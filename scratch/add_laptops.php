<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

try {
    // 1. Add Laptop Category if not exists
    $typeId = 8;
    $typeExists = DB::table('type_products')->where('id', $typeId)->exists();
    
    if (!$typeExists) {
        DB::table('type_products')->insert([
            'id' => $typeId,
            'name' => 'Laptop',
            'description' => 'Các dòng laptop cao cấp, gaming và văn phòng mạnh mẽ.',
            'image' => 'macbook_pro.png',
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]);
        echo "Created 'Laptop' category (ID 8).\n";
    }

    // 2. Add 7 Laptop Products
    $products = [
        [
            'name' => 'MacBook Pro M3 14 inch',
            'id_type' => $typeId,
            'description' => 'Chip M3 cực mạnh, màn hình Liquid Retina XDR, pin trâu.',
            'unit_price' => 45000000,
            'promotion_price' => 42900000,
            'image' => 'macbook_pro.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'Dell XPS 15 9530',
            'id_type' => $typeId,
            'description' => 'Thiết kế sang trọng, màn hình OLED 3.5K, hiệu năng đỉnh cao.',
            'unit_price' => 55000000,
            'promotion_price' => 52000000,
            'image' => 'dell_xps.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'ASUS ROG Zephyrus G14',
            'id_type' => $typeId,
            'description' => 'Laptop gaming mỏng nhẹ nhất thế giới, màn hình Nebula HDR.',
            'unit_price' => 48000000,
            'promotion_price' => 45500000,
            'image' => 'asus_rog.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'HP Spectre x360 14',
            'id_type' => $typeId,
            'description' => 'Laptop 2-trong-1 xoay gập 360 độ, màn hình OLED cảm ứng tuyệt đẹp.',
            'unit_price' => 38000000,
            'promotion_price' => 35900000,
            'image' => 'hp_spectre.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'Razer Blade 16 (2024)',
            'id_type' => $typeId,
            'description' => 'Sức mạnh đồ họa khủng khiếp với RTX 4090, màn hình Mini-LED.',
            'unit_price' => 95000000,
            'promotion_price' => 89900000,
            'image' => 'razer_blade.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'Lenovo Legion 7i Gen 9',
            'id_type' => $typeId,
            'description' => 'Laptop gaming cao cấp nhất của Lenovo, tản nhiệt cực tốt.',
            'unit_price' => 62000000,
            'promotion_price' => 59000000,
            'image' => 'asus_rog.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ],
        [
            'name' => 'Microsoft Surface Laptop 5',
            'id_type' => $typeId,
            'description' => 'Sự kết hợp hoàn hảo giữa phần cứng và phần mềm Microsoft.',
            'unit_price' => 32000000,
            'promotion_price' => 29500000,
            'image' => 'dell_xps.png',
            'unit' => 'cái',
            'new' => 1,
            'created_at' => Carbon::now(),
            'updated_at' => Carbon::now(),
        ]
    ];

    foreach ($products as $product) {
        $exists = DB::table('products')->where('name', $product['name'])->exists();
        if (!$exists) {
            DB::table('products')->insert($product);
            echo "Added product: " . $product['name'] . "\n";
        } else {
            echo "Product already exists: " . $product['name'] . "\n";
        }
    }

    echo "\nSuccess! Total laptop products processed.\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
