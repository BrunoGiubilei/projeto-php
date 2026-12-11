<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Guest;
use App\Models\Invoice;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class InvoiceTest extends TestCase
{
    use RefreshDatabase;

    private function unitFor(User $user, float $basePrice = 100): Unit
    {
        return Unit::factory()
            ->for(Property::factory()->for($user))
            ->create(['base_price' => $basePrice]);
    }

    private function invoiceFor(User $user, float $total = 100): Invoice
    {
        $unit = $this->unitFor($user);
        $booking = Booking::factory()->for($unit)->create();

        return Invoice::factory()->for($booking)->create([
            'subtotal' => $total,
            'tax' => 0,
            'total' => $total,
        ]);
    }

    public function test_confirmed_booking_generates_an_invoice(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
            'status' => 'confirmed',
        ])->assertCreated();

        $booking = Booking::firstOrFail();
        $invoice = $booking->invoice;

        $this->assertNotNull($invoice);
        $this->assertSame('INV-'.str_pad((string) $booking->id, 6, '0', STR_PAD_LEFT), $invoice->number);
        $this->assertSame('300.00', $invoice->subtotal);
        $this->assertSame('30.00', $invoice->tax);
        $this->assertSame('330.00', $invoice->total);
        $this->assertSame('issued', $invoice->status);
    }

    public function test_pending_booking_does_not_generate_an_invoice(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);

        Sanctum::actingAs($user);

        $this->postJson('/api/bookings', [
            'unit_id' => $unit->id,
            'guest_id' => Guest::factory()->create()->id,
            'check_in' => now()->addDays(10)->toDateString(),
            'check_out' => now()->addDays(13)->toDateString(),
        ])
            ->assertCreated()
            ->assertJsonPath('data.status', 'pending');

        $this->assertDatabaseCount('invoices', 0);
    }

    public function test_confirming_a_booking_generates_an_invoice(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        $booking = Booking::factory()->for($unit)->pending()->create();

        Sanctum::actingAs($user);

        $this->patchJson("/api/bookings/{$booking->id}", ['status' => 'confirmed'])
            ->assertOk();

        $this->assertDatabaseCount('invoices', 1);
        $this->assertNotNull($booking->fresh()->invoice);
    }

    public function test_invoice_is_not_duplicated(): void
    {
        $user = User::factory()->create();
        $unit = $this->unitFor($user);
        $booking = Booking::factory()->for($unit)->pending()->create();

        Sanctum::actingAs($user);

        $this->patchJson("/api/bookings/{$booking->id}", ['status' => 'confirmed'])->assertOk();
        $this->patchJson("/api/bookings/{$booking->id}", ['status' => 'confirmed'])->assertOk();

        $this->assertDatabaseCount('invoices', 1);
    }

    public function test_user_lists_all_invoices(): void
    {
        $user = User::factory()->create();
        $this->invoiceFor($user);
        $this->invoiceFor($user);
        $this->invoiceFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson('/api/invoices')
            ->assertOk()
            ->assertJsonCount(3, 'data');
    }

    public function test_any_user_can_view_an_invoice(): void
    {
        $invoice = $this->invoiceFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->getJson("/api/invoices/{$invoice->id}")->assertOk();
    }

    public function test_user_can_register_a_payment(): void
    {
        $user = User::factory()->create();
        $invoice = $this->invoiceFor($user, 100);

        Sanctum::actingAs($user);

        $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 40,
            'method' => 'pix',
        ])
            ->assertCreated()
            ->assertJsonPath('data.amount', '40.00');

        $this->assertSame('issued', $invoice->fresh()->status);
    }

    public function test_invoice_is_marked_paid_when_fully_paid(): void
    {
        $user = User::factory()->create();
        $invoice = $this->invoiceFor($user, 100);

        Sanctum::actingAs($user);

        $this->postJson("/api/invoices/{$invoice->id}/payments", ['amount' => 60, 'method' => 'card'])
            ->assertCreated();
        $this->postJson("/api/invoices/{$invoice->id}/payments", ['amount' => 40, 'method' => 'pix'])
            ->assertCreated();

        $this->assertSame('paid', $invoice->fresh()->status);
    }

    public function test_viewer_cannot_register_a_payment(): void
    {
        $invoice = $this->invoiceFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->viewer()->create());

        $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 10,
            'method' => 'pix',
        ])->assertForbidden();
    }

    public function test_admin_can_void_an_invoice(): void
    {
        $invoice = $this->invoiceFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/invoices/{$invoice->id}/void")
            ->assertOk()
            ->assertJsonPath('data.status', 'void');
    }

    public function test_operator_cannot_void_an_invoice(): void
    {
        $invoice = $this->invoiceFor(User::factory()->create());

        Sanctum::actingAs(User::factory()->operator()->create());

        $this->postJson("/api/invoices/{$invoice->id}/void")->assertForbidden();
    }

    public function test_paid_invoice_cannot_be_voided(): void
    {
        $user = User::factory()->create();
        $invoice = $this->invoiceFor($user, 100);
        $invoice->update(['status' => 'paid']);

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/invoices/{$invoice->id}/void")->assertUnprocessable();
    }

    public function test_void_invoice_cannot_receive_payments(): void
    {
        $user = User::factory()->create();
        $invoice = $this->invoiceFor($user, 100);
        $invoice->update(['status' => 'void']);

        Sanctum::actingAs(User::factory()->admin()->create());

        $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 10,
            'method' => 'pix',
        ])->assertUnprocessable();
    }

    public function test_payment_amount_is_validated(): void
    {
        $user = User::factory()->create();
        $invoice = $this->invoiceFor($user, 100);

        Sanctum::actingAs($user);

        $this->postJson("/api/invoices/{$invoice->id}/payments", [
            'amount' => 0,
            'method' => 'bitcoin',
        ])
            ->assertUnprocessable()
            ->assertJsonValidationErrors(['amount', 'method']);
    }
}
