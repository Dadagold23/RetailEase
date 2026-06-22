<?php

namespace App\Models;

use App\Models\Concerns\BelongsToTenant;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Setting extends Model
{
    use BelongsToTenant;

    protected $fillable = [
        'tenant_id',
        'group_name',
        'key_name',
        'value',
    ];

    public function tenant(): BelongsTo
    {
        return $this->belongsTo(Tenant::class);
    }

    public static function getValue(?int $tenantId, string $group, string $key, $default = null)
    {
        return static::query()
            ->where('tenant_id', $tenantId)
            ->where('group_name', $group)
            ->where('key_name', $key)
            ->value('value') ?? $default;
    }

    public static function putValue(?int $tenantId, string $group, string $key, $value): void
    {
        static::updateOrCreate(
            [
                'tenant_id' => $tenantId,
                'group_name' => $group,
                'key_name' => $key,
            ],
            [
                'value' => is_array($value) ? json_encode($value) : (string) $value,
            ]
        );
    }
}
