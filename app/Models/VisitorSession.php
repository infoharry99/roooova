<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class VisitorSession extends Model
{
    protected $fillable = [
        'session_id',
        'ip_address',
        'country',
        'country_code',
        'region',
        'city',
        'isp',
        'device_type',
        'browser',
        'os',
        'referrer',
        'referrer_host',
        'traffic_channel',
        'utm_source',
        'utm_medium',
        'utm_campaign',
        'landing_page',
        'pages_count',
        'first_seen_at',
        'last_seen_at',
    ];

    protected $casts = [
        'first_seen_at' => 'datetime',
        'last_seen_at' => 'datetime',
    ];

    public function pageViews(): HasMany
    {
        return $this->hasMany(PageView::class, 'visitor_session_id')->orderBy('viewed_at');
    }
}
