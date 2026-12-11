<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Booking;
use App\Models\Invoice;
use App\Models\Payment;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportController extends Controller
{
    public function financial(Request $request): JsonResponse
    {
        $userId = $request->user()->id;

        $invoices = Invoice::query()
            ->whereHas('booking.unit.property', fn ($query) => $query->where('user_id', $userId));

        $invoiced = (float) (clone $invoices)->sum('total');
        $received = (float) Payment::query()
            ->whereIn('invoice_id', (clone $invoices)->select('id'))
            ->sum('amount');

        return response()->json([
            'data' => [
                'invoiced_total' => round($invoiced, 2),
                'received_total' => round($received, 2),
                'outstanding_total' => round($invoiced - $received, 2),
                'invoices_by_status' => (clone $invoices)
                    ->select('status', DB::raw('COUNT(*) as count'), DB::raw('SUM(total) as total'))
                    ->groupBy('status')
                    ->get(),
                'bookings_by_status' => Booking::query()
                    ->whereHas('unit.property', fn ($query) => $query->where('user_id', $userId))
                    ->select('status', DB::raw('COUNT(*) as count'))
                    ->groupBy('status')
                    ->get(),
            ],
        ]);
    }
}
