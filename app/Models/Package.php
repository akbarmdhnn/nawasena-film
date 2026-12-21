<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class Package extends Model
{
    protected $fillable = [
        'name', 'slug', 'category', 'description', 'price',
        'duration_hours', 'features', 'cover_image', 'is_active', 'sort_order',
    ];

    protected function casts(): array
    {
        return [
            'price'          => 'decimal:2',
            'duration_hours' => 'integer',
            'features'       => 'array',
            'is_active'      => 'boolean',
        ];
    }

    public function bookings(): HasMany
    {
        return $this->hasMany(Booking::class);
    }

    public function portfolios(): HasMany
    {
        return $this->hasMany(Portfolio::class);
    }

    public function scopeActive(Builder $q): Builder
    {
        return $q->where('is_active', true)->orderBy('sort_order')->orderBy('id');
    }

    public function getCoverUrlAttribute(): string
    {
        return $this->cover_image
            ? Storage::disk('public')->url($this->cover_image)
            : 'https://picsum.photos/seed/pkg'.$this->id.'/800/600';
    }

    public function getPriceFormattedAttribute(): string
    {
        return 'Rp '.number_format((float) $this->price, 0, ',', '.');
    }
}