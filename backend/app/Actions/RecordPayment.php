<?php

namespace App\Actions;

use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class RecordPayment
{
    /**
     * @param  array<string, mixed>  $data
     */
    public function handle(Invoice $invoice, array $data): Payment
    {
        return DB::transaction(function () use ($invoice, $data) {
            $payment = $invoice->payments()->create([
                ...$data,
                'status' => 'paid',
                'paid_at' => now(),
            ]);

            if ($invoice->payments()->sum('amount') >= (float) $invoice->total) {
                $invoice->update(['status' => 'paid']);
            }

            return $payment;
        });
    }
}
