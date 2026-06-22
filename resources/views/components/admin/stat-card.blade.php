@props([
    'title',
    'value',
    'hint' => null,
    'accent' => 'blue',
])

@php
    $accentMap = [
        'blue' => 'bg-blue-50 text-blue-600',
        'green' => 'bg-green-50 text-green-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'red' => 'bg-red-50 text-red-600',
        'slate' => 'bg-slate-100 text-slate-700',
    ];

    $accentClass = $accentMap[$accent] ?? $accentMap['blue'];
@endphp

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-5">
    <div class="flex items-start justify-between">
        <div>
            <p class="text-sm font-medium text-slate-500">{{ $title }}</p>
            <p class="mt-3 text-3xl font-bold text-slate-900">{{ $value }}</p>
        </div>

        <div class="h-12 w-12 rounded-2xl flex items-center justify-center font-bold {{ $accentClass }}">
            {{ strtoupper(substr($title, 0, 1)) }}
        </div>
    </div>

    @if($hint)
        <p class="mt-4 text-xs text-slate-400">{{ $hint }}</p>
    @endif
</div>
