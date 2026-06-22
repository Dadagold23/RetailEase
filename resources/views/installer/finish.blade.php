@extends('layouts.installer')

@section('title', 'Installation Complete')

@section('steps')
    <x-installer.steps :current="6" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <div class="text-center">
        <div class="mx-auto h-20 w-20 rounded-full bg-green-100 flex items-center justify-center text-green-600 text-3xl font-bold">
            ✓
        </div>

        <h2 class="mt-6 text-3xl font-bold text-slate-900">Installation Complete</h2>
        <p class="mt-4 text-slate-600 leading-8 max-w-2xl mx-auto">
            RetailEase setup information has been collected successfully. The next implementation step is to write the environment file, run migrations, seed the system, create the admin account, and finalize store configuration.
        </p>
    </div>

    <div class="mt-10 grid grid-cols-1 md:grid-cols-3 gap-5">
        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">Database</h3>
            <p class="mt-2 text-sm text-slate-500">{{ $database['db_database'] ?? 'Not set' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">Admin</h3>
            <p class="mt-2 text-sm text-slate-500">{{ $admin['email'] ?? 'Not set' }}</p>
        </div>

        <div class="rounded-2xl border border-slate-200 bg-slate-50 p-5">
            <h3 class="font-semibold text-slate-800">Business</h3>
            <p class="mt-2 text-sm text-slate-500">{{ $business['business_name'] ?? 'Not set' }}</p>
        </div>
    </div>

    <div class="mt-8 flex flex-wrap gap-3 justify-center">
        <form method="POST" action="{{ route('install.run') }}">
            @csrf
            <button class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Run Installation
            </button>
        </form>

        <a href="{{ route('install.welcome') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Restart Setup
        </a>
    </div>
</div>
@endsection
