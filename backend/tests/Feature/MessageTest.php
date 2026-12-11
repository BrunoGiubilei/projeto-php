<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Message;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class MessageTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_list_messages(): void
    {
        $this->getJson('/api/messages')->assertUnauthorized();
    }

    public function test_user_can_list_messages(): void
    {
        Message::factory(3)->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson('/api/messages')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_messages_can_be_filtered_by_booking(): void
    {
        $booking = Booking::factory()->create();
        Message::factory(2)->for($booking)->create();
        Message::factory()->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson("/api/messages?booking_id={$booking->id}")
            ->assertOk()
            ->assertJsonCount(2, 'data');
    }

    public function test_operator_can_send_a_message(): void
    {
        $booking = Booking::factory()->create();

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->postJson('/api/messages', [
            'booking_id' => $booking->id,
            'body' => 'Your check-in instructions are ready.',
        ])
            ->assertCreated()
            ->assertJsonPath('data.direction', 'out')
            ->assertJsonPath('data.channel', 'email');

        $this->assertDatabaseHas('messages', [
            'booking_id' => $booking->id,
            'direction' => 'out',
            'body' => 'Your check-in instructions are ready.',
        ]);
    }

    public function test_viewer_cannot_send_a_message(): void
    {
        $booking = Booking::factory()->create();

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->postJson('/api/messages', [
            'booking_id' => $booking->id,
            'body' => 'Hello',
        ])->assertForbidden();
    }

    public function test_send_message_validates_fields(): void
    {
        Sanctum::actingAs(User::factory()->operator()->create());

        $this->postJson('/api/messages', [])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['booking_id', 'body']);
    }
}
