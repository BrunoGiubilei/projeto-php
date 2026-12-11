<?php

namespace Database\Seeders;

use App\Models\Booking;
use App\Models\Invoice;
use Illuminate\Database\Seeder;

class InvoiceSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Booking::doesntHave('invoice')->get()->each(function (Booking $booking) {
            $subtotal = (float) $booking->total_amount;
            $tax = round($subtotal * 0.10, 2);

            Invoice::factory()->for($booking)->create([
                'number' => 'INV-'.str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT),
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $subtotal + $tax,
            ]);
        });
    }
}
