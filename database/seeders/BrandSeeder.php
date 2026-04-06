<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class BrandSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $brands = [
            ['brand_name' => 'Toyota', 'description' => 'Hãng xe Nhật Bản nổi tiếng với sự bền bỉ, tiết kiệm và độ tin cậy cực cao.'],
            ['brand_name' => 'Honda', 'description' => 'Nổi bật với các dòng xe có khả năng vận hành ổn định và tiết kiệm nhiên liệu.'],
            ['brand_name' => 'BMW', 'description' => 'Thương hiệu xe Đức sang trọng, tập trung vào trải nghiệm lái thể thao và công nghệ.'],
            ['brand_name' => 'VinFast', 'description' => 'Hãng xe đầu tiên của Việt Nam, tiên phong trong cuộc cách mạng xe điện toàn cầu.'],
            ['brand_name' => 'Mercedes-Benz', 'description' => 'Biểu tượng của sự sang trọng, lịch lãm và các tính năng an toàn hàng đầu thế giới.'],
            ['brand_name' => 'Audi', 'description' => 'Hãng xe Đức nổi tiếng với hệ dẫn động bốn bánh Quattro và công nghệ chiếu sáng hiện đại.'],
            ['brand_name' => 'Hyundai', 'description' => 'Thương hiệu Hàn Quốc với thiết kế trẻ trung, hiện đại và giá thành hợp lý.'],
            ['brand_name' => 'Tesla', 'description' => 'Dẫn đầu thế giới về công nghệ xe điện, tự lái và các giải pháp năng lượng sạch.'],
            ['brand_name' => 'Ford', 'description' => 'Đại diện tiêu biểu của xe Mỹ với thế mạnh về xe bán tải và SUV mạnh mẽ.'],
            ['brand_name' => 'Porsche', 'description' => 'Đỉnh cao của sự sang trọng kết hợp với hiệu suất vận hành của xe đua.'],
        ];

        foreach ($brands as $brand) {
            \App\Models\Brand::updateOrCreate(['brand_name' => $brand['brand_name']], $brand);
        }
    }
}
