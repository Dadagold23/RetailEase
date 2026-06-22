@props([
    'color' => 'slate',
])

@php
    $map = [
        'slate' => 'bg-slate-100 text-slate-700',
        'blue' => 'bg-blue-50 text-blue-700',
        'green' => 'bg-green-50 text-green-700',
        'amber' => 'bg-amber-50 text-amber-700',
        'red' => 'bg-red-50 text-red-700',
        'purple' => 'bg-purple-50 text-purple-700',
    ];

    $class = $map[$color] ?? $map['slate'];
@endphp

<span {{ $attributes->merge(['class' => "inline-flex items-center rounded-lg px-3 py-1 text-xs font-semibold {$class}"]) }}>
    {{ $slot }}
</span>
