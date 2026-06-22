<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class StoreTenantRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'name' => ['required', 'string', 'max:255'],
            'code' => ['required', 'string', 'max:100', 'unique:tenants,code'],
            'email' => ['nullable', 'email', 'max:255'],
            'phone' => ['nullable', 'string', 'max:30'],
            'address' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive,suspended'],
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

