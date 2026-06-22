<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Supplier extends Model
{
    public function scopeForCurrentTenant($query)
    {
        if (! auth()->check()) {
            return $query;
        }

        return $query->where('tenant_id', auth()->user()->tenant_id);
    }

    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'supplier_code',
        'name',
        'contact_person',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }
}
