<div {{ $attributes->merge(['class' => 'rounded-2xl bg-white border border-slate-200 shadow-sm overflow-x-auto']) }}>
    <table class="w-full text-sm">
        {{ $slot }}
    </table>
</div>
