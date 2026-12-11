<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Property\StorePropertyRequest;
use App\Http\Requests\Property\UpdatePropertyRequest;
use App\Http\Resources\PropertyResource;
use App\Models\Property;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class PropertyController extends Controller
{
    use AuthorizesRequests;

    public function index(): AnonymousResourceCollection
    {
        return PropertyResource::collection(
            Property::query()->withCount('units')->latest()->paginate(15)
        );
    }

    public function store(StorePropertyRequest $request): PropertyResource
    {
        $this->authorize('create', Property::class);

        $property = Property::query()->create([
            ...$request->validated(),
            'user_id' => $request->user()->id,
        ]);

        return PropertyResource::make($property);
    }

    public function show(Property $property): PropertyResource
    {
        $this->authorize('view', $property);

        return PropertyResource::make($property->loadCount('units')->load('units'));
    }

    public function update(UpdatePropertyRequest $request, Property $property): PropertyResource
    {
        $this->authorize('update', $property);

        $property->update($request->validated());

        return PropertyResource::make($property);
    }

    public function destroy(Property $property): Response
    {
        $this->authorize('delete', $property);

        $property->delete();

        return response()->noContent();
    }
}
