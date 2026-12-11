<?php

namespace App\Policies;

use App\Models\Invoice;
use App\Models\User;

class InvoicePolicy
{
    public function view(User $user, Invoice $invoice): bool
    {
        return $this->owns($user, $invoice);
    }

    public function update(User $user, Invoice $invoice): bool
    {
        return $this->owns($user, $invoice);
    }

    private function owns(User $user, Invoice $invoice): bool
    {
        return $invoice->booking->unit->property->user_id === $user->id;
    }
}
