<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Guest\StoreGuestRequest;
use App\Http\Requests\Guest\UpdateGuestRequest;
use App\Http\Resources\GuestResource;
use App\Models\Guest;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;
use Illuminate\Validation\ValidationException;

class GuestController extends Controller
{
    use AuthorizesRequests;

    public function index(): AnonymousResourceCollection
    {
        return GuestResource::collection(
            Guest::query()->withCount('bookings')->latest()->paginate(15)
        );
    }

    public function store(StoreGuestRequest $request): GuestResource
    {
        $this->authorize('create', Guest::class);

        return GuestResource::make(Guest::create($request->validated()));
    }

    public function show(Guest $guest): GuestResource
    {
        $this->authorize('view', $guest);

        return GuestResource::make($guest->loadCount('bookings'));
    }

    public function update(UpdateGuestRequest $request, Guest $guest): GuestResource
    {
        $this->authorize('update', $guest);

        $guest->update($request->validated());

        return GuestResource::make($guest);
    }

    public function destroy(Guest $guest): Response
    {
        $this->authorize('delete', $guest);

        if ($guest->bookings()->exists()) {
            throw ValidationException::withMessages([
                'guest' => __('The guest has bookings and cannot be deleted.'),
            ]);
        }

        $guest->delete();

        return response()->noContent();
    }
}
