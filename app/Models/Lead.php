<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Lead extends Model
{
    public const STATUSES = [
        'new' => 'New',
        'contacted' => 'Contacted',
        'qualified' => 'Qualified',
        'proposal_sent' => 'Proposal Sent',
        'converted' => 'Converted',
        'lost' => 'Lost',
    ];

    protected $fillable = [
        'full_name',
        'work_email',
        'company_name',
        'phone_number',
        'target_icp',
        'track_focus',
        'message',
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
}
