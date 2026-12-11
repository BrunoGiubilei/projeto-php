<?php

namespace Database\Seeders;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Database\Seeder;

class PaymentSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        Invoice::all()->each(function (Invoice $invoice) {
            if (! fake()->boolean(70)) {
                return;
            }

            Payment::factory()->for($invoice)->create([
                'amount' => $invoice->total,
            ]);
        });
    }
}
