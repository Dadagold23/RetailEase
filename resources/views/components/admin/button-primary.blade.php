<button {{ $attributes->merge(['class' => 'inline-flex items-center rounded-xl bg-blue-600 px-4 py-2.5 text-sm font-semibold text-white hover:bg-blue-700 transition']) }}>
    {{ $slot }}
</button>
