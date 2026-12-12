{{--
    Pagination Component
    Props:
    - paginator: LengthAwarePaginator instance
    - showFirstLast: bool
    - showNumbers: bool
    - numbersCount: number of page numbers to show
    - class: additional classes
--}}
@props([
    'paginator' => null,
    'showFirstLast' => true,
    'showNumbers' => true,
    'numbersCount' => 5,
    'class' => '',
])

@php
    if (!$paginator) {
        $paginator = request()->route()->parameter('paginator') ?? null;
    }

    if (!$paginator || !$paginator instanceof \Illuminate\Contracts\Pagination\LengthAwarePaginator) {
        return;
    }

    $currentPage = $paginator->currentPage();
    $lastPage = $paginator->lastPage();
    $perPage = $paginator->perPage();
    $total = $paginator->total();
    $from = $paginator->firstItem();
    $to = $paginator->lastItem();

    $window = $numbersCount;
    $start = max(1, $currentPage - floor($window / 2));
    $end = min($lastPage, $start + $window - 1);
    $start = max(1, $end - $window + 1);

    $queryParams = request()->except('page');
    $baseUrl = $paginator->path();
@endphp

<div class="flex flex-col sm:flex-row items-center justify-between gap-4 {{ $class }}" {{ $attributes->except(['paginator','showFirstLast','showNumbers','numbersCount','class']) }}>
    <div class="text-sm text-gray-700">
        Affichage de <span class="font-medium">{{ $from }}</span> à <span class="font-medium">{{ $to }}</span> sur <span class="font-medium">{{ $total }}</span> résultats
    </div>

    <nav class="flex items-center gap-1" aria-label="Pagination">
        {{-- Previous page --}}
        @if($currentPage > 1)
            <a
                href="{{ $paginator->previousPageUrl() }}"
                class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                rel="prev"
                aria-label="Page précédente"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </a>
        @else
            <span class="px-3 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed" aria-hidden="true">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"></path>
                </svg>
            </span>
        @endif

        {{-- First page --}}
        @if($showFirstLast && $start > 1)
            <a
                href="{{ $paginator->url(1) }}"
                class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                aria-label="Première page"
            >
                1
            </a>
            @if($start > 2)
                <span class="px-3 py-2 text-sm text-gray-400" aria-hidden="true">…</span>
            @endif
        @endif

        {{-- Page numbers --}}
        @if($showNumbers)
            @for($i = $start; $i <= $end; $i++)
                @if($i == $currentPage)
                    <span
                        class="px-3 py-2 text-sm font-semibold text-white bg-blue-600 border border-blue-600 rounded-lg"
                        aria-current="page"
                        aria-label="Page {{ $i }, page actuelle"
                    >
                        {{ $i }}
                    </span>
                @else
                    <a
                        href="{{ $paginator->url($i) }}"
                        class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                        aria-label="Page {{ $i }}"
                    >
                        {{ $i }}
                    </a>
                @endif
            @endfor
        @endif

        {{-- Last page --}}
        @if($showFirstLast && $end < $lastPage)
            @if($end < $lastPage - 1)
                <span class="px-3 py-2 text-sm text-gray-400" aria-hidden="true">…</span>
            @endif
            <a
                href="{{ $paginator->url($lastPage) }}"
                class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                aria-label="Dernière page"
            >
                {{ $lastPage }}
            </a>
        @endif

        {{-- Next page --}}
        @if($currentPage < $lastPage)
            <a
                href="{{ $paginator->nextPageUrl() }}"
                class="px-3 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 transition-colors"
                rel="next"
                aria-label="Page suivante"
            >
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </a>
        @else
            <span class="px-3 py-2 text-sm font-medium text-gray-300 bg-white border border-gray-200 rounded-lg cursor-not-allowed" aria-hidden="true">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 5l7 7-7 7"></path>
                </svg>
            </span>
        @endif
    </nav>

    {{-- Per page selector --}}
    <div class="flex items-center gap-2">
        <label for="per-page-select" class="text-sm text-gray-700">Par page :</label>
        <select
            id="per-page-select"
            class="px-3 py-2 text-sm text-gray-700 bg-white border border-gray-300 rounded-lg focus:outline-none focus:ring-2 focus:ring-blue-500 focus:border-blue-500"
            onchange="window.location.href = this.value"
        >
            @foreach([10, 25, 50, 100] as $option)
                @php
                    $url = $paginator->appends($queryParams)->url($currentPage);
                    $url = str_contains($url, '?') ? $url . '&per_page=' . $option : $url . '?per_page=' . $option;
                @endphp
                <option value="{{ $url }}" {{ $perPage == $option ? 'selected' : '' }}>
                    {{ $option }}
                </option>
            @endforeach
        </select>
    </div>
</div>