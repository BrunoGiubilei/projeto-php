<?php

namespace App\Actions;

use App\Models\Booking;
use App\Models\Invoice;

class GenerateInvoice
{
    /**
     * Create the invoice for a booking (idempotent: a booking has at most one).
     */
    public function handle(Booking $booking): Invoice
    {
        if ($invoice = $booking->invoice()->first()) {
            return $invoice;
        }

        $subtotal = (float) $booking->total_amount;
        $tax = round($subtotal * 0.10, 2);

        return $booking->invoice()->create([
            'number' => 'INV-'.str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT),
            'issued_on' => now()->toDateString(),
            'due_on' => now()->addDays(7)->toDateString(),
            'subtotal' => $subtotal,
            'tax' => $tax,
            'total' => $subtotal + $tax,
            'status' => 'issued',
        ]);
    }
}
