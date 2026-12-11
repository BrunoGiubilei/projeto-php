<?php

namespace App\Http\Controllers\Api;

use App\Actions\RecordPayment;
use App\Http\Controllers\Controller;
use App\Http\Requests\Payment\StorePaymentRequest;
use App\Http\Resources\PaymentResource;
use App\Models\Invoice;
use Illuminate\Foundation\Auth\Access\AuthorizesRequests;

class PaymentController extends Controller
{
    use AuthorizesRequests;

    public function store(StorePaymentRequest $request, Invoice $invoice, RecordPayment $recordPayment): PaymentResource
    {
        $this->authorize('update', $invoice);

        return PaymentResource::make($recordPayment->handle($invoice, $request->validated()));
    }
}
