<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class GuestTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_guests_endpoints(): void
    {
        $this->getJson('/api/guests')->assertUnauthorized();
    }

    public function test_user_can_list_guests(): void
    {
        Guest::factory(3)->create();

        Sanctum::actingAs(User::factory()->create());

        $this->getJson('/api/guests')
            ->assertOk()
            ->assertJsonCount(3, 'data')
            ->assertJsonStructure(['data' => [['id', 'first_name', 'last_name', 'email']]]);
    }

    public function test_user_can_create_a_guest(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $payload = [
            'first_name' => 'Ana',
            'last_name' => 'Silva',
            'email' => 'ana@example.com',
            'phone' => '+55 11 99999-0000',
        ];

        $this->postJson('/api/guests', $payload)
            ->assertCreated()
            ->assertJsonPath('data.email', 'ana@example.com');

        $this->assertDatabaseHas('guests', $payload);
    }

    public function test_create_guest_validates_fields(): void
    {
        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/guests', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['first_name', 'last_name', 'email']);
    }

    public function test_guest_email_must_be_unique(): void
    {
        Guest::factory()->create(['email' => 'ana@example.com']);

        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/guests', [
            'first_name' => 'Ana',
            'last_name' => 'Silva',
            'email' => 'ana@example.com',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('email');
    }

    public function test_user_can_update_a_guest(): void
    {
        $guest = Guest::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->patchJson("/api/guests/{$guest->id}", ['phone' => '+55 21 98888-1111'])
            ->assertOk()
            ->assertJsonPath('data.phone', '+55 21 98888-1111');
    }

    public function test_user_can_delete_a_guest_without_bookings(): void
    {
        $guest = Guest::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/guests/{$guest->id}")->assertNoContent();

        $this->assertModelMissing($guest);
    }

    public function test_guest_with_bookings_cannot_be_deleted(): void
    {
        $guest = Guest::factory()->create();
        Booking::factory()->for($guest)->create();

        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/guests/{$guest->id}")->assertUnprocessable();

        $this->assertModelExists($guest);
    }
}
