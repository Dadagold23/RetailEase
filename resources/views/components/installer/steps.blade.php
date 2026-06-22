@props([
    'current' => 1,
])

@php
    $steps = [
        1 => 'Welcome',
        2 => 'Requirements',
        3 => 'Database',
        4 => 'Admin Account',
        5 => 'Business Setup',
        6 => 'Finish',
    ];
@endphp

<div class="space-y-3">
    @foreach($steps as $number => $label)
        <div class="flex items-center gap-3">
            <div class="h-9 w-9 rounded-full flex items-center justify-center text-sm font-bold
                {{ $current === $number ? 'bg-blue-600 text-white' : ($current > $number ? 'bg-green-500 text-white' : 'bg-white/10 text-slate-300 border border-white/10') }}">
                {{ $number }}
            </div>
            <div class="{{ $current === $number ? 'text-white font-semibold' : 'text-slate-300' }}">
                {{ $label }}
            </div>
        </div>
    @endforeach
</div>
