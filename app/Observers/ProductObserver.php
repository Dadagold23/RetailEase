<?php

namespace App\Observers;

use App\Helpers\AuditLogger;
use App\Models\Product;
use App\Models\User;
use App\Notifications\LowStockAlertNotification;

class ProductObserver
{
    public function created(Product $product): void
    {
        AuditLogger::log('create', 'products', $product->id, null, $product->toArray());
    }

    public function updated(Product $product): void
    {
        AuditLogger::log('update', 'products', $product->id, $product->getOriginal(), $product->getChanges());

        if ($product->stock_qty <= 5) {
            $users = User::where('tenant_id', $product->tenant_id)
                ->whereHas('role.permissions', function ($q) {
                    $q->where('slug', 'products.manage');
                })
                ->get();

            foreach ($users as $user) {
                $user->notify(new LowStockAlertNotification($product));
            }
        }
    }

    public function deleted(Product $product): void
    {
        AuditLogger::log('delete', 'products', $product->id, $product->toArray(), null);
    }
}
