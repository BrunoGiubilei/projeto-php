<?php

namespace App\Http\Controllers\Api;

use App\Actions\SaveBooking;
use App\Http\Controllers\Controller;
use App\Http\Requests\Booking\StoreBookingRequest;
use App\Http\Requests\Booking\UpdateBookingRequest;
use App\Http\Resources\BookingResource;
use App\Models\Booking;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class BookingController extends Controller
{
    use AuthorizesRequests;

    public function index(Request $request): AnonymousResourceCollection
    {
        $bookings = Booking::query()
            ->whereHas('unit.property', fn ($query) => $query->where('user_id', $request->user()->id))
            ->with(['unit', 'guest'])
            ->when($request->integer('unit_id'), fn ($query, $unitId) => $query->where('unit_id', $unitId))
            ->when($request->string('status')->toString(), fn ($query, $status) => $query->where('status', $status))
            ->latest('check_in')
            ->paginate(15);

        return BookingResource::collection($bookings);
    }

    public function store(StoreBookingRequest $request, SaveBooking $saveBooking): BookingResource
    {
        $unit = $request->user()->units()->findOrFail($request->integer('unit_id'));

        $booking = $saveBooking->create($unit, $request->validated());

        return BookingResource::make($booking);
    }

    public function show(Booking $booking): BookingResource
    {
        $this->authorize('view', $booking);

        return BookingResource::make($booking->load(['unit', 'guest']));
    }

    public function update(UpdateBookingRequest $request, Booking $booking, SaveBooking $saveBooking): BookingResource
    {
        $this->authorize('update', $booking);

        if ($request->has('unit_id')) {
            $request->user()->units()->findOrFail($request->integer('unit_id'));
        }

        return BookingResource::make($saveBooking->update($booking, $request->validated()));
    }

    public function destroy(Booking $booking): Response
    {
        $this->authorize('delete', $booking);

        $booking->delete();

        return response()->noContent();
    }
}
