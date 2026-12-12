{{-- Stat Card Component --}}
@props([
    'title',
    'value',
    'subtitle' => null,
    'icon' => '',
    'bgColor' => 'bg-blue-100',
    'iconColor' => 'text-blue-600',
    'trend' => null,
    'trendLabel' => null,
])



<div class="bg-white dark:bg-gray-800 rounded-xl border border-gray-200 dark:border-gray-700 p-6 shadow-sm hover:shadow-md transition-shadow duration-200">
    <div class="flex items-start justify-between">
        <div class="flex-1 min-w-0">
            <p class="text-sm font-medium text-gray-500 dark:text-gray-400 truncate">{{ $title }}</p>
            <div class="mt-2">
                <p class="text-3xl font-bold text-gray-900 dark:text-white">{{ $value }}</p>
               @if (!empty($subtitle))
                    <p class="text-sm text-gray-500 dark:text-gray-400 mt-1">{{ $subtitle }}</p>
                @endif
            </div>
        </div>
        <div class="flex-shrink-0 ml-4">
            <div class="flex items-center justify-center w-12 h-12 rounded-lg {{ $bgColor }} {{ $iconColor }}">
                {{ $icon }}
            </div>
        </div>
    </div>

    @if ($trend !== null)
        <div class="mt-4 flex items-center">
            <span class="text-sm font-medium {{ $trend >= 0 ? 'text-green-600 dark:text-green-400' : 'text-red-600 dark:text-red-400' }}">
                @if ($trend >= 0)
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M5 10l7-7m0 0l7 7m-7-7v18"></path>
                    </svg>
                @else
                    <svg class="inline w-4 h-4 mr-1" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 14l-7 7m0 0l-7-7m7 7V3"></path>
                    </svg>
                @endif
                {{ abs($trend) }}%
            </span>
            <span class="ml-2 text-sm text-gray-500 dark:text-gray-400">vs {{ $trendPeriod ?? 'mois dernier' }}</span>
        </div>
    @endif
</div>
