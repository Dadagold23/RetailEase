@props([
    'size' => 'md',
    'showText' => true,
])

@php
    $sizes = [
        'sm' => 'h-8 w-8',
        'md' => 'h-10 w-10',
        'lg' => 'h-14 w-14',
        'xl' => 'h-20 w-20',
    ];

    $logoSize = $sizes[$size] ?? $sizes['md'];
@endphp

<div {{ $attributes->merge(['class' => 'flex items-center gap-3']) }}>
    <img
        src="{{ asset(config('branding.logo_square')) }}"
        alt="{{ config('branding.app_name') }} Logo"
        class="{{ $logoSize }} object-contain"
    >

    @if($showText)
        <div>
            <h1 class="font-bold leading-tight {{ str_contains($attributes->get('class', ''), 'text-white') ? 'text-white' : 'text-slate-900' }}">
                {{ config('branding.app_name') }}
            </h1>
            <p class="text-xs {{ str_contains($attributes->get('class', ''), 'text-white') ? 'text-slate-300' : 'text-slate-500' }}">
                {{ config('branding.tagline') }}
            </p>
        </div>
    @endif
</div>
