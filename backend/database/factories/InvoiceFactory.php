<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Invoice;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Invoice>
 */
class InvoiceFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        $subtotal = fake()->randomFloat(2, 200, 3000);
        $tax = round($subtotal * 0.10, 2);
        $issuedOn = fake()->dateTimeBetween('-2 months', 'now');

        return [
            'booking_id' => Booking::factory(),
            'number' => 'INV-'.fake()->unique()->numerify('######'),
            'issued_on' => $issuedOn->format('Y-m-d'),
            'due_on' => (clone $issuedOn)->modify('+30 days')->format('Y-m-d'),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
            'status' => 'issued',
        ];
    }

    /**
     * Indicate that the invoice was paid.
     */
    public function paid(): static
    {
        return $this->state(fn (array $attributes) => [
            'status' => 'paid',
        ]);
    }
}
