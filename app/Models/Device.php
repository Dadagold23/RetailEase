<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Device extends Model
{
    protected $fillable = [
        'tenant_id',
        'store_id',
        'device_name',
        'device_code',
        'device_type',
        'serial_number',
        'api_key',
        'app_version',
        'ip_address',
        'mac_address',
        'last_seen_at',
        'status',
    ];

    protected $casts = [
        'last_seen_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function store(): BelongsTo
    {
        return $this->belongsTo(Store::class);
    }
    public function retailTransactions()
{
    return $this->hasMany(\App\Models\RetailTransaction::class);
}
public function syncLogs()
{
    return $this->hasMany(\App\Models\SyncLog::class);
}
public function tokens()
{
    return $this->hasMany(\App\Models\DeviceToken::class);
}


}
