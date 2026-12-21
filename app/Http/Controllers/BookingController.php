<?php

namespace App\Http\Controllers;

use App\Enums\BookingStatus;
use App\Exceptions\SlotUnavailableException;
use App\Http\Requests\StoreBookingRequest;
use App\Models\Booking;
use App\Models\Package;
use App\Models\Payment;
use App\Services\AvailabilityService;
use App\Services\WhatsAppLinkService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Storage;
use Throwable;

class BookingController extends Controller
{
    public function store(
        StoreBookingRequest $request,
        AvailabilityService $availability,
        WhatsAppLinkService $wa
    ): RedirectResponse|JsonResponse {
        $data    = $request->validated();
        $package = Package::active()->findOrFail($data['package_id']);
        $start   = $data['start_time'];
        $end     = $availability->endTime($start, $package->duration_hours);

        $proofPath = $request->file('payment_proof')
            ->store('payments/'.now()->format('Y/m'), 'public');

        try {
            $booking = $availability->runLocked(
                $data['event_date'],
                $start,
                $package->duration_hours,
                function () use ($data, $package, $start, $end, $proofPath) {
                    $booking = Booking::create([
                        'booking_code'   => Booking::generateCode(),
                        'package_id'     => $package->id,
                        'customer_name'  => $data['customer_name'],
                        'customer_phone' => $data['customer_phone'],
                        'customer_email' => $data['customer_email'] ?? null,
                        'event_date'     => $data['event_date'],
                        'start_time'     => $start,
                        'end_time'       => $end,
                        'duration_hours' => $package->duration_hours,
                        'location'       => $data['location'] ?? null,
                        'notes'          => $data['notes'] ?? null,
                        'total_price'    => $package->price,
                        'status'         => BookingStatus::PendingReview,
                    ]);

                    Payment::create([
                        'booking_id'   => $booking->id,
                        'amount'       => $data['payment_amount']
                            ?? round($package->price * config('booking.dp_percent', 50) / 100, 2),
                        'method'       => 'transfer',
                        'bank_name'    => $data['bank_name'] ?? null,
                        'account_name' => $data['account_name'] ?? null,
                        'proof_path'   => $proofPath,
                        'status'       => 'pending',
                        'paid_at'      => now(),
                    ]);

                    return $booking;
                }
            );
        } catch (SlotUnavailableException $e) {
            Storage::disk('public')->delete($proofPath);

            return $request->expectsJson()
                ? response()->json(['message' => $e->getMessage()], 409)
                : back()->withInput()->withErrors(['start_time' => $e->getMessage()]);
        } catch (Throwable $e) {
            Storage::disk('public')->delete($proofPath);
            throw $e;
        }

        if ($request->expectsJson()) {
            return response()->json([
                'booking_code' => $booking->booking_code,
                'redirect'     => route('booking.success', $booking->booking_code),
                'whatsapp_url' => $wa->adminLink($booking),
            ], 201);
        }

        return redirect()->route('booking.success', $booking->booking_code);
    }

    /** View `booking.success` dibuat di Prompt #2. Variabel: $booking, $waUrl. */
    public function success(Booking $booking, WhatsAppLinkService $wa)
    {
        $booking->load(['package', 'latestPayment']);

        return view('booking.success', [
            'booking' => $booking,
            'waUrl'   => $wa->adminLink($booking),
        ]);
    }
}