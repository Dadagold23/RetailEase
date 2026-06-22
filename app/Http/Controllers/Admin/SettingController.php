<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateBusinessSettingsRequest;
use App\Models\Setting;

class SettingController extends Controller
{
    public function index()
    {
        $tenantId = auth()->user()->tenant_id;

        $settings = [
            'business_name' => Setting::getValue($tenantId, 'business', 'business_name', 'RetailEase Business'),
            'business_email' => Setting::getValue($tenantId, 'business', 'business_email'),
            'business_phone' => Setting::getValue($tenantId, 'business', 'business_phone'),
            'business_address' => Setting::getValue($tenantId, 'business', 'business_address'),
            'currency' => Setting::getValue($tenantId, 'pos', 'currency', 'NGN'),
            'tax_percent' => Setting::getValue($tenantId, 'pos', 'tax_percent', '7.5'),
            'receipt_footer' => Setting::getValue($tenantId, 'pos', 'receipt_footer', 'Thank you for shopping with us.'),
            'loyalty_enabled' => Setting::getValue($tenantId, 'loyalty', 'enabled', '1'),
            'loyalty_rate' => Setting::getValue($tenantId, 'loyalty', 'rate', '1'),
        ];

        return view('admin.settings.index', compact('settings'));
    }

    public function update(UpdateBusinessSettingsRequest $request)
    {
        $tenantId = auth()->user()->tenant_id;
        $data = $request->validated();

        Setting::putValue($tenantId, 'business', 'business_name', $data['business_name']);
        Setting::putValue($tenantId, 'business', 'business_email', $data['business_email'] ?? '');
        Setting::putValue($tenantId, 'business', 'business_phone', $data['business_phone'] ?? '');
        Setting::putValue($tenantId, 'business', 'business_address', $data['business_address'] ?? '');

        Setting::putValue($tenantId, 'pos', 'currency', $data['currency']);
        Setting::putValue($tenantId, 'pos', 'tax_percent', $data['tax_percent'] ?? '0');
        Setting::putValue($tenantId, 'pos', 'receipt_footer', $data['receipt_footer'] ?? '');

        Setting::putValue($tenantId, 'loyalty', 'enabled', !empty($data['loyalty_enabled']) ? '1' : '0');
        Setting::putValue($tenantId, 'loyalty', 'rate', $data['loyalty_rate'] ?? '1');

        return back()->with('success', 'Settings updated successfully.');
    }
}
