<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreConfigurationRequest;
use App\Http\Requests\UpdateConfigurationRequest;
use App\Models\Configuration;
use App\Models\Store;
use App\Models\Tenant;

class ConfigurationController extends Controller
{
    public function index()
    {
        $configurations = Configuration::with(['tenant', 'store'])->latest()->paginate(15);
        return view('admin.configurations.index', compact('configurations'));
    }

    public function create()
    {
        $configuration = new Configuration();
        $tenants = Tenant::orderBy('name')->get();
        $stores = Store::orderBy('name')->get();

        return view('admin.configurations.create', compact('configuration', 'tenants', 'stores'));
    }

    public function store(StoreConfigurationRequest $request)
    {
        Configuration::create($request->validated());

        return redirect()->route('admin.configurations.index')->with('success', 'Configuration created successfully.');
    }

    public function show(Configuration $configuration)
    {
        $configuration->load(['tenant', 'store']);
        return view('admin.configurations.show', compact('configuration'));
    }

    public function edit(Configuration $configuration)
    {
        $tenants = Tenant::orderBy('name')->get();
        $stores = Store::orderBy('name')->get();

        return view('admin.configurations.edit', compact('configuration', 'tenants', 'stores'));
    }

    public function update(UpdateConfigurationRequest $request, Configuration $configuration)
    {
        $configuration->update($request->validated());

        return redirect()->route('admin.configurations.index')->with('success', 'Configuration updated successfully.');
    }

    public function destroy(Configuration $configuration)
    {
        $configuration->delete();

        return redirect()->route('admin.configurations.index')->with('success', 'Configuration deleted successfully.');
    }
}
