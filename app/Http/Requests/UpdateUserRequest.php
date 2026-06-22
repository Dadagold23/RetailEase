<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;
use Illuminate\Validation\Rules;

class UpdateUserRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        $userId = $this->route('user')->id;

        return [
            'tenant_id' => ['nullable', 'exists:tenants,id'],
            'store_id' => ['nullable', 'exists:stores,id'],
            'role_id' => ['nullable', 'exists:roles,id'],
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($userId)],
            'phone' => ['nullable', 'string', 'max:30'],
            'status' => ['required', 'in:active,inactive'],
            'password' => ['nullable', 'confirmed', Rules\Password::defaults()],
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
}
