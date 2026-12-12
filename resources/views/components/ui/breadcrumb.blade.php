{{--
    Breadcrumb Component
    Props:
    - items: array of breadcrumb items [{ label, url?, active? }]
    - separator: separator icon (default: chevron-right)
    - class: additional classes
--}}
@props([
    'items' => [],
    'separator' => 'chevron-right',
    'class' => '',
])

@php
    $separators = [
        'chevron-right' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>',
        'chevron-double' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 5l7 7-7 7"></path>',
        'slash' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 15l-6-6m6 6l-6 6"></path>',
        'arrow' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 12h14M12 5l7 7-7 7"></path>',
    ];

    $separatorSvg = $separators[$separator] ?? $separators['chevron-right'];
@endphp

<nav class="flex items-center space-x-2 text-sm {{ $class }}" aria-label="Fil d'Ariane" {{ $attributes->except(['items','separator','class']) }}>
    <ol class="flex items-center space-x-2" role="list">
        @foreach($items as $index => $item)
            @php
                $isLast = $loop->last;
                $isActive = $item['active'] ?? $isLast;
            @endphp

            <li class="flex items-center" {{ $isActive ? 'aria-current="page"' : '' }}>
                @if(!$isFirst = $loop->first)
                    <svg class="w-4 h-4 text-gray-400 flex-shrink-0" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                        {!! $separatorSvg !!}
                    </svg>
                @endif

                @if($item['url'] && !$isActive)
                    <a
                        href="{{ $item['url'] }}"
                        class="text-gray-500 hover:text-gray-900 transition-colors font-medium"
                        {{ $attributes->merge(['class' => '']) }}
                    >
                        {{ $item['label'] }}
                    </a>
                @else
                    <span class="text-gray-900 font-medium">{{ $item['label'] }}</span>
                @endif
            </li>
        @endforeach
    </ol>
</nav>