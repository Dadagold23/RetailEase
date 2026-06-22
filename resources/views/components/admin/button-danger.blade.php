<button {{ $attributes->merge(['class' => 'inline-flex items-center rounded-xl bg-red-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-red-700 transition']) }}>
    {{ $slot }}
</button>
