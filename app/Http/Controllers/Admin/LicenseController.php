<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreLicenseRequest;
use App\Http\Requests\UpdateLicenseRequest;
use App\Models\License;
use App\Models\Tenant;

class LicenseController extends Controller
{
    public function index()
    {
        $licenses = License::with('tenant')->latest()->paginate(10);
        return view('admin.licenses.index', compact('licenses'));
    }

    public function create()
{
    $tenants = Tenant::orderBy('name')->get();
    $license = new License();

    return view('admin.licenses.create', compact('tenants', 'license'));
}


    public function store(StoreLicenseRequest $request)
    {
        License::create($request->validated());

        return redirect()
            ->route('admin.licenses.index')
            ->with('success', 'License created successfully.');
    }

    public function show(License $license)
    {
        $license->load('tenant');
        return view('admin.licenses.show', compact('license'));
    }

    public function edit(License $license)
{
    $tenants = Tenant::orderBy('name')->get();

    return view('admin.licenses.edit', compact('license', 'tenants'));
}

    public function update(UpdateLicenseRequest $request, License $license)
    {
        $license->update($request->validated());

        return redirect()
            ->route('admin.licenses.index')
            ->with('success', 'License updated successfully.');
    }

    public function destroy(License $license)
    {
        $license->delete();

        return redirect()
            ->route('admin.licenses.index')
            ->with('success', 'License deleted successfully.');
    }
}
