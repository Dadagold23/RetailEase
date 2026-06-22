<div {{ $attributes->merge(['class' => 'rounded-2xl bg-white border border-slate-200 shadow-sm p-4 mb-6 flex flex-col lg:flex-row lg:items-center lg:justify-between gap-4']) }}>
    <div>
        {{ $left ?? '' }}
    </div>

    <div class="flex flex-wrap gap-3">
        {{ $slot }}
    </div>
</div>
