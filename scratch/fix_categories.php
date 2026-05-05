<?php
require 'vendor/autoload.php';
$app = require_once 'bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Carbon;

try {
    // 1. Update Product Types (Brands)
    $brands = [
        1 => ['name' => 'MacBook', 'description' => 'Các dòng máy tính cao cấp từ Apple.'],
        2 => ['name' => 'Dell', 'description' => 'Laptop bền bỉ, hiệu năng cao từ Mỹ.'],
        3 => ['name' => 'ASUS', 'description' => 'Laptop gaming và văn phòng sáng tạo.'],
        4 => ['name' => 'HP', 'description' => 'Thiết kế sang trọng, đa dụng.'],
        5 => ['name' => 'Lenovo', 'description' => 'Dòng ThinkPad và Legion huyền thoại.'],
        6 => ['name' => 'Razer', 'description' => 'Đỉnh cao laptop gaming.'],
        7 => ['name' => 'Surface', 'description' => 'Laptop mỏng nhẹ từ Microsoft.'],
        8 => ['name' => 'Khác', 'description' => 'Các dòng laptop khác.']
    ];

    foreach ($brands as $id => $data) {
        DB::table('type_products')->updateOrInsert(
            ['id' => $id],
            [
                'name' => $data['name'],
                'description' => $data['description'],
                'image' => strtolower($data['name']) . '.png',
                'updated_at' => Carbon::now()
            ]
        );
    }
    echo "Updated product types to Laptop brands.\n";

    // 2. Re-assign products to correct brand IDs
    // MacBook
    DB::table('products')->where('name', 'like', '%MacBook%')->update(['id_type' => 1]);
    // Dell
    DB::table('products')->where('name', 'like', '%Dell%')->update(['id_type' => 2]);
    // ASUS
    DB::table('products')->where('name', 'like', '%ASUS%')->update(['id_type' => 3]);
    // HP
    DB::table('products')->where('name', 'like', '%HP%')->update(['id_type' => 4]);
    // Lenovo
    DB::table('products')->where('name', 'like', '%Lenovo%')->update(['id_type' => 5]);
    // Razer
    DB::table('products')->where('name', 'like', '%Razer%')->update(['id_type' => 6]);
    // Surface
    DB::table('products')->where('name', 'like', '%Surface%')->update(['id_type' => 7]);

    echo "Re-assigned products to correct categories.\n";

} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
