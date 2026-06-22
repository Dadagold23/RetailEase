@extends('layouts.installer')

@section('title', 'Requirements Check')

@section('steps')
    <x-installer.steps :current="2" />
@endsection

@section('content')
<div class="rounded-3xl bg-white border border-slate-200 shadow-xl p-8 md:p-10">
    <h2 class="text-3xl font-bold text-slate-900">Requirements Check</h2>
    <p class="mt-4 text-slate-600">Make sure your server environment is ready for RetailEase.</p>

    <div class="mt-8 space-y-3">
        @foreach($requirements as $label => $passed)
            <div class="flex items-center justify-between rounded-2xl border border-slate-200 px-5 py-4">
                <span class="font-medium text-slate-700">{{ $label }}</span>
                @if($passed)
                    <x-admin.badge color="green">Passed</x-admin.badge>
                @else
                    <x-admin.badge color="red">Failed</x-admin.badge>
                @endif
            </div>
        @endforeach
    </div>

    <div class="mt-8 flex gap-3">
        <a href="{{ route('install.welcome') }}" class="inline-flex items-center rounded-xl bg-white border border-slate-300 px-5 py-3 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition">
            Back
        </a>
        <a href="{{ route('install.database') }}" class="inline-flex items-center rounded-xl bg-blue-600 px-5 py-3 text-sm font-semibold text-white hover:bg-blue-700 transition">
            Continue
        </a>
    </div>
</div>
@endsection
