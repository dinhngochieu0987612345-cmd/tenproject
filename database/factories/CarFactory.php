<?php

namespace Database\Factories;

use App\Models\Brand;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Car>
 */
class CarFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'description' => $this->faker->paragraph(),
            'model' => $this->faker->words(3, true),
            'produced_on' => $this->faker->date(),
            'image' => 'premium_car.png',
            'brand_id' => Brand::inRandomOrder()->first()->id ?? Brand::factory(),
        ];
    }
}
