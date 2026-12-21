<?php

namespace App\Services;

use App\Models\Booking;

class WhatsAppLinkService
{
    /** User -> Admin (halaman sukses). */
    public function adminLink(Booking $booking): string
    {
        $booking->loadMissing('package');

        $text = implode("\n", [
            'Halo Admin, saya sudah melakukan booking:',
            "Kode Booking : {$booking->booking_code}",
            "Paket        : {$booking->package->name}",
            "Tanggal      : {$booking->event_date_long}",
            "Jam          : {$booking->time_range}",
            "Nama         : {$booking->customer_name}",
            'Mohon dicek bukti pembayarannya. Terima kasih.',
        ]);

        return $this->wa(config('booking.admin_whatsapp'), $text);
    }

    /** Admin -> Customer. $type: approved | rejected | cancelled (dipakai di Prompt #2). */
    public function customerLink(Booking $booking, string $type = 'approved'): string
    {
        $booking->loadMissing('package');

        $detail = "Kode: {$booking->booking_code}\nPaket: {$booking->package->name}\n"
                . "Tanggal: {$booking->event_date_long}\nJam: {$booking->time_range}";

        $text = match ($type) {
            'approved'  => "Halo {$booking->customer_name}, booking Anda sudah DIKONFIRMASI ✅\n{$detail}\nSampai jumpa di hari H!",
            'rejected'  => "Halo {$booking->customer_name}, mohon maaf booking Anda belum dapat kami setujui.\n{$detail}\nAlasan: ".($booking->admin_note ?: '-'),
            default     => "Halo {$booking->customer_name}, booking Anda DIBATALKAN.\n{$detail}\nCatatan: ".($booking->admin_note ?: '-'),
        };

        return $this->wa($booking->customer_phone, $text);
    }

    protected function wa(string $phone, string $text): string
    {
        return 'https://wa.me/'.preg_replace('/\D/', '', $phone).'?text='.rawurlencode($text);
    }
}