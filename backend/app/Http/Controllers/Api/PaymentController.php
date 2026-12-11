<?php

namespace App\Http\Controllers\Api;

use App\Actions\RecordPayment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;
use Illuminate\Validation\ValidationException;

class PaymentController extends Controller
{
    use AuthorizesRequests;

    public function store(StorePaymentRequest $request, Invoice $invoice, RecordPayment $recordPayment): PaymentResource
    {
        $this->authorize('update', $invoice);

        if ($invoice->status === 'void') {
            throw ValidationException::withMessages([
                'invoice' => __('A void invoice cannot receive payments.'),
            ]);
        }

        return PaymentResource::make($recordPayment->handle($invoice, $request->validated()));
    }
}
