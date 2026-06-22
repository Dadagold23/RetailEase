<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class AuditLog extends Model
{
    protected $fillable = [
        'user_id',
        'action',
        'module',
        'record_id',
        'old_values',
        'new_values',
        'ip_address',
        'user_agent',
    ];

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function getOldDataAttribute()
    {
        return json_decode($this->old_values, true) ?? [];
    }

    public function getNewDataAttribute()
    {
        return json_decode($this->new_values, true) ?? [];
    }
}
