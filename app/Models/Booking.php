<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Booking extends Model
{
    public const STATUSES = [
        'scheduled' => 'Scheduled',
        'completed' => 'Completed',
        'no_show' => 'No Show',
        'cancelled' => 'Cancelled',
    ];

    protected $fillable = [
        'appointment_slot_id',
        'slot_label',
        'plan',
        'name',
        'email',
        'phone',
        'company',
        'status',
        'admin_notes',
        'session_id',
        'ip_address',
        'user_agent',
        'referrer',
        'landing_page',
        'utm_source',
        'utm_medium',
        'utm_campaign',
    ];

    public function slot(): BelongsTo
    {
        return $this->belongsTo(AppointmentSlot::class, 'appointment_slot_id');
    }
}
