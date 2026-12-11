<?php

namespace App\Http\Resources;

use App\Models\Booking;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Booking
 */
class BookingResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'unit_id' => $this->unit_id,
            'guest_id' => $this->guest_id,
            'check_in' => $this->check_in->toDateString(),
            'check_out' => $this->check_out->toDateString(),
            'nights' => $this->check_in->diffInDays($this->check_out),
            'status' => $this->status,
            'adults' => $this->adults,
            'children' => $this->children,
            'total_amount' => $this->total_amount,
            'unit' => UnitResource::make($this->whenLoaded('unit')),
            'guest' => GuestResource::make($this->whenLoaded('guest')),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
