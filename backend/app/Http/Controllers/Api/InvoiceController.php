<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Http\Resources\InvoiceResource;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Http\Resources\Json\AnonymousResourceCollection;
use Illuminate\Validation\ValidationException;

class InvoiceController extends Controller
{
    use AuthorizesRequests;

    public function index(): AnonymousResourceCollection
    {
        return InvoiceResource::collection(
            Invoice::query()->with('booking')->latest()->paginate(15)
        );
    }

    public function show(Invoice $invoice): InvoiceResource
    {
        $this->authorize('view', $invoice);

        return InvoiceResource::make($invoice->load(['booking', 'payments']));
    }

    public function void(Invoice $invoice): InvoiceResource
    {
        $this->authorize('void', $invoice);

        if ($invoice->status === 'paid') {
            throw ValidationException::withMessages([
                'invoice' => __('A paid invoice cannot be voided.'),
            ]);
        }

        $invoice->update(['status' => 'void']);

        return InvoiceResource::make($invoice->load(['booking', 'payments']));
    }
}
