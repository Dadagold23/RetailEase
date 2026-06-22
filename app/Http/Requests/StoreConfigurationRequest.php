<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreConfigurationRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id' => ['required', 'exists:tenants,id'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'config_key' => ['required', 'string', 'max:255'],
            'config_value' => ['nullable', 'string'],
            'version' => ['required', 'string', 'max:50'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $tenantId = $this->input('tenant_id');
            $storeId = $this->input('store_id');

        if ($tenantId && $storeId) {
            $validStore = \App\Models\Store::where('id', $storeId)
                ->where('tenant_id', $tenantId)
                ->exists();

            if (!$validStore) {
                $validator->errors()->add('store_id', 'Selected store does not belong to the selected tenant.');
                }
            }
        });
    }
    public function getDecodedValueAttribute()
    {
        return json_decode($this->config_value, true) ?? $this->config_value;
    }

}
