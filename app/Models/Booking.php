<?php

namespace App\Models;

use App\Enums\BookingStatus;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Support\Str;

class Booking extends Model
{
    protected $fillable = [
        'booking_code', 'package_id', 'customer_name', 'customer_phone', 'customer_email',
        'event_date', 'start_time', 'end_time', 'duration_hours', 'location', 'notes',
        'total_price', 'status', 'admin_note', 'approved_at', 'cancelled_at',
    ];

    protected function casts(): array
    {
        return [
            'event_date'     => 'date',
            'duration_hours' => 'integer',
            'total_price'    => 'decimal:2',
            'status'         => BookingStatus::class,
            'approved_at'    => 'datetime',
            'cancelled_at'   => 'datetime',
        ];
    }

    public function package(): BelongsTo
    {
        return $this->belongsTo(Package::class);
    }

    public function payments(): HasMany
    {
        return $this->hasMany(Payment::class);
    }

    public function latestPayment(): HasOne
    {
        return $this->hasOne(Payment::class)->latestOfMany();
    }

    public function scopeStatus(Builder $q, BookingStatus ...$statuses): Builder
    {
        return $q->whereIn('status', array_map(fn ($s) => $s->value, $statuses));
    }

    public function getTimeRangeAttribute(): string
    {
        return substr($this->start_time, 0, 5).' – '.substr($this->end_time, 0, 5).' WIB';
    }

    public function getEventDateLongAttribute(): string
    {
        return $this->event_date->locale('id')->translatedFormat('l, d F Y');
    }

    public static function generateCode(): string
    {
        do {
            $code = 'BK-'.now(config('booking.timezone'))->format('ymd').'-'.strtoupper(Str::random(5));
        } while (static::where('booking_code', $code)->exists());

        return $code;
    }
}