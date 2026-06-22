<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Str;
use App\Models\User;
use App\Models\Role;
use App\Models\Store;
use App\Models\Device;
use App\Models\Tenant;

class OperationSeeder extends Seeder
{
    public function run(): void
    {
        $adminRole = Role::updateOrCreate(
            ['slug' => 'admin'],
            [
                'name' => 'Admin',
                'description' => 'System Administrator',
                'status' => 'active',
            ]
        );

        $cashierRole = Role::updateOrCreate(
            ['slug' => 'cashier'],
            [
                'name' => 'Cashier',
                'description' => 'POS Operator',
                'status' => 'active',
            ]
        );

        $tenant = Tenant::firstOrCreate(
            ['id' => 1],
            [
                'name' => 'Main Tenant',
                'code' => 'TENANT-001',
                'status' => 'active',
            ]
        );

        $store = Store::updateOrCreate(
            ['code' => 'STORE-001'],
            [
                'tenant_id' => $tenant->id,
                'name' => 'Main Store',
                'type' => 'retail',
                'address' => 'Ibadan, Nigeria',
                'city' => 'Ibadan',
                'state' => 'Oyo',
                'country' => 'Nigeria',
                'timezone' => 'Africa/Lagos',
                'status' => 'active',
            ]
        );

        $device = Device::updateOrCreate(
            ['device_code' => 'POS-001'],
            [
                'tenant_id' => $tenant->id,
                'store_id' => $store->id,
                'device_name' => 'POS Terminal 1',
                'device_type' => 'pos',
                'serial_number' => 'SN-' . strtoupper(Str::random(10)),
                'api_key' => Str::random(40),
                'app_version' => '1.0.0',
                'status' => 'active',
            ]
        );

        User::updateOrCreate(
            ['email' => 'admin@retailease.com'],
            [
                'name' => 'System Admin',
                'password' => Hash::make('password123'),
                'role_id' => $adminRole->id,
                'tenant_id' => $tenant->id,
            ]
        );

        User::updateOrCreate(
            ['email' => 'cashier@retailease.com'],
            [
                'name' => 'Main Cashier',
                'password' => Hash::make('password123$'),
                'role_id' => $cashierRole->id,
                'tenant_id' => $tenant->id,
            ]
        );
    }
}
