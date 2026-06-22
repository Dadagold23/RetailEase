<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;

class UpdateBusinessSettingsRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'business_name' => ['required', 'string', 'max:255'],
            'business_email' => ['nullable', 'email', 'max:255'],
            'business_phone' => ['nullable', 'string', 'max:30'],
            'business_address' => ['nullable', 'string'],
            'currency' => ['required', 'string', 'max:10'],
            'tax_percent' => ['nullable', 'numeric', 'min:0'],
            'receipt_footer' => ['nullable', 'string'],
            'loyalty_enabled' => ['nullable', 'boolean'],
            'loyalty_rate' => ['nullable', 'integer', 'min:0'],
        ];
    }
}
