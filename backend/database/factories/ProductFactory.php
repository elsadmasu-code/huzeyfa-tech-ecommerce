<?php

namespace Database\Factories;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Database\Eloquent\Factories\Factory;
use Illuminate\Support\Str;

/**
 * @extends Factory<Product>
 */
class ProductFactory extends Factory
{
    public function definition(): array
    {
        $name = $this->faker->words(3, true);

        return [
            'name' => $name,
            'slug' => Str::slug($name),
            'sku' => strtoupper($this->faker->bothify('??-####')),
            'description' => $this->faker->paragraphs(3, true),
            'short_description' => $this->faker->sentence(),
            'price' => $this->faker->randomFloat(2, 10, 500),
            'compare_price' => $this->faker->optional()->randomFloat(2, 15, 600),
            'cost_price' => $this->faker->randomFloat(2, 5, 300),
            'category_id' => Category::factory(),
            'brand_id' => null,
            'condition' => $this->faker->randomElement(['new', 'used']),
            'stock' => $this->faker->numberBetween(0, 100),
            'low_stock_threshold' => 5,
            'status' => $this->faker->randomElement(['draft', 'published']),
            'is_featured' => $this->faker->boolean(20),
            'weight' => $this->faker->optional()->randomFloat(2, 0.1, 10),
            'dimensions' => null,
            'meta_title' => $name,
            'meta_description' => $this->faker->sentence(),
        ];
    }

    public function published(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'published',
        ]);
    }

    public function inStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'stock' => $this->faker->numberBetween(10, 100),
        ]);
    }
}
