<?php

namespace Database\Seeders;

use App\Models\Category;
use App\Models\Product;
use App\Models\Tenant;
use Illuminate\Database\Seeder;

class RetailCatalogSeeder extends Seeder
{
    public function run(): void
    {
        $tenant = Tenant::first();
        if (!$tenant) {
            return;
        }

        $beverages = Category::firstOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'beverages'],
            [
                'name' => 'Beverages',
                'description' => 'Drinks and refreshments',
                'status' => 'active',
            ]
        );

        $groceries = Category::firstOrCreate(
            ['tenant_id' => $tenant->id, 'slug' => 'groceries'],
            [
                'name' => 'Groceries',
                'description' => 'Daily grocery products',
                'status' => 'active',
            ]
        );

        Product::firstOrCreate(
            ['tenant_id' => $tenant->id, 'sku' => 'COKE-50CL'],
            [
                'category_id' => $beverages->id,
                'barcode' => '100000000001',
                'name' => 'Coca-Cola 50cl',
                'description' => 'Soft drink bottle',
                'cost_price' => 350,
                'selling_price' => 500,
                'tax_rate' => 7.50,
                'stock_qty' => 100,
                'status' => 'active',
            ]
        );

        Product::firstOrCreate(
            ['tenant_id' => $tenant->id, 'sku' => 'RICE-5KG'],
            [
                'category_id' => $groceries->id,
                'barcode' => '100000000002',
                'name' => 'Rice 5KG',
                'description' => 'Bag of rice',
                'cost_price' => 6500,
                'selling_price' => 7800,
                'tax_rate' => 7.50,
                'stock_qty' => 40,
                'status' => 'active',
            ]
        );
    }
}
