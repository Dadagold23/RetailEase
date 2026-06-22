<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateIntegrationEndpointRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id' => ['nullable', 'exists:tenants,id'],
            'provider' => ['required', 'string', 'max:255'],
            'endpoint_url' => ['required', 'url', 'max:255'],
            'auth_type' => ['nullable', 'string', 'max:100'],
            'credentials_json' => ['nullable', 'string'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }
}
