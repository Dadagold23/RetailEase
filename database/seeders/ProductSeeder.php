<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Product;

class ProductSeeder extends Seeder
{
    public function run(): void
    {
        $products = [
            [
                'sku' => 'SKU-COKE50',
                'barcode' => '100000000001',
                'name' => 'Coca-Cola 50cl',
                'description' => 'Chilled Coca-Cola soft drink 50cl bottle',
                'cost_price' => 250.00,
                'selling_price' => 350.00,
                'tax_rate' => 7.50,
                'stock_qty' => 120,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-PEPS50',
                'barcode' => '100000000002',
                'name' => 'Pepsi 50cl',
                'description' => 'Pepsi soft drink 50cl bottle',
                'cost_price' => 220.00,
                'selling_price' => 300.00,
                'tax_rate' => 7.50,
                'stock_qty' => 100,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-FANT50',
                'barcode' => '100000000003',
                'name' => 'Fanta Orange 50cl',
                'description' => 'Fanta orange flavored drink 50cl bottle',
                'cost_price' => 240.00,
                'selling_price' => 320.00,
                'tax_rate' => 7.50,
                'stock_qty' => 80,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-WATR75',
                'barcode' => '100000000004',
                'name' => 'Bottled Water 75cl',
                'description' => 'Portable bottled water 75cl',
                'cost_price' => 120.00,
                'selling_price' => 200.00,
                'tax_rate' => 0.00,
                'stock_qty' => 200,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-INDOMI',
                'barcode' => '100000000005',
                'name' => 'Indomie Noodles',
                'description' => 'Instant noodles pack',
                'cost_price' => 320.00,
                'selling_price' => 450.00,
                'tax_rate' => 7.50,
                'stock_qty' => 150,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-GPSPAG',
                'barcode' => '100000000006',
                'name' => 'Golden Penny Spaghetti',
                'description' => 'Golden Penny spaghetti pack',
                'cost_price' => 620.00,
                'selling_price' => 800.00,
                'tax_rate' => 7.50,
                'stock_qty' => 60,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-RICE1K',
                'barcode' => '100000000007',
                'name' => 'Rice 1kg',
                'description' => 'Premium rice 1kg bag',
                'cost_price' => 1450.00,
                'selling_price' => 1800.00,
                'tax_rate' => 0.00,
                'stock_qty' => 40,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-BEAN1K',
                'barcode' => '100000000008',
                'name' => 'Beans 1kg',
                'description' => 'Brown beans 1kg pack',
                'cost_price' => 1200.00,
                'selling_price' => 1500.00,
                'tax_rate' => 0.00,
                'stock_qty' => 50,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-BREAD1',
                'barcode' => '100000000009',
                'name' => 'Bread Loaf',
                'description' => 'Fresh bread loaf',
                'cost_price' => 650.00,
                'selling_price' => 900.00,
                'tax_rate' => 0.00,
                'stock_qty' => 70,
                'status' => 'active',
            ],
            [
                'sku' => 'SKU-EGGCRT',
                'barcode' => '100000000010',
                'name' => 'Egg Crate',
                'description' => 'One crate of eggs',
                'cost_price' => 3000.00,
                'selling_price' => 3500.00,
                'tax_rate' => 0.00,
                'stock_qty' => 30,
                'status' => 'active',
            ],
        ];

        foreach ($products as $product) {
            Product::updateOrCreate(
                [
                    'tenant_id' => 1,
                    'sku' => $product['sku'],
                ],
                [
                    'category_id' => null,
                    'barcode' => $product['barcode'],
                    'name' => $product['name'],
                    'description' => $product['description'],
                    'cost_price' => $product['cost_price'],
                    'selling_price' => $product['selling_price'],
                    'tax_rate' => $product['tax_rate'],
                    'stock_qty' => $product['stock_qty'],
                    'image' => null,
                    'status' => $product['status'],
                ]
            );
        }
    }
}
