<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreStoreRequest;
use App\Http\Requests\UpdateStoreRequest;
use App\Models\Store;
use App\Models\Tenant;

class StoreController extends Controller
{
    public function index()
    {
        $stores = Store::with('tenant')->latest()->paginate(10);
        return view('admin.stores.index', compact('stores'));
    }

    public function create()
{
    $tenants = Tenant::orderBy('name')->get();
    $store = new Store();

    return view('admin.stores.create', compact('tenants', 'store'));
}

    public function store(StoreStoreRequest $request)
    {
        Store::create($request->validated());

        return redirect()
            ->route('admin.stores.index')
            ->with('success', 'Store created successfully.');
    }

    public function show(Store $store)
    {
        $store->load('tenant');
        return view('admin.stores.show', compact('store'));
    }

    public function edit(Store $store)
{
    $tenants = Tenant::orderBy('name')->get();

    return view('admin.stores.edit', compact('store', 'tenants'));
}

    public function update(UpdateStoreRequest $request, Store $store)
    {
        $store->update($request->validated());

        return redirect()
            ->route('admin.stores.index')
            ->with('success', 'Store updated successfully.');
    }

    public function destroy(Store $store)
    {
        $store->delete();

        return redirect()
            ->route('admin.stores.index')
            ->with('success', 'Store deleted successfully.');
    }
}
