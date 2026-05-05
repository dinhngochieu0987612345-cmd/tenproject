<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Food>
 */
class FoodFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $foodItems = [
            ['name' => 'Nho Xanh', 'image' => 'img/grapes.png'],
            ['name' => 'Mùng Tơi', 'image' => 'img/spinach.png'],
            ['name' => 'Dứa', 'image' => 'img/pineapple.png'],
        ];
        
        $item = $this->faker->randomElement($foodItems);
        
        $categories = ['Hoa quả', 'Thực phẩm khô', 'Rau hữu cơ', 'Sản phẩm nổi bật'];
        $price = $this->faker->numberBetween(10, 100) * 1000;
        $old_price = $price + $this->faker->numberBetween(1, 10) * 1000;
        
        return [
            'name' => $item['name'],
            'category' => $this->faker->randomElement($categories),
            'price' => number_format($price, 0, ',', '.') . '₫',
            'old_price' => number_format($old_price, 0, ',', '.') . '₫',
            'image' => $item['image'],
            'description' => $this->faker->paragraph(),
            'sodium' => $this->faker->numberBetween(5, 50) . 'mg',
            'fiber' => $this->faker->numberBetween(1, 10) . 'g',
            'vitamin_c' => $this->faker->numberBetween(5, 100) . 'mg',
        ];
    }
}
