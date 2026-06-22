<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Setting;
use App\Models\Store;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class OnboardingController extends Controller
{
    public function index()
    {
        return view('admin.onboarding.index');
    }

    public function complete(Request $request)
    {
        $validated = $request->validate([
            'tenant_name' => ['required', 'string', 'max:255'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_code' => ['required', 'string', 'max:100'],
            'currency' => ['required', 'string', 'max:10'],
            'receipt_footer' => ['nullable', 'string'],
        ]);

        DB::transaction(function () use ($validated) {
            $user = auth()->user();

            if (!$user->tenant_id) {
                $tenant = Tenant::create([
                    'name' => $validated['tenant_name'],
                    'code' => strtoupper(substr(preg_replace('/[^A-Za-z0-9]/', '', $validated['tenant_name']), 0, 8)) . rand(100, 999),
                    'status' => 'active',
                ]);

                $store = Store::create([
                    'tenant_id' => $tenant->id,
                    'name' => $validated['store_name'],
                    'code' => $validated['store_code'],
                    'country' => 'Nigeria',
                    'timezone' => 'Africa/Lagos',
                    'status' => 'active',
                ]);

                $user->update([
                    'tenant_id' => $tenant->id,
                    'store_id' => $store->id,
                ]);

                Setting::putValue($tenant->id, 'pos', 'currency', $validated['currency']);
                Setting::putValue($tenant->id, 'pos', 'receipt_footer', $validated['receipt_footer'] ?? '');
            }
        });

        return redirect()->route('admin.dashboard')->with('success', 'Onboarding completed successfully.');
    }
}
