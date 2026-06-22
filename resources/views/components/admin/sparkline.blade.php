@props([
    'color' => 'blue',
])

@php
    $map = [
        'blue' => 'stroke-blue-500',
        'green' => 'stroke-green-500',
        'amber' => 'stroke-amber-500',
        'red' => 'stroke-red-500',
        'purple' => 'stroke-purple-500',
    ];

    $stroke = $map[$color] ?? $map['blue'];
@endphp

<div class="mt-4">
    <svg viewBox="0 0 100 30" class="w-full h-10">
        <polyline
            fill="none"
            stroke-width="3"
            class="{{ $stroke }}"
            points="0,25 15,18 30,20 45,10 60,14 75,8 100,12"
        />
    </svg>
</div>
