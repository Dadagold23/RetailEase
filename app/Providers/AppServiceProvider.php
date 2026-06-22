<?php

namespace App\Providers;

use App\Models\Category;
use App\Models\Device;
use App\Models\Product;
use App\Models\Store;
use App\Models\User;
use App\Observers\CategoryObserver;
use App\Observers\DeviceObserver;
use App\Observers\ProductObserver;
use App\Observers\StoreObserver;
use App\Observers\UserObserver;
use Illuminate\Support\ServiceProvider;

class AppServiceProvider extends ServiceProvider
{
    public function register(): void
    {
        //
    }

    public function boot(): void
    {
        Product::observe(ProductObserver::class);
        Category::observe(CategoryObserver::class);
        Store::observe(StoreObserver::class);
        Device::observe(DeviceObserver::class);
        User::observe(UserObserver::class);
    }
}
