<?php

namespace Database\Factories;

use App\Models\Property;
use App\Models\Unit;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Unit>
 */
class UnitFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'property_id' => Property::factory(),
            'name' => 'Unit '.fake()->numberBetween(1, 120),
            'code' => strtoupper(fake()->unique()->bothify('??-####')),
            'capacity' => fake()->numberBetween(1, 8),
            'base_price' => fake()->randomFloat(2, 80, 600),
            'status' => 'active',
        ];
    }

    /**
     * Indicate that the unit is out of service.
     */
    public function inactive(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'inactive',
        ]);
    }
}
