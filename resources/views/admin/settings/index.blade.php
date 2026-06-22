@extends('layouts.admin')

@section('title', 'Business Settings')

@section('content')
<div class="bg-white rounded shadow p-6">
    <form method="POST" action="{{ route('admin.settings.update') }}">
        @csrf
        @method('PUT')

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Business Name</label>
                <input type="text" name="business_name" value="{{ $settings['business_name'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Business Email</label>
                <input type="email" name="business_email" value="{{ $settings['business_email'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Business Phone</label>
                <input type="text" name="business_phone" value="{{ $settings['business_phone'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Currency</label>
                <input type="text" name="currency" value="{{ $settings['currency'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Business Address</label>
                <textarea name="business_address" class="w-full border rounded px-3 py-2">{{ $settings['business_address'] }}</textarea>
            </div>

            <div>
                <label class="block mb-1 font-medium">Tax Percent</label>
                <input type="number" step="0.01" min="0" name="tax_percent" value="{{ $settings['tax_percent'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Loyalty Rate</label>
                <input type="number" min="0" name="loyalty_rate" value="{{ $settings['loyalty_rate'] }}" class="w-full border rounded px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Receipt Footer</label>
                <textarea name="receipt_footer" class="w-full border rounded px-3 py-2">{{ $settings['receipt_footer'] }}</textarea>
            </div>

            <div>
                <label class="inline-flex items-center gap-2">
                    <input type="checkbox" name="loyalty_enabled" value="1" {{ $settings['loyalty_enabled'] ? 'checked' : '' }}>
                    <span>Enable Loyalty</span>
                </label>
            </div>
        </div>

        <div class="mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Save Settings</button>
        </div>
    </form>
</div>
@endsection
