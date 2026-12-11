<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class BookingTest extends TestCase
{
    use RefreshDatabase;

    private function unitFor(User $user, float $basePrice = 100): Unit
    {
        return Unit::factory()
            ->for(Property::factory()->for($user))
            ->create(['base_price' => $basePrice]);
    }

    public function test_user_can_create_a_booking(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        $guest = Guest::factory()->create();

        Sanctum::actingAs($user);

        $payload = [
            'unit_id' => $unit->id,
            'guest_id' => $guest->id,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
            'adults' => 2,
        ];

        $this->postJson('/api/bookings', $payload)
            ->assertCreated()
            ->assertJsonPath('data.nights', 3)
            ->assertJsonPath('data.total_amount', '300.00');

        $this->assertDatabaseHas('bookings', [
            'unit_id' => $unit->id,
            'guest_id' => $guest->id,
        ]);
    }

    public function test_overlapping_booking_is_rejected(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(12)->toDateString(),
            'check_out' => now()->addDays(15)->toDateString(),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('check_in');
    }

    public function test_adjacent_bookings_are_allowed(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(13)->toDateString(),
            'check_out' => now()->addDays(15)->toDateString(),
        ])->assertCreated();
    }

    public function test_cancelled_bookings_do_not_block_new_ones(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        Booking::factory()->for($unit)->cancelled()->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(11)->toDateString(),
            'check_out' => now()->addDays(12)->toDateString(),
        ])->assertCreated();
    }

    public function test_user_cannot_book_another_users_unit(): void
    {
        $unit = $this->unitFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->create());

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(12)->toDateString(),
        ])->assertNotFound();
    }

    public function test_check_out_must_be_after_check_in(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(10)->toDateString(),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('check_out');
    }

    public function test_user_lists_only_bookings_of_their_units(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        Booking::factory(2)->for($unit)->create();

        Booking::factory()->for($this->unitFor(User::factory()->create()))->create();

        Sanctum::actingAs($user);

        $this->getJson('/api/bookings')
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_user_cannot_view_another_users_booking(): void
    {
        $booking = Booking::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->getJson("/api/bookings/{$booking->id}")->assertForbidden();
    }

    public function test_user_can_update_a_booking(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        $booking = Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/bookings/{$booking->id}", [
            'check_in' => now()->addDays(12)->toDateString(),
            'check_out' => now()->addDays(14)->toDateString(),
        ])
            ->assertOk()
            ->assertJsonPath('data.nights', 2)
            ->assertJsonPath('data.total_amount', '200.00');
    }

    public function test_update_rejects_overlap_with_another_booking(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);
        $booking = Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(20)->toDateString(),
            'check_out' => now()->addDays(22)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/bookings/{$booking->id}", [
            'check_in' => now()->addDays(11)->toDateString(),
            'check_out' => now()->addDays(12)->toDateString(),
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('check_in');
    }

    public function test_update_does_not_conflict_with_itself(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        $booking = Booking::factory()->for($unit)->create([
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ]);

        Sanctum::actingAs($user);

        $this->patchJson("/api/bookings/{$booking->id}", ['adults' => 3])
            ->assertOk()
            ->assertJsonPath('data.adults', 3);
    }

    public function test_user_can_delete_a_booking(): void
    {
        $user = User::factory()->create();
        $booking = Booking::factory()->for($this->unitFor($user))->create();

        Sanctum::actingAs($user);

        $this->deleteJson("/api/bookings/{$booking->id}")->assertNoContent();

        $this->assertModelMissing($booking);
    }

    public function test_user_cannot_delete_another_users_booking(): void
    {
        $booking = Booking::factory()->create();

        Sanctum::actingAs(User::factory()->create());

        $this->deleteJson("/api/bookings/{$booking->id}")->assertForbidden();
    }
}
