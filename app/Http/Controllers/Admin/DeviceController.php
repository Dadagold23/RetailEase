<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreDeviceRequest;
use App\Http\Requests\UpdateDeviceRequest;
use App\Models\Device;
use App\Models\Store;
use App\Models\Tenant;
use Illuminate\Support\Str;

class DeviceController extends Controller
{
    public function index()
    {
        $devices = Device::with(['tenant', 'store'])->latest()->paginate(10);
        return view('admin.devices.index', compact('devices'));
    }

    public function create()
{
    $tenants = Tenant::orderBy('name')->get();
    $stores = Store::orderBy('name')->get();
    $device = new Device();

    return view('admin.devices.create', compact('tenants', 'stores', 'device'));
}


    public function store(StoreDeviceRequest $request)
    {
        $data = $request->validated();
        $data['api_key'] = Str::random(60);

        Device::create($data);

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Device created successfully.');
    }

    public function show(Device $device)
    {
        $device->load(['tenant', 'store']);
        return view('admin.devices.show', compact('device'));
    }

    public function edit(Device $device)
{
    $tenants = Tenant::orderBy('name')->get();
    $stores = Store::orderBy('name')->get();

    return view('admin.devices.edit', compact('device', 'tenants', 'stores'));
}

    public function update(UpdateDeviceRequest $request, Device $device)
    {
        $device->update($request->validated());

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Device updated successfully.');
    }

    public function destroy(Device $device)
    {
        $device->delete();

        return redirect()
            ->route('admin.devices.index')
            ->with('success', 'Device deleted successfully.');
    }
}
