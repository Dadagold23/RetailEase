<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    protected $fillable = [
        'name',
        'slug',
        'description',
        'status',
    ];

    /**
     * Role → Permissions (many-to-many)
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(
            Permission::class,
            'permission_role', // pivot table
            'role_id',
            'permission_id'
        );
    }

    /**
     * Role → Users (one-to-many)
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * Check if role has a permission (by slug)
     */
    public function hasPermission(string $permissionSlug): bool
    {
        return $this->permissions
            ->pluck('slug')
            ->contains($permissionSlug);
    }
}
