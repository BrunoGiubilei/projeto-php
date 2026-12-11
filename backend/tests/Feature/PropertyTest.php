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

    public function test_user_lists_only_their_own_properties(): void
    {
        $user = User::factory()->create();
        Property::factory(2)->for($user)->create();
        Property::factory()->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/properties')
            ->assertOk()
            ->assertJsonCount(2, 'data')
            ->assertJsonStructure(['data' => [['id', 'name', 'units_count']]]);
    }

    public function test_guest_cannot_list_properties(): void
    {
        $this->getJson('/api/properties')->assertUnauthorized();
    }

    public function test_user_can_create_a_property(): void
    {
        $user = User::factory()->create();
        Sanctum::actingAs($user);

        $payload = [
            'name' => 'Beach House',
            'address_line' => '123 Ocean Ave',
            'city' => 'Florianopolis',
            'country' => 'Brazil',
        ];

        $this->postJson('/api/properties', $payload)
            ->assertCreated()
            ->assertJsonPath('data.name', 'Beach House');

        $this->assertDatabaseHas('properties', [...$payload, 'user_id' => $user->id]);
    }

    public function test_create_property_validates_required_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/properties', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['name', 'address_line', 'city', 'country']);
    }

    public function test_user_can_view_their_property_with_its_units(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->for($user)->create();
        Unit::factory(2)->for($property)->create();

        Sanctum::actingAs($user);

        $this->getJson("/api/properties/{$property->id}")
            ->assertOk()
            ->assertJsonPath('data.id', $property->id)
            ->assertJsonCount(2, 'data.units');
    }

    public function test_user_cannot_view_another_users_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/properties/{$property->id}")->assertForbidden();
    }

    public function test_user_can_update_their_property(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->for($user)->create();

        Sanctum::actingAs($user);

        $this->patchJson("/api/properties/{$property->id}", ['name' => 'Renamed House'])
            ->assertOk()
            ->assertJsonPath('data.name', 'Renamed House');
    }

    public function test_user_cannot_update_another_users_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/properties/{$property->id}", ['name' => 'Hacked'])
            ->assertForbidden();
    }

    public function test_user_can_delete_their_property(): void
    {
        $user = User::factory()->create();
        $property = Property::factory()->for($user)->create();

        Sanctum::actingAs($user);

        $this->deleteJson("/api/properties/{$property->id}")->assertNoContent();

        $this->assertModelMissing($property);
    }

    public function test_user_cannot_delete_another_users_property(): void
    {
        $property = Property::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/properties/{$property->id}")->assertForbidden();
    }
}
