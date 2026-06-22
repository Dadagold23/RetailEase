<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class SoftwarePackage extends Model
{
    protected $fillable = [
        'tenant_id',
        'name',
        'platform',
        'version',
        'file_path',
        'checksum',
        'release_notes',
        'status',
        'released_at',
    ];

    protected $casts = [
        'released_at' => 'datetime',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
