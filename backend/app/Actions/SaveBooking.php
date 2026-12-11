<?php

namespace App\Actions;

use App\Models\Booking;
use App\Models\Unit;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class SaveBooking
{
    public function __construct(private readonly GenerateInvoice $generateInvoice) {}

    /**
     * @param  array<string, mixed>  $data
     */
    public function create(Unit $unit, array $data): Booking
    {
        return DB::transaction(function () use ($unit, $data) {
            $this->lock($unit->id);

            $this->ensureIsAvailable($unit, $data['check_in'], $data['check_out']);

            $booking = $unit->bookings()->create([
                ...$data,
                'status' => $data['status'] ?? 'pending',
                'total_amount' => $this->totalAmount($unit, $data['check_in'], $data['check_out']),
            ]);

            $this->generateInvoiceIfConfirmed($booking);

            return $booking;
        });
    }

    /**
     * @param  array<string, mixed>  $data
     */
    public function update(Booking $booking, array $data): Booking
    {
        return DB::transaction(function () use ($booking, $data) {
            $unit = Unit::query()
                ->whereKey($data['unit_id'] ?? $booking->unit_id)
                ->firstOrFail();

            $this->lock($unit->id);

            $checkIn = $data['check_in'] ?? $booking->check_in->toDateString();
            $checkOut = $data['check_out'] ?? $booking->check_out->toDateString();

            $this->ensureIsAvailable($unit, $checkIn, $checkOut, ignore: $booking);

            $booking->update([
                ...$data,
                'total_amount' => $this->totalAmount($unit, $checkIn, $checkOut),
            ]);

            $this->generateInvoiceIfConfirmed($booking);

            return $booking->refresh();
        });
    }

    private function generateInvoiceIfConfirmed(Booking $booking): void
    {
        if ($booking->status === 'confirmed') {
            $this->generateInvoice->handle($booking);
        }
    }

    /**
     * Serializes concurrent writes for the same unit: two requests cannot
     * pass the availability check at the same time.
     */
    private function lock(int $unitId): void
    {
        Unit::whereKey($unitId)->lockForUpdate()->first();
    }

    private function ensureIsAvailable(Unit $unit, string $checkIn, string $checkOut, ?Booking $ignore = null): void
    {
        // Normalize to the model's stored date format so the boundary
        // comparison works on both MySQL and SQLite.
        $checkIn = Carbon::parse($checkIn)->startOfDay()->toDateTimeString();
        $checkOut = Carbon::parse($checkOut)->startOfDay()->toDateTimeString();

        $overlaps = $unit->bookings()
            ->where('status', '!=', 'cancelled')
            ->where('check_in', '<', $checkOut)
            ->where('check_out', '>', $checkIn)
            ->when($ignore, fn ($query) => $query->whereKeyNot($ignore->id))
            ->exists();

        if ($overlaps) {
            throw ValidationException::withMessages([
                'check_in' => __('The unit is not available for the selected dates.'),
            ]);
        }
    }

    private function totalAmount(Unit $unit, string $checkIn, string $checkOut): float
    {
        $nights = Carbon::parse($checkIn)->diffInDays(Carbon::parse($checkOut));

        return round($nights * (float) $unit->base_price, 2);
    }
}
