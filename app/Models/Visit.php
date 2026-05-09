<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Visit extends Model
{
    protected $fillable = [
        'ip_address',
        'city',
        'device_type',
        'user_agent',
        'page_url',
        'visitor_hash',
        'visited_at',
    ];

    protected $casts = [
        'visited_at' => 'datetime',
    ];
}
