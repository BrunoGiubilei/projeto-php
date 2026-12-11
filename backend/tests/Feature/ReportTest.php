<?php

namespace Tests\Feature;

use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use App\Models\Property;
use App\Models\Unit;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Laravel\Sanctum\Sanctum;
use Tests\TestCase;

class ReportTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_the_financial_report(): void
    {
        $this->getJson('/api/reports/financial')->assertUnauthorized();
    }

    public function test_financial_report_aggregates_only_the_users_data(): void
    {
        $user = User::factory()->create();
        $unit = Unit::factory()->for(Property::factory()->for($user))->create();
        $invoice = Invoice::factory()->for(Booking::factory()->for($unit))->create([
            'subtotal' => 100,
            'tax' => 0,
            'total' => 100,
        ]);
        Payment::factory()->for($invoice)->create(['amount' => 40]);

        $otherUnit = Unit::factory()->for(Property::factory()->for(User::factory()->create()))->create();
        $otherInvoice = Invoice::factory()->for(Booking::factory()->for($otherUnit))->create([
            'subtotal' => 999,
            'tax' => 0,
            'total' => 999,
        ]);
        Payment::factory()->for($otherInvoice)->create(['amount' => 999]);

        Sanctum::actingAs(User::factory()->viewer()->create());

        $response = $this->getJson('/api/reports/financial')->assertOk();

        $this->assertEquals(1099.0, (float) $response->json('data.invoiced_total'));
        $this->assertEquals(1039.0, (float) $response->json('data.received_total'));
        $this->assertEquals(60.0, (float) $response->json('data.outstanding_total'));
    }
}
