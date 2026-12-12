{{--
    Stat Card Component for Dashboard
    Props:
    - label (string) - required
    - value (string|number) - required
    - icon (string) - heroicon name (optional)
    - iconColor (string) - color class for icon (default: blue)
    - trend (string) - optional trend text (e.g. "+12%")
    - trendColor (string) - green for positive, red for negative, gray for neutral
    - link (string) - optional URL to make card clickable
--}}
@props([
    'label' => '',
    'value' => '0',
    'icon' => null,
    'iconColor' => 'blue',
    'trend' => null,
    'trendColor' => 'gray',
    'link' => null,
])

@php
    $iconColors = [
        'blue' => 'bg-blue-100 text-blue-600',
        'green' => 'bg-green-100 text-green-600',
        'yellow' => 'bg-yellow-100 text-yellow-600',
        'red' => 'bg-red-100 text-red-600',
        'purple' => 'bg-purple-100 text-purple-600',
        'gray' => 'bg-gray-100 text-gray-600',
    ];

    $trendColors = [
        'green' => 'text-green-600',
        'red' => 'text-red-600',
        'gray' => 'text-gray-500',
    ];

    $iconClass = $iconColors[$iconColor] ?? $iconColors['blue'];
    $trendClass = $trendColors[$trendColor] ?? $trendColors['gray'];
@endphp

@if($link)
    <a href="{{ $link }}" class="block hover:opacity-90 transition-opacity">
@endif

<div class="bg-white border border-gray-200 rounded-lg shadow-sm p-5 hover:shadow-md transition-shadow">
    <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-500 truncate">{{ $label }}</p>
            <p class="mt-1 text-2xl font-bold text-gray-900 truncate">{{ $value }}</p>
            @if($trend)
                <p class="mt-2 text-sm font-medium {{ $trendClass }} flex items-center gap-1">
                    @if($trendColor === 'green')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                        </svg>
                    @elseif($trendColor === 'red')
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                        </svg>
                    @endif
                    {{ $trend }}
                </p>
            @endif
        </div>

        @if($icon)
            <div class="flex-shrink-0 ml-4 w-12 h-12 rounded-lg {{ $iconClass }} flex items-center justify-center">
                {{-- Icon will be passed via slot or we can use a generic approach --}}
                {{ $slot ?? '' }}
            </div>
        @endif
    </div>
</div>

@if($link)
    </a>
@endif