@props([
    'title' => 'Confirm Action',
    'message' => 'Are you sure you want to continue?',
    'confirmText' => 'Confirm',
    'cancelText' => 'Cancel',
])

<div x-data="{ open: false }" class="inline-block">
    <div @click="open = true">
        {{ $trigger ?? '' }}
    </div>

    <div
        x-show="open"
        x-transition
        class="fixed inset-0 z-[9998] flex items-center justify-center bg-slate-900/50 p-4"
        style="display: none;"
    >
        <div @click.away="open = false" class="w-full max-w-md rounded-2xl bg-white shadow-2xl border border-slate-200 p-6">
            <h3 class="text-xl font-bold text-slate-900">{{ $title }}</h3>
            <p class="mt-3 text-sm text-slate-600">{{ $message }}</p>

            <div class="mt-6 flex justify-end gap-3">
                <button type="button" @click="open = false" class="rounded-xl border border-slate-300 px-4 py-2 text-sm font-semibold text-slate-700 hover:bg-slate-50">
                    {{ $cancelText }}
                </button>

                <div @click="open = false">
                    {{ $slot }}
                </div>
            </div>
        </div>
    </div>
</div>
