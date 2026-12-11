<?php

namespace App\Http\Resources;

use App\Models\Message;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\JsonResource;

/**
 * @mixin Message
 */
class MessageResource extends JsonResource
{
    /**
     * @return array<string, mixed>
     */
    public function toArray(Request $request): array
    {
        return [
            'id' => $this->id,
            'booking_id' => $this->booking_id,
            'channel' => $this->channel,
            'direction' => $this->direction,
            'body' => $this->body,
            'sent_at' => $this->sent_at,
            'created_at' => $this->created_at,
        ];
    }
}
