<?php

namespace App\Http\Resources;

use App\Models\Property;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Property
 */
class PropertyResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'name' => $this->name,
            'address_line' => $this->address_line,
            'city' => $this->city,
            'country' => $this->country,
            'units_count' => $this->whenCounted('units'),
            'units' => $this->whenLoaded('units', fn () => UnitResource::collection($this->units)),
            'created_at' => $this->created_at,
            'updated_at' => $this->updated_at,
        ];
    }
}
