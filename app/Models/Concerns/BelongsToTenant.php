<?php

namespace App\Models\Concerns;

use Illuminate\Database\Eloquent\Builder;

trait BelongsToTenant
{
    public function scopeForCurrentTenant(Builder $query): Builder
    {
        $user = auth()->user();

        if (!$user) {
            return $query;
        }

        if ($user->role && $user->role->slug === 'super-admin') {
            return $query;
        }

        return $query->where('tenant_id', $user->tenant_id);
    }
}
