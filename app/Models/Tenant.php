<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Tenant extends Model
{
    protected $fillable = [
        'name',
        'code',
        'email',
        'phone',
        'address',
        'status',
    ];

    public function stores(): HasMany
    {
        return $this->hasMany(Store::class);
    }

    public function devices(): HasMany
    {
        return $this->hasMany(Device::class);
    }

    public function licenses(): HasMany
    {
        return $this->hasMany(License::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
    public function categories()
{
    return $this->hasMany(\App\Models\Category::class);
}

public function products()
{
    return $this->hasMany(\App\Models\Product::class);
}

public function retailTransactions()
{
    return $this->hasMany(\App\Models\RetailTransaction::class);
}
public function configurations()
{
    return $this->hasMany(\App\Models\Configuration::class);
}

public function softwarePackages()
{
    return $this->hasMany(\App\Models\SoftwarePackage::class);
}

public function mediaAssets()
{
    return $this->hasMany(\App\Models\MediaAsset::class);
}

public function syncLogs()
{
    return $this->hasMany(\App\Models\SyncLog::class);
}
public function integrationEndpoints()
{
    return $this->hasMany(\App\Models\IntegrationEndpoint::class);
}


}
