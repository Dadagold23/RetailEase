<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\CustomerImportRequest;
use App\Http\Requests\ProductImportRequest;
use App\Models\Customer;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

class ImportController extends Controller
{
    public function index()
    {
        return view('admin.imports.index');
    }

    public function products(ProductImportRequest $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $file = $request->file('file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        DB::transaction(function () use ($rows, $header, $tenantId) {
            foreach ($rows as $row) {
                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);

                Product::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'sku' => trim((string) ($data['sku'] ?? '')),
                    ],
                    [
                        'name' => trim((string) ($data['name'] ?? '')),
                        'barcode' => trim((string) ($data['barcode'] ?? '')),
                        'cost_price' => (float) ($data['cost_price'] ?? 0),
                        'selling_price' => (float) ($data['selling_price'] ?? 0),
                        'tax_rate' => (float) ($data['tax_rate'] ?? 0),
                        'stock_qty' => (int) ($data['stock_qty'] ?? 0),
                        'status' => trim((string) ($data['status'] ?? 'active')),
                    ]
                );
            }
        });

        return back()->with('success', 'Products imported successfully.');
    }

    public function customers(CustomerImportRequest $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $file = $request->file('file');
        $rows = array_map('str_getcsv', file($file->getRealPath()));
        $header = array_map('trim', array_shift($rows));

        DB::transaction(function () use ($rows, $header, $tenantId) {
            foreach ($rows as $row) {
                if (count($row) !== count($header)) {
                    continue;
                }

                $data = array_combine($header, $row);

                Customer::updateOrCreate(
                    [
                        'tenant_id' => $tenantId,
                        'phone' => trim((string) ($data['phone'] ?? '')),
                    ],
                    [
                        'name' => trim((string) ($data['name'] ?? '')),
                        'email' => trim((string) ($data['email'] ?? '')),
                        'address' => trim((string) ($data['address'] ?? '')),
                        'status' => trim((string) ($data['status'] ?? 'active')),
                    ]
                );
            }
        });

        return back()->with('success', 'Customers imported successfully.');
    }
}
