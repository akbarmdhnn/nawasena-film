<?php

return [
    'timezone'             => 'Asia/Jakarta',
    'open_time'            => '08:00',
    'close_time'           => '20:00',
    'daily_capacity_hours' => 12,
    'hold_pending'         => env('BOOKING_HOLD_PENDING', true), // pending_review ikut mengunci jam
    'min_lead_days'        => 0,   // 0 = boleh booking hari ini (jam yang sudah lewat otomatis disembunyikan)
    'max_advance_days'     => 365,
    'dp_percent'           => 50,  // default nominal bukti bayar = 50% harga paket
    'admin_whatsapp'       => env('BOOKING_ADMIN_WHATSAPP', '6281234567890'),
    'bank' => [
        'name'    => env('BOOKING_BANK_NAME', 'BCA'),
        'account' => env('BOOKING_BANK_ACCOUNT', '1234567890'),
        'holder'  => env('BOOKING_BANK_HOLDER', 'Studio Lensa Kita'),
    ],
    'studio' => [
        'name'      => env('STUDIO_NAME', 'Studio Lensa Kita'),
        'tagline'   => 'Abadikan momen terbaikmu',
        'address'   => env('STUDIO_ADDRESS', 'Jl. Braga No. 88, Kota Bandung, Jawa Barat 40111'),
        'phone'     => env('STUDIO_PHONE', '+62 812-3456-7890'),
        'email'     => env('STUDIO_EMAIL', 'halo@lensakita.test'),
        'instagram' => env('STUDIO_INSTAGRAM', 'lensakita.studio'),
        'hours'     => 'Setiap hari, 08.00 – 20.00 WIB',
    ],
];