@extends('layouts.admin')

@section('title', 'Data Imports')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-2 gap-6">
    <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Import Products</h3>
        <form method="POST" action="{{ route('admin.imports.products') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" class="w-full border rounded px-3 py-2 mb-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Upload Products CSV</button>
        </form>
        <p class="text-sm text-gray-500 mt-3">Columns: sku,name,barcode,cost_price,selling_price,tax_rate,stock_qty,status</p>
    </div>

    <div class="bg-white rounded shadow p-6">
        <h3 class="text-lg font-semibold mb-4">Import Customers</h3>
        <form method="POST" action="{{ route('admin.imports.customers') }}" enctype="multipart/form-data">
            @csrf
            <input type="file" name="file" class="w-full border rounded px-3 py-2 mb-4">
            <button class="bg-green-600 text-white px-4 py-2 rounded">Upload Customers CSV</button>
        </form>
        <p class="text-sm text-gray-500 mt-3">Columns: name,email,phone,address,status</p>
    </div>
</div>
@endsection
