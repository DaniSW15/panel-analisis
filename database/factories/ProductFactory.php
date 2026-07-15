<?php

namespace Database\Factories;

use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;

class ProductFactory extends Factory
{
    protected $model = Product::class;

    public function definition()
    {
        $categories = ['Electronics', 'Furniture', 'Appliances', 'Clothing', 'Books'];

        return [
            'name' => $this->faker->words(3, true),
            'description' => $this->faker->paragraphs(2, true),
            'price' => $this->faker->randomFloat(2, 10, 5000),
            'stock' => $this->faker->numberBetween(0, 500),
            'category' => $this->faker->randomElement($categories),
            'status' => $this->faker->randomElement(['active', 'inactive']),
        ];
    }

    // Estados personalizados
    public function inStock()
    {
        return $this->state(function (array $attributes) {
            return [
                'stock' => $this->faker->numberBetween(10, 500),
            ];
        });
    }

    public function outOfStock()
    {
        return $this->state(function (array $attributes) {
            return [
                'stock' => 0,
                'status' => 'inactive',
            ];
        });
    }
}
