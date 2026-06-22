<?php

namespace Database\Seeders;


use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;
use App\Models\User;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        $this->call([
            OperationSeeder::class,
            ProductSeeder::class,
        ]);
        
        User::factory(10)->create();

        User::updateOrCreate([
        'name' => 'System Admin',
        'password' => Hash::make('password123'),
    ]
);

    User::updateOrCreate(
        ['email' => 'cashier@retailease.com'],
        [
            'name' => 'Main Cashier',
            'password' => Hash::make('password123$'),
            'tenant_id' => $tenant->id,
            'role_id' => $cashierRole->id,
        ]
    );
        
        $this->call([
            RetailEaseSeeder::class,
            RolePermissionSeeder::class,
            RetailCatalogSeeder::class,
            OperationSeeder::class, 
            ProductSeeder::class,
        ]);
    }        
}
