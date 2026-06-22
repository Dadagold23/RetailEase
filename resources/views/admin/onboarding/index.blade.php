@extends('layouts.admin')

@section('title', 'Onboarding Wizard')

@section('content')
<div class="bg-white rounded shadow p-6 max-w-3xl">
    <form method="POST" action="{{ route('admin.onboarding.complete') }}">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-4">
            <div>
                <label class="block mb-1 font-medium">Tenant / Business Name</label>
                <input type="text" name="tenant_name" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Primary Store Name</label>
                <input type="text" name="store_name" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Store Code</label>
                <input type="text" name="store_code" class="w-full border rounded px-3 py-2">
            </div>

            <div>
                <label class="block mb-1 font-medium">Currency</label>
                <input type="text" name="currency" value="NGN" class="w-full border rounded px-3 py-2">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium">Receipt Footer</label>
                <textarea name="receipt_footer" class="w-full border rounded px-3 py-2">Thank you for shopping with us.</textarea>
            </div>
        </div>

        <div class="mt-4">
            <button class="bg-blue-600 text-white px-4 py-2 rounded">Complete Setup</button>
        </div>
    </form>
</div>
@endsection
