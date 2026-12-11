<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Requests\Unit\StoreUnitRequest;
use App\Http\Requests\Unit\UpdateUnitRequest;
use App\Http\Resources\UnitResource;
use App\Models\Property;
use App\Models\Unit;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Request;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Http\Response;

class UnitController extends Controller
{
    use AuthorizesRequests;

    public function listAll(Request $request): AnonymousResourceCollection
    {
        return UnitResource::collection(
            $request->user()->units()->with('property')->latest()->paginate(100)
        );
    }

    public function index(Property $property): AnonymousResourceCollection
    {
        $this->authorize('view', $property);

        return UnitResource::collection($property->units()->latest()->paginate(15));
    }

    public function store(StoreUnitRequest $request, Property $property): UnitResource
    {
        $this->authorize('update', $property);

        $unit = $property->units()->create($request->validated());

        return UnitResource::make($unit);
    }

    public function show(Property $property, Unit $unit): UnitResource
    {
        $this->authorize('view', $property);

        return UnitResource::make($unit);
    }

    public function update(UpdateUnitRequest $request, Property $property, Unit $unit): UnitResource
    {
        $this->authorize('update', $property);

        $unit->update($request->validated());

        return UnitResource::make($unit);
    }

    public function destroy(Property $property, Unit $unit): Response
    {
        $this->authorize('delete', $property);

        $unit->delete();

        return response()->noContent();
    }
}
