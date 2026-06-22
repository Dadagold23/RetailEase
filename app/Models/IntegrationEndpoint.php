<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class IntegrationEndpoint extends Model
{
    protected $fillable = [
        'tenant_id',
        'provider',
        'endpoint_url',
        'auth_type',
        'credentials_json',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public function getDecodedCredentialsAttribute()
    {
        return json_decode($this->credentials_json, true) ?? [];
    }
}
