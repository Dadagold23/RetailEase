@props([
    'title' => 'No records found',
    'message' => 'There is nothing to display right now.',
])

<div class="rounded-2xl border border-slate-200 bg-slate-50 px-6 py-10 text-center">
    <div class="mx-auto mb-4 h-14 w-14 rounded-2xl bg-slate-200 flex items-center justify-center text-slate-500 font-bold">
        Ø
    </div>
    <h3 class="text-lg font-semibold text-slate-800">{{ $title }}</h3>
    <p class="mt-2 text-sm text-slate-500">{{ $message }}</p>

    @if(trim($slot))
        <div class="mt-5 flex justify-center">
            {{ $slot }}
        </div>
    @endif
</div>
