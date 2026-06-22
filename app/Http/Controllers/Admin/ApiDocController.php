<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;

class ApiDocController extends Controller
{
    public function index()
    {
        $docs = [
            [
                'method' => 'POST',
                'endpoint' => '/api/device/login',
                'description' => 'Authenticate device and get bearer token',
            ],
            [
                'method' => 'POST',
                'endpoint' => '/api/device/heartbeat',
                'description' => 'Submit device heartbeat using bearer token',
            ],
            [
                'method' => 'GET',
                'endpoint' => '/api/device/products',
                'description' => 'Fetch active products for the device tenant',
            ],
            [
                'method' => 'GET',
                'endpoint' => '/api/device/config',
                'description' => 'Fetch store and tenant configurations',
            ],
            [
                'method' => 'POST',
                'endpoint' => '/api/device/transactions',
                'description' => 'Sync a transaction payload to RetailEase',
            ],
            [
                'method' => 'GET',
                'endpoint' => '/api/barcode/search',
                'description' => 'Lookup product by barcode',
            ],
        ];

        return view('admin.api-docs.index', compact('docs'));
    }
}
