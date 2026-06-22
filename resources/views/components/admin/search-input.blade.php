@props([
    'name' => 'search',
    'value' => '',
    'placeholder' => 'Search...',
])

<div>
    <label class="block mb-1 font-medium text-slate-700">Search</label>
    <input
        type="text"
        name="{{ $name }}"
        value="{{ $value }}"
        placeholder="{{ $placeholder }}"
        class="w-full rounded-xl border-slate-300 focus:border-blue-500 focus:ring-blue-500"
    >
</div>
