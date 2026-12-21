<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class ScheduleBlock extends Model
{
    protected $fillable = ['block_date', 'start_time', 'end_time', 'reason', 'created_by'];

    protected function casts(): array
    {
        return ['block_date' => 'date'];
    }

    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    public function getIsFullDayAttribute(): bool
    {
        return $this->start_time === null || $this->end_time === null;
    }
}