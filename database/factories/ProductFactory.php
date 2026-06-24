<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'barcode' => $this->faker->unique()->numerify('899##########'),
            'name' => $this->faker->word(),
            'stock' => $this->faker->numberBetween(10, 100),
            'price_retail' => $this->faker->numberBetween(2000, 100000),
        ];
    }
}
