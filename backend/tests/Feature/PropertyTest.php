<?php

namespace Tests\Feature;

use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class PropertyTest extends TestCase
{
    use RefreshDatabase;

    /**
     * @return array<string, string>
     */
    private function validPayload(): array
    {
        return [
            'name' => 'Beach House',
            'address_line' => '123 Ocean Ave',
            'city' => 'Florianopolis',
            'country' => 'Brazil',
        ];
    }

    public function test_authenticated_user_lists_all_properties(): void
    {
        Property::factory(3)->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson('/api/properties')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'units_count']]]);
    }

    public function test_guest_cannot_list_properties(): void
    {
        $this->getJson('/api/properties')->assertUnauthorized();
    }

    public function test_admin_can_create_a_property(): void
    {
        $user = User::factory()->admin()->create();
        Sanctum::actingAs($user);

        $this->postJson('/api/properties', $this->validPayload())
            ->assertCreated()
            ->assertJsonPath('data.name', 'Beach House');

        $this->assertDatabaseHas('properties', [...$this->validPayload(), 'user_id' => $user->id]);
    }

    public function test_operator_cannot_create_a_property(): void
    {
        Sanctum::actingAs(User::factory()->operator()->create());

        $this->postJson('/api/properties', $this->validPayload())->assertForbidden();
    }

    public function test_create_property_validates_required_fields(): void
    {
        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson('/api/properties', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'address_line', 'city', 'country']);
    }

    public function test_user_can_view_a_property_with_its_units(): void
    {
        $property = Property::factory()->create();
        Unit::factory(2)->for($property)->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson("/api/properties/{$property->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $property->id)
            ->assertJsonCount(2, 'data.units');
    }

    public function test_admin_can_update_a_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->patchJson("/api/properties/{$property->id}", ['name' => 'Renamed House'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Renamed House');
    }

    public function test_operator_cannot_update_a_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->patchJson("/api/properties/{$property->id}", ['name' => 'Hacked'])
            ->assertForbidden();
    }

    public function test_admin_can_delete_a_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->deleteJson("/api/properties/{$property->id}")->assertNoContent();

        $this->assertModelMissing($property);
    }

    public function test_operator_cannot_delete_a_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->deleteJson("/api/properties/{$property->id}")->assertForbidden();
    }
}
