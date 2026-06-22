@props([
    'title' => null,
    'subtitle' => null,
    'padding' => 'p-6',
])

<div {{ $attributes->merge(['class' => 'rounded-2xl bg-white border border-slate-200 shadow-sm']) }}>
    @if($title || $subtitle)
        <div class="px-6 pt-6">
            @if($title)
                <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
            @endif
            @if($subtitle)
                <p class="mt-1 text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>
    @endif

    <div class="{{ $padding }} {{ ($title || $subtitle) ? 'pt-4' : '' }}">
        {{ $slot }}
    </div>
</div>
