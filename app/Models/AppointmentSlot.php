<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasOne;

class AppointmentSlot extends Model
{
    protected $fillable = [
        'label',
        'slot_date',
        'slot_time',
        'is_active',
        'is_booked',
        'sort_order',
    ];

    protected $casts = [
        'slot_date' => 'date',
        'is_active' => 'boolean',
        'is_booked' => 'boolean',
    ];

    public function scopeAvailable(Builder $query): Builder
    {
        return $query->where('is_active', true)
            ->where('is_booked', false)
            ->orderBy('sort_order')
            ->orderBy('id');
    }

    public function booking(): HasOne
    {
        return $this->hasOne(Booking::class, 'appointment_slot_id')->latestOfMany();
    }
}
