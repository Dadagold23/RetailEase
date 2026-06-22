<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Store extends Model
{
    protected $fillable = [
        'tenant_id',
        'name',
        'code',
        'type',
        'address',
        'city',
        'state',
        'country',
        'timezone',
        'status',
    ];

    public function scopeForCurrentTenant($query)
    {
        if (! auth()->check()){
            return $query;
        } 
        return $query->where('tenant_id', auth()->user()->tenent_id);
    }
    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    public function retailTransactions()
    {
        return $this->hasMany(\App\Models\RetailTransaction::class);
    }
    public function configurations()
    {
        return $this->hasMany(\App\Models\Configuration::class);
    }

    public function syncLogs()
    {
        return $this->hasMany(\App\Models\SyncLog::class);
    }
}
