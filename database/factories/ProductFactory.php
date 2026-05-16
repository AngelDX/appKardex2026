<?php

namespace Database\Factories;

use App\Models\Category;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends \Illuminate\Database\Eloquent\Factories\Factory<\App\Models\Product>
 */
class ProductFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'category_id' => Category::factory(),
            'code' => strtoupper(fake()->unique()->bothify('PROD-###-???')),
            'name' => fake()->words(3, true),
            'description' => fake()->sentence(),
            'unit' => 'UND',
            'purchase_price' => fake()->randomFloat(2, 5, 500),
            'sale_price' => fake()->randomFloat(2, 10, 800),
            'current_stock' => fake()->numberBetween(0, 100),
            'min_stock' => fake()->numberBetween(5, 10),
            'max_stock' => fake()->numberBetween(50, 200),
            'valuation_method' => fake()->randomElement(['fifo', 'average']),
            'has_serial_control' => false,
            'active' => true,
        ];
    }

    /**
     * Indicate that the product has serial control.
     */
    public function withSerialControl(): static
    {
        return $this->state(fn (array $attributes) => [
            'has_serial_control' => true,
        ]);
    }

    /**
     * Indicate that the product uses FIFO valuation.
     */
    public function fifo(): static
    {
        return $this->state(fn (array $attributes) => [
            'valuation_method' => 'fifo',
        ]);
    }

    /**
     * Indicate that the product uses average valuation.
     */
    public function average(): static
    {
        return $this->state(fn (array $attributes) => [
            'valuation_method' => 'average',
        ]);
    }

    /**
     * Indicate that the product is low stock.
     */
    public function lowStock(): static
    {
        return $this->state(fn (array $attributes) => [
            'current_stock' => fake()->numberBetween(0, 5),
            'min_stock' => 10,
        ]);
    }

    /**
     * Indicate that the product is inactive.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'active' => false,
        ]);
    }
}
