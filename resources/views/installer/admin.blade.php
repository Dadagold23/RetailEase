@extends('layouts.installer')

@section('title', 'Admin Account Setup')

@section('steps')
    <x-installer.steps :current="4" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <h2 class="text-3xl font-bold text-slate-900">Admin Account</h2>
    <p class="mt-4 text-slate-600">Create the first administrator account for RetailEase.</p>

    <form method="POST" action="{{ route('install.admin.save') }}" class="mt-8 space-y-5">
        @csrf

        <div>
            <label class="block mb-1 font-medium text-slate-700">Full Name</label>
            <input type="text" name="name" value="{{ old('name') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div>
            <label class="block mb-1 font-medium text-slate-700">Email Address</label>
            <input type="email" name="email" value="{{ old('email') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
        </div>

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block mb-1 font-medium text-slate-700">Password</label>
                <input type="password" name="password" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Confirm Password</label>
                <input type="password" name="password_confirmation" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('install.database') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Back
            </a>
            <button class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Save and Continue
            </button>
        </div>
    </form>
</div>
@endsection
