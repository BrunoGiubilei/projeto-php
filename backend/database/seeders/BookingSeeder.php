<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Unit;
use Illuminate\Database\Seeder;

class BookingSeeder extends Seeder
{
    /**
     * Run the database seeds.
     *
     * Bookings for the same unit are spaced out so that no dates overlap.
     */
    public function run(): void
    {
        $guests = Guest::all();

        Unit::all()->each(function (Unit $unit) use ($guests) {
            $cursor = now()->startOfDay()->addDays(3);

            for ($i = 0; $i < 4; $i++) {
                $checkIn = $cursor->copy();
                $checkOut = $checkIn->copy()->addDays(fake()->numberBetween(2, 6));

                Booking::factory()->for($unit)->for($guests->random())->create([
                    'check_in' => $checkIn->format('Y-m-d'),
                    'check_out' => $checkOut->format('Y-m-d'),
                ]);

                $cursor = $checkOut->copy()->addDays(fake()->numberBetween(1, 5));
            }
        });
    }
}
