<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateSoftwarePackageRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id' => ['nullable', 'exists:tenants,id'],
            'name' => ['required', 'string', 'max:255'],
            'platform' => ['required', 'string', 'max:100'],
            'version' => ['required', 'string', 'max:100'],
            'file_path' => ['nullable', 'string', 'max:255'],
            'checksum' => ['nullable', 'string', 'max:255'],
            'release_notes' => ['nullable', 'string'],
            'status' => ['required', 'in:draft,released,archived'],
            'released_at' => ['nullable', 'date'],
        ];
    }
}
