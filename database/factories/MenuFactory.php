<?php

namespace Database\Factories;

use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Menu>
 */

// database/factories/MenuFactory.php
class MenuFactory extends Factory
{
    protected $model = \App\Models\Menu::class;
    public function definition(): array {
        return [
            'name' => fake()->randomElement(['سیب','پرتقال','موز','کیوی','هلو','انگور']).' ' . fake()->word(),
            'description' => fake()->sentence(),
            'price' => fake()->randomFloat(2, 1, 50),
            'stock' => fake()->numberBetween(10, 200),
            'avg_rating' => 0,
            'is_active' => true,
            'image_path' => null,
        ];
    }
}
