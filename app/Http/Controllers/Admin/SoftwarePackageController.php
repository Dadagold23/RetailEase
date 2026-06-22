<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreSoftwarePackageRequest;
use App\Http\Requests\UpdateSoftwarePackageRequest;
use App\Models\SoftwarePackage;
use App\Models\Tenant;

class SoftwarePackageController extends Controller
{
    public function index()
    {
        $softwarePackages = SoftwarePackage::with('tenant')->latest()->paginate(15);
        return view('admin.software-packages.index', compact('softwarePackages'));
    }

    public function create()
    {
        $softwarePackage = new SoftwarePackage();
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.software-packages.create', compact('softwarePackage', 'tenants'));
    }

    public function store(StoreSoftwarePackageRequest $request)
    {
        SoftwarePackage::create($request->validated());

        return redirect()->route('admin.software-packages.index')->with('success', 'Software package created successfully.');
    }

    public function show(SoftwarePackage $softwarePackage)
    {
        $softwarePackage->load('tenant');
        return view('admin.software-packages.show', compact('softwarePackage'));
    }

    public function edit(SoftwarePackage $softwarePackage)
    {
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.software-packages.edit', compact('softwarePackage', 'tenants'));
    }

    public function update(UpdateSoftwarePackageRequest $request, SoftwarePackage $softwarePackage)
    {
        $softwarePackage->update($request->validated());

        return redirect()->route('admin.software-packages.index')->with('success', 'Software package updated successfully.');
    }

    public function destroy(SoftwarePackage $softwarePackage)
    {
        $softwarePackage->delete();

        return redirect()->route('admin.software-packages.index')->with('success', 'Software package deleted successfully.');
    }
}
