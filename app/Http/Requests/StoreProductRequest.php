<?php

namespace App\Http\Requests;

use Illuminate\Foundation\Http\FormRequest;
use Illuminate\Validation\Rule;

class StoreProductRequest extends FormRequest
{
    public function authorize(): bool
    {
        return true;
    }

    public function rules(): array
    {
        return [
            'tenant_id' => ['required', 'exists:tenants,id'],
            'category_id' => ['nullable', 'exists:categories,id'],
            'sku' => [
                'required',
                'string',
                'max:255',
                Rule::unique('products', 'sku')->where(fn ($q) => $q->where('tenant_id', $this->tenant_id)),
            ],
            'barcode' => ['nullable', 'string', 'max:255'],
            'name' => ['required', 'string', 'max:255'],
            'description' => ['nullable', 'string'],
            'cost_price' => ['required', 'numeric', 'min:0'],
            'selling_price' => ['required', 'numeric', 'min:0'],
            'tax_rate' => ['nullable', 'numeric', 'min:0'],
            'stock_qty' => ['required', 'integer', 'min:0'],
            'image' => ['nullable', 'string', 'max:255'],
            'status' => ['required', 'in:active,inactive'],
        ];
    }

    public function withValidator($validator)
    {
        $validator->after(function ($validator) {
            $tenantId = $this->input('tenant_id');
            $categoryId = $this->input('category_id');

        if ($tenantId && $categoryId) {
            $validCategory = \App\Models\Category::where('id', $categoryId)
                ->where('tenant_id', $tenantId)
                ->exists();

        if (!$validCategory) {
                $validator->errors()->add('category_id', 'Selected category does not belong to the selected tenant.');
            }
        }
        });
    }

}
