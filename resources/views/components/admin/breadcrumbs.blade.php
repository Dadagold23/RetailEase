@props([
    'items' => [],
])

@if(count($items))
    <nav class="mb-4">
        <ol class="flex flex-wrap items-center gap-2 text-sm text-slate-500">
            @foreach($items as $index => $item)
                <li class="flex items-center gap-2">
                    @if(!empty($item['url']) && $index !== count($items) - 1)
                        <a href="{{ $item['url'] }}" class="hover:text-blue-600 transition">
                            {{ $item['label'] }}
                        </a>
                    @else
                        <span class="{{ $index === count($items) - 1 ? 'text-slate-800 font-medium' : '' }}">
                            {{ $item['label'] }}
                        </span>
                    @endif

                    @if($index !== count($items) - 1)
                        <span class="text-slate-400">/</span>
                    @endif
                </li>
            @endforeach
        </ol>
    </nav>
@endif
