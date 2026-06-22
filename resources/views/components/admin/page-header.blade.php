@props([
    'title',
    'subtitle' => null,
])

<div class="flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4 mb-6">
    <div>
        <h1 class="text-2xl md:text-3xl font-bold text-slate-900">{{ $title }}</h1>
        @if($subtitle)
            <p class="mt-1 text-sm md:text-base text-slate-500">{{ $subtitle }}</p>
        @endif
    </div>

    @if(trim($slot))
        <div class="flex flex-wrap gap-3">
            {{ $slot }}
        </div>
    @endif
</div>
