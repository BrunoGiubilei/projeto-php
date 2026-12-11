<?php

namespace App\Policies;

use App\Models\Booking;
use App\Models\User;

class BookingPolicy
{
    public function view(User $user, Booking $booking): bool
    {
        return $this->owns($user, $booking);
    }

    public function update(User $user, Booking $booking): bool
    {
        return $this->owns($user, $booking);
    }

    public function delete(User $user, Booking $booking): bool
    {
        return $this->owns($user, $booking);
    }

    private function owns(User $user, Booking $booking): bool
    {
        return $booking->unit->property->user_id === $user->id;
    }
}
