<?php

namespace Database\Factories;

use App\Models\Booking;
use App\Models\Message;
use Illuminate\Database\Eloquent\Factories\Factory;

/**
 * @extends Factory<Message>
 */
class MessageFactory extends Factory
{
    /**
     * Define the model's default state.
     *
     * @return array<string, mixed>
     */
    public function definition(): array
    {
        return [
            'booking_id' => Booking::factory(),
            'channel' => fake()->randomElement(['email', 'whatsapp', 'airbnb']),
            'direction' => fake()->randomElement(['in', 'out']),
            'body' => fake()->sentence(12),
            'sent_at' => fake()->dateTimeBetween('-2 months', 'now'),
        ];
    }
}
