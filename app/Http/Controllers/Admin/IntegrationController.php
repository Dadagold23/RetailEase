<?php

namespace App\Http\Controllers\Admin;

use App\Helpers\AuditLogger;
use App\Http\Controllers\Controller;
use App\Http\Requests\StoreIntegrationEndpointRequest;
use App\Http\Requests\UpdateIntegrationEndpointRequest;
use App\Models\IntegrationEndpoint;
use App\Models\Tenant;

class IntegrationController extends Controller
{
    public function index()
    {
        $integrations = IntegrationEndpoint::with('tenant')->latest()->paginate(15);
        return view('admin.integrations.index', compact('integrations'));
    }

    public function create()
    {
        $integration = new IntegrationEndpoint();
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.integrations.create', compact('integration', 'tenants'));
    }

    public function store(StoreIntegrationEndpointRequest $request)
    {
        $integration = IntegrationEndpoint::create($request->validated());

        AuditLogger::log('create', 'integrations', $integration->id, null, $integration->toArray());

        return redirect()->route('admin.integrations.index')->with('success', 'Integration endpoint created successfully.');
    }

    public function show(IntegrationEndpoint $integration)
    {
        $integration->load('tenant');
        return view('admin.integrations.show', compact('integration'));
    }

    public function edit(IntegrationEndpoint $integration)
    {
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.integrations.edit', compact('integration', 'tenants'));
    }

    public function update(UpdateIntegrationEndpointRequest $request, IntegrationEndpoint $integration)
    {
        $old = $integration->toArray();
        $integration->update($request->validated());

        AuditLogger::log('update', 'integrations', $integration->id, $old, $integration->fresh()->toArray());

        return redirect()->route('admin.integrations.index')->with('success', 'Integration endpoint updated successfully.');
    }

    public function destroy(IntegrationEndpoint $integration)
    {
        $old = $integration->toArray();
        $id = $integration->id;
        $integration->delete();

        AuditLogger::log('delete', 'integrations', $id, $old, null);

        return redirect()->route('admin.integrations.index')->with('success', 'Integration endpoint deleted successfully.');
    }
}
