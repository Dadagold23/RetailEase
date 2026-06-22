@extends('layouts.installer')

@section('title', 'Installer Welcome')

@section('steps')
    <x-installer.steps :current="1" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <h2 class="text-3xl font-bold text-slate-900">Welcome to {{ config('branding.app_name') }}</h2>
    <p class="mt-4 text-slate-600 leading-8">
        This setup wizard will guide you through the installation of your RetailEase platform, including requirements check, database setup, administrator creation, and business configuration.
    </p>

    <div class="mt-8 grid grid-cols-1 md:grid-cols-3 gap-4">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">System Check</h3>
            <p class="mt-2 text-sm text-slate-500">Validate PHP, extensions, and writable folders.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">Database Setup</h3>
            <p class="mt-2 text-sm text-slate-500">Configure the database connection for RetailEase.</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">Business Setup</h3>
            <p class="mt-2 text-sm text-slate-500">Create the admin user and primary business/store settings.</p>
        </div>
    </div>

    <div class="mt-8">
        <a href="{{ route('install.requirements') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
            Start Installation
        </a>
    </div>
</div>
@endsection
