<button {{ $attributes->merge(['class' => 'inline-flex items-center rounded-xl bg-white border border-slate-300 px-4 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 transition']) }}>
    {{ $slot }}
</button>
