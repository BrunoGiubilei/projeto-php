<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class UnitTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, mixed>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Loft 1',
            'code' => 'LF-0001',
            'capacity' => 4,
            'base_price' => 250.5,
            'status' => 'active',
        ];
    }

    public function test_user_can_list_units_of_a_property(): void
    {
        $property = Property::factory()->create();
        Unit::factory(3)->for($property)->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson("/api/properties/{$property->id}/units")
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_admin_can_create_a_unit(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/properties/{$property->id}/units", $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('data.code', 'LF-0001');

        $this->assertDatabaseHas('units', [...$this->validPayload(), 'property_id' => $property->id]);
    }

    public function test_operator_cannot_create_a_unit(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->postJson("/api/properties/{$property->id}/units", $this->validPayload())
            ->assertForbidden();
    }

    public function test_create_unit_validates_required_fields(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/properties/{$property->id}/units", [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'code', 'capacity', 'base_price']);
    }

    public function test_unit_code_must_be_unique(): void
    {
        $property = Property::factory()->create();
        Unit::factory()->for($property)->create(['code' => 'LF-0001']);

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/properties/{$property->id}/units", [
            'name' => 'Loft 2',
            'code' => 'LF-0001',
            'capacity' => 2,
            'base_price' => 100,
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('code');
    }

    public function test_admin_can_update_a_unit(): void
    {
        $property = Property::factory()->create();
        $unit = Unit::factory()->for($property)->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->patchJson("/api/properties/{$property->id}/units/{$unit->id}", ['capacity' => 6])
            ->assertOk()
            ->assertJsonPath('data.capacity', 6);
    }

    public function test_operator_cannot_update_a_unit(): void
    {
        $property = Property::factory()->create();
        $unit = Unit::factory()->for($property)->create();

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->patchJson("/api/properties/{$property->id}/units/{$unit->id}", ['capacity' => 6])
            ->assertForbidden();
    }

    public function test_admin_can_delete_a_unit(): void
    {
        $property = Property::factory()->create();
        $unit = Unit::factory()->for($property)->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->deleteJson("/api/properties/{$property->id}/units/{$unit->id}")
            ->assertNoContent();

        $this->assertModelMissing($unit);
    }

    public function test_unit_must_belong_to_the_property_in_the_url(): void
    {
        $propertyA = Property::factory()->create();
        $propertyB = Property::factory()->create();
        $unitB = Unit::factory()->for($propertyB)->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson("/api/properties/{$propertyA->id}/units/{$unitB->id}")
            ->assertNotFound();
    }
}
