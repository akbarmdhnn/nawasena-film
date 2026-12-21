<?php

namespace App\Enums;

enum BookingStatus: string
{
    case PendingReview = 'pending_review';
    case Approved      = 'approved';
    case Rejected      = 'rejected';
    case Cancelled     = 'cancelled';
    case Completed     = 'completed';

    public function label(): string
    {
        return match ($this) {
            self::PendingReview => 'Menunggu Verifikasi',
            self::Approved      => 'Disetujui',
            self::Rejected      => 'Ditolak',
            self::Cancelled     => 'Dibatalkan',
            self::Completed     => 'Selesai',
        };
    }

    public function color(): string
    {
        return match ($this) {
            self::PendingReview => 'amber',
            self::Approved      => 'green',
            self::Rejected      => 'red',
            self::Cancelled     => 'gray',
            self::Completed     => 'blue',
        };
    }
}