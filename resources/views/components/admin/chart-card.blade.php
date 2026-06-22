@props([
    'title',
    'subtitle' => null,
    'height' => 'h-80',
])

<div class="rounded-2xl bg-white border border-slate-200 shadow-sm p-6">
    <div class="flex items-center justify-between mb-5">
        <div>
            <h2 class="text-lg font-semibold text-slate-900">{{ $title }}</h2>
            @if($subtitle)
                <p class="text-sm text-slate-500">{{ $subtitle }}</p>
            @endif
        </div>

        @if(trim($actions ?? ''))
            <div>
                {{ $actions }}
            </div>
        @endif
    </div>

    <div class="{{ $height }} rounded-2xl border border-dashed border-slate-300 bg-slate-50 flex items-center justify-center">
        @if(trim($slot))
            {{ $slot }}
        @else
            <div class="text-center">
                <p class="font-semibold text-slate-700">Chart Area</p>
                <p class="text-sm text-slate-500 mt-2">Connect Chart.js or ApexCharts here</p>
            </div>
        @endif
    </div>
</div>
