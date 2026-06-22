<?php

namespace Database\Seeders;

use App\Models\Device;
use App\Models\License;
use App\Models\Store;
use App\Models\Tenant;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;

class RetailEaseSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::updateOrCreate(
            ['code' => 'REB001'],
            [
                'name' => 'RetailEase Demo Tenant',
                'email' => 'demo@retailease.com',
                'phone' => '08000000000',
                'address' => 'Ibadan, Oyo State, Nigeria',
                'status' => 'active',
            ]
        );

        $store = Store::updateOrCreate(
            ['code' => 'MAIN001'],
            [
                'tenant_id' => $tenant->id,
                'name' => 'RetailEase Main Branch',
                'type' => 'Supermarket',
                'address' => 'Ring Road',
                'city' => 'Ibadan',
                'state' => 'Oyo',
                'country' => 'Nigeria',
                'timezone' => 'Africa/Lagos',
                'status' => 'active',
            ]
        );

        Device::updateOrCreate(
            ['device_code' => 'POS001'],
            [
                'tenant_id' => $tenant->id,
                'store_id' => $store->id,
                'device_name' => 'Front POS 01',
                'device_type' => 'pos',
            'serial_number' => 'SN-RET-001',
            'api_key' => Str::random(60),
            'app_version' => '1.0.0',
            'status' => 'active',
        ]);

        License::updateOrCreate([
            'tenant_id' => $tenant->id,
            'plan_name' => 'Starter Plan',
            'max_stores' => 3,
            'max_devices' => 10,
            'starts_at' => now()->toDateString(),
            'expires_at' => now()->addYear()->toDateString(),
            'status' => 'active',
        ]);
    }
    
}
