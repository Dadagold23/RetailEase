<?php

namespace App\Http\Controllers\Concerns;

trait AppliesTenantScope
{
    protected function isSuperAdmin(): bool
    {
        return auth()->check() && auth()->user()->role?->slug === 'super-admin';
    }

    protected function tenantId(): ?int
    {
        return auth()->user()?->tenant_id;
    }
}
