<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Support\Facades\Storage;

class Payment extends Model
{
    protected $fillable = [
        'booking_id', 'amount', 'method', 'bank_name', 'account_name',
        'proof_path', 'status', 'paid_at', 'verified_at',
    ];

    protected function casts(): array
    {
        return [
            'amount'      => 'decimal:2',
            'paid_at'     => 'datetime',
            'verified_at' => 'datetime',
        ];
    }

    public function booking(): BelongsTo
    {
        return $this->belongsTo(Booking::class);
    }

    public function getProofUrlAttribute(): string
    {
        return Storage::disk('public')->url($this->proof_path);
    }

    public function getProofIsPdfAttribute(): bool
    {
        return str_ends_with(strtolower($this->proof_path), '.pdf');
    }
}