<div {{ $attributes->merge(['class' => 'rounded-2xl bg-white border border-slate-200 shadow-sm p-4 mb-6']) }}>
    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-4 gap-4">
        {{ $slot }}
    </div>
</div>
