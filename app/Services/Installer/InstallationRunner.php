<?php

namespace App\Services\Installer;

use App\Models\Role;
use App\Models\Setting;
use App\Models\Store;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class InstallationRunner
{
    public function run(array $database, array $admin, array $business): void
    {
        Artisan::call('config:clear');
        Artisan::call('cache:clear');

        Artisan::call('migrate', ['--force' => true]);
        Artisan::call('db:seed', ['--force' => true]);

        DB::transaction(function () use ($admin, $business) {
            $tenant = Tenant::firstOrCreate(
                ['name' => $business['business_name']],
                [
                    'code' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $business['business_name']), 0, 8)) . rand(100, 999),
                    'status' => 'active',
                ]
            );

            $store = Store::firstOrCreate(
                [
                    'tenant_id' => $tenant->id,
                    'code' => $business['store_code'],
                ],
                [
                    'name' => $business['store_name'],
                    'country' => 'Nigeria',
                    'timezone' => 'Africa/Lagos',
                    'status' => 'active',
                ]
            );

            $role = Role::firstOrCreate(
                ['slug' => 'super-admin'],
                [
                    'name' => 'Super Admin',
                    'description' => 'System administrator with all permissions',
                    'status' => 'active',
                ]
            );

            $user = User::updateOrCreate(
                ['email' => $admin['email']],
                [
                    'tenant_id' => $tenant->id,
                    'store_id' => $store->id,
                    'role_id' => $role->id,
                    'name' => $admin['name'],
                    'password' => Hash::make($admin['password']),
                    'status' => 'active',
                ]
            );

            Setting::putValue($tenant->id, 'business', 'business_name', $business['business_name']);
            Setting::putValue($tenant->id, 'pos', 'currency', $business['currency']);
            Setting::putValue($tenant->id, 'pos', 'receipt_footer', $business['receipt_footer'] ?? 'Thank you for shopping with us.');
        });

        Artisan::call('storage:link');
        Artisan::call('config:cache');
        Artisan::call('route:cache');
        Artisan::call('view:cache');
        Artisan::call('key:generate', ['--force' => true]);
    }
}
