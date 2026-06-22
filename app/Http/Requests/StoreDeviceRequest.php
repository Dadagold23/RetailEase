<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use App\Models\Store;

class StoreDeviceRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id' => ['required', 'exists:tenants,id'],
            'store_id' => ['required', 'exists:stores,id'],
            'device_name' => ['required', 'string', 'max:255'],
            'device_code' => ['required', 'string', 'max:100', 'unique:devices,device_code'],
            'device_type' => ['required', 'in:pos,kiosk,oms,dmd,server,other'],
            'serial_number' => ['required', 'string', 'max:255', 'unique:devices,serial_number'],
            'app_version' => ['nullable', 'string', 'max:100'],
            'ip_address' => ['nullable', 'string', 'max:45'],
            'mac_address' => ['nullable', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive,blocked'],
        ];
    }
    public function withValidator($validator)
{
    $validator->after(function ($validator) {
        $tenantId = $this->input('tenant_id');
        $storeId = $this->input('store_id');

        if ($tenantId && $storeId) {
            $validStore = Store::where('id', $storeId)
                ->where('tenant_id', $tenantId)
                ->exists();

            if (!$validStore) {
                $validator->errors()->add('store_id', 'Selected store does not belong to the selected tenant.');
            }
        }
    });
}
}



