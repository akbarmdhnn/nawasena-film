<?php

namespace App\Services;

use App\Enums\BookingStatus;
use App\Exceptions\InvalidBookingStateException;
use App\Models\Booking;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;

class BookingWorkflowService
{
    public function __construct(private AvailabilityService $availability)
    {
    }

    /**
     * Setujui booking: re-validasi slot (row-lock) lalu kunci sebagai approved.
     * Pembayaran berstatus pending ikut diverifikasi.
     */
    public function approve(Booking $booking, ?string $note = null): Booking
    {
        $this->ensure($booking, [BookingStatus::PendingReview], 'disetujui');

        return $this->availability->runLocked(
            $booking->event_date,
            $this->hhmm($booking->start_time),
            $booking->duration_hours,
            function () use ($booking, $note) {
                $fresh = $this->lock($booking, [BookingStatus::PendingReview], 'disetujui');

                $fresh->update([
                    'status'       => BookingStatus::Approved,
                    'admin_note'   => $note ?: $fresh->admin_note,
                    'approved_at'  => now(),
                    'cancelled_at' => null,
                ]);

                $fresh->payments()->where('status', 'pending')
                    ->update(['status' => 'verified', 'verified_at' => now()]);

                return $fresh;
            },
            $booking->id
        );
    }

    /** Tolak booking pending. Slot otomatis bebas karena status tidak lagi mengunci jam. */
    public function reject(Booking $booking, string $note): Booking
    {
        return DB::transaction(function () use ($booking, $note) {
            $fresh = $this->lock($booking, [BookingStatus::PendingReview], 'ditolak');

            $fresh->update(['status' => BookingStatus::Rejected, 'admin_note' => $note]);

            $fresh->payments()->where('status', 'pending')
                ->update(['status' => 'rejected', 'verified_at' => null]);

            return $fresh;
        });
    }

    /** Batalkan booking pending/approved. Slot otomatis bebas. */
    public function cancel(Booking $booking, ?string $note = null): Booking
    {
        return DB::transaction(function () use ($booking, $note) {
            $fresh = $this->lock($booking, [BookingStatus::PendingReview, BookingStatus::Approved], 'dibatalkan');

            $fresh->update([
                'status'       => BookingStatus::Cancelled,
                'admin_note'   => $note ?: $fresh->admin_note,
                'cancelled_at' => now(),
            ]);

            return $fresh;
        });
    }

    public function complete(Booking $booking): Booking
    {
        return DB::transaction(function () use ($booking) {
            $fresh = $this->lock($booking, [BookingStatus::Approved], 'diselesaikan');
            $fresh->update(['status' => BookingStatus::Completed]);

            return $fresh;
        });
    }

    /** Pindah tanggal/jam (durasi tetap). Divalidasi bentrok dengan mengabaikan booking itu sendiri. */
    public function reschedule(Booking $booking, string $date, string $start, ?string $note = null): Booking
    {
        $allowed = [BookingStatus::PendingReview, BookingStatus::Approved];
        $this->ensure($booking, $allowed, 'dijadwalkan ulang');

        return $this->availability->runLocked(
            $date,
            $start,
            $booking->duration_hours,
            function () use ($booking, $date, $start, $note, $allowed) {
                $fresh = $this->lock($booking, $allowed, 'dijadwalkan ulang');

                $fresh->update([
                    'event_date' => $date,
                    'start_time' => $start,
                    'end_time'   => $this->availability->endTime($start, $fresh->duration_hours),
                    'admin_note' => $note ?: $fresh->admin_note,
                ]);

                return $fresh;
            },
            $booking->id
        );
    }

    public function updatePayment(Payment $payment, string $status): Payment
    {
        if (! in_array($status, ['pending', 'verified', 'rejected'], true)) {
            throw new InvalidBookingStateException('Status pembayaran tidak valid.');
        }

        $payment->update([
            'status'      => $status,
            'verified_at' => $status === 'verified' ? now() : null,
        ]);

        return $payment;
    }

    /* ---------- helper ---------- */

    private function lock(Booking $booking, array $allowed, string $action): Booking
    {
        $fresh = Booking::whereKey($booking->id)->lockForUpdate()->firstOrFail();
        $this->ensure($fresh, $allowed, $action);

        return $fresh;
    }

    private function ensure(Booking $booking, array $allowed, string $action): void
    {
        if (! in_array($booking->status, $allowed, true)) {
            throw new InvalidBookingStateException(sprintf(
                'Booking berstatus "%s" sehingga tidak dapat %s.',
                $booking->status->label(),
                $action
            ));
        }
    }

    private function hhmm(string $time): string
    {
        return substr($time, 0, 5);
    }
}