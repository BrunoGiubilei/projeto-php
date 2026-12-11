<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Message\StoreMessageRequest;
use App\Http\Resources\MessageResource;
use App\Models\Booking;
use App\Models\Message;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;

class MessageController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $messages = Message::query()
            ->when($request->integer('booking_id'), fn ($query, $bookingId) => $query->where('booking_id', $bookingId))
            ->latest('sent_at')
            ->paginate(100);

        return MessageResource::collection($messages);
    }

    public function store(StoreMessageRequest $request): MessageResource
    {
        $booking = Booking::findOrFail($request->integer('booking_id'));

        $this->authorize('update', $booking);

        $message = $booking->messages()->create([
            'channel' => $request->input('channel', 'email'),
            'direction' => 'out',
            'body' => $request->string('body'),
            'sent_at' => now(),
        ]);

        return MessageResource::make($message);
    }
}
