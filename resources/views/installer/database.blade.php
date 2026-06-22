@extends('layouts.installer')

@section('title', 'Database Setup')

@section('steps')
    <x-installer.steps :current="3" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <h2 class="text-3xl font-bold text-slate-900">Database Setup</h2>
    <p class="mt-4 text-slate-600">Enter your database connection details.</p>

    <form method="POST" action="{{ route('install.database.save') }}" class="mt-8 space-y-5">
        @csrf

        <div class="grid grid-cols-1 md:grid-cols-2 gap-5">
            <div>
                <label class="block mb-1 font-medium text-slate-700">Database Host</label>
                <input type="text" name="db_host" value="{{ old('db_host', '127.0.0.1') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Database Port</label>
                <input type="text" name="db_port" value="{{ old('db_port', '3306') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Database Name</label>
                <input type="text" name="db_database" value="{{ old('db_database') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div>
                <label class="block mb-1 font-medium text-slate-700">Database Username</label>
                <input type="text" name="db_username" value="{{ old('db_username') }}" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>

            <div class="md:col-span-2">
                <label class="block mb-1 font-medium text-slate-700">Database Password</label>
                <input type="password" name="db_password" class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500">
            </div>
        </div>

        <div class="flex gap-3">
            <a href="{{ route('install.requirements') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
                Back
            </a>
            <button class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
                Save and Continue
            </button>
        </div>
    </form>
</div>
@endsection
