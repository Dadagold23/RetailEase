@extends('layouts.installer')

@section('title', 'Business Setup')

@section('steps')
    <x-installer.steps :current="5" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <h2 class="text-3xl font-bold text-slate-900">Business Setup</h2>
    <p class="mt-4 text-slate-600">Configure your primary business and store details.</p>

    <form method="POST" action="{{ route('install.business.save') }}" class="mt-8 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block mb-1 font-medium text-slate-700">Business Name</label>
                <input type="text" name="business_name" value="{{ old('business_name') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Primary Store Name</label>
                <input type="text" name="store_name" value="{{ old('store_name') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Store Code</label>
                <input type="text" name="store_code" value="{{ old('store_code') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Currency</label>
                <input type="text" name="currency" value="{{ old('currency', 'NGN') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium text-slate-700">Receipt Footer</label>
                <textarea name="receipt_footer" rows="4" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">{{ old('receipt_footer', 'Thank you for shopping with us.') }}</textarea>
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('install.admin') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Back
            </a>
            <button class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Save and Continue
            </button>
        </div>
    </form>
</div>
@endsection
