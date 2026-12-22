<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Payment;
use App\Services\BookingWorkflowService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class PaymentController extends Controller
{
    public function update(Request $request, Payment $payment, BookingWorkflowService $flow): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['pending', 'verified', 'rejected'])],
        ]);

        $flow->updatePayment($payment, $data['status']);

        return redirect()->route('admin.bookings.show', $payment->booking_id)
            ->with('success', 'Status pembayaran diperbarui.');
    }
}