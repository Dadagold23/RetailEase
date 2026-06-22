@props([
    'title',
    'value',
    'change' => null,
    'direction' => 'up',
    'accent' => 'blue',
])

@php
    $accentMap = [
        'blue' => 'bg-blue-50 text-blue-600',
        'green' => 'bg-green-50 text-green-600',
        'amber' => 'bg-amber-50 text-amber-600',
        'red' => 'bg-red-50 text-red-600',
        'purple' => 'bg-purple-50 text-purple-600',
        'slate' => 'bg-slate-100 text-slate-700',
    ];

    $changeClass = match($direction) {
        'up' => 'text-green-600 bg-green-50',
        'down' => 'text-red-600 bg-red-50',
        default => 'text-slate-600 bg-slate-100',
    };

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

    @if($change)
        <div class="mt-4 inline-flex items-center rounded-lg px-3 py-1 text-xs font-semibold {{ $changeClass }}">
            @if($direction === 'up')
                ↑
            @elseif($direction === 'down')
                ↓
            @else
                →
            @endif
            <span class="ml-1">{{ $change }}</span>
        </div>
    @endif
</div>
