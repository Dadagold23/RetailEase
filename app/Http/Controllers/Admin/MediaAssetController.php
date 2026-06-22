<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\StoreMediaAssetRequest;
use App\Http\Requests\UpdateMediaAssetRequest;
use App\Models\MediaAsset;
use App\Models\Tenant;

class MediaAssetController extends Controller
{
    public function index()
    {
        $mediaAssets = MediaAsset::with('tenant')->latest()->paginate(15);
        return view('admin.media-assets.index', compact('mediaAssets'));
    }

    public function create()
    {
        $mediaAsset = new MediaAsset();
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.media-assets.create', compact('mediaAsset', 'tenants'));
    }

    public function store(StoreMediaAssetRequest $request)
    {
        MediaAsset::create($request->validated());

        return redirect()->route('admin.media-assets.index')->with('success', 'Media asset created successfully.');
    }

    public function show(MediaAsset $mediaAsset)
    {
        $mediaAsset->load('tenant');
        return view('admin.media-assets.show', compact('mediaAsset'));
    }

    public function edit(MediaAsset $mediaAsset)
    {
        $tenants = Tenant::orderBy('name')->get();

        return view('admin.media-assets.edit', compact('mediaAsset', 'tenants'));
    }

    public function update(UpdateMediaAssetRequest $request, MediaAsset $mediaAsset)
    {
        $mediaAsset->update($request->validated());

        return redirect()->route('admin.media-assets.index')->with('success', 'Media asset updated successfully.');
    }

    public function destroy(MediaAsset $mediaAsset)
    {
        $mediaAsset->delete();

        return redirect()->route('admin.media-assets.index')->with('success', 'Media asset deleted successfully.');
    }
}
