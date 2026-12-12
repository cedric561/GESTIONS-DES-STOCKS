{{--
    Empty State Component
    Props:
    - icon: heroicon name or 'custom'
    - iconSvg: custom SVG path (when icon='custom')
    - title: main title
    - description: description text
    - action: action button/link [{ label, url?, onclick?, variant?, icon? }]
    - secondaryAction: secondary action button/link
    - illustration: illustration type (default | search | filter | no-data | no-connection | forbidden)
    - class: additional classes
    - centered: bool
--}}
@props([
    'icon' => null,
    'iconSvg' => null,
    'title' => 'Aucune donnée',
    'description' => 'Il n\'y a rien à afficher pour le moment.',
    'action' => null,
    'secondaryAction' => null,
    'illustration' => 'default',
    'class' => '',
    'centered' => true,
])

@php
    $illustrations = [
        'default' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>',
        'search' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>',
        'filter' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M3 4a1 1 0 011-1h16a1 1 0 011 1v2.586a1 1 0 01-.293.707l-6.414 6.414a1 1 0 00-.293.707V17a1 1 0 01-1 1H6a1 1 0 01-1-1v-2.586a1 1 0 00-.293-.707L3.293 7.293A1 1 0 013 6.586V4z"></path>',
        'no-data' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>',
        'no-connection' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 5.636l-3.536 3.536m0 5.656l3.536 3.536M9.172 9.172L5.636 5.636m3.536 9.192l-3.536 3.536M21 12a9 9 0 11-18 0 9 9 0 0118 0zm-5 0a4 4 0 11-8 0 4 4 0 018 0z"></path>',
        'forbidden' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636"></path>',
    ];

    $illustrationSvg = $iconSvg ?? ($icon ? null : ($illustrations[$illustration] ?? $illustrations['default']));

    $wrapperClasses = 'flex flex-col items-center';
    $wrapperClasses .= $centered ? ' mx-auto text-center' : '';
    $wrapperClasses .= ' ' . $class;
@endphp

<div class="{{ $wrapperClasses }}" {{ $attributes->except(['icon','iconSvg','title','description','action','secondaryAction','illustration','class','centered']) }}>
    <div class="mb-6">
        @if($icon)
            <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                @switch($icon)
                    @case('inbox')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M20 13V6a2 2 0 00-2-2H6a2 2 0 00-2 2v7m16 0v5a2 2 0 01-2 2H6a2 2 0 01-2-2v-5m16 0h-2.586a1 1 0 00-.707.293l-2.414 2.414a1 1 0 01-.707.293h-3.172a1 1 0 01-.707-.293l-2.414-2.414A1 1 0 006.586 13H4"></path>
                        @break
                    @case('shopping-bag')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z"></path>
                        @break
                    @case('users')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z"></path>
                        @break
                    @case('document-text')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                        @break
                    @case('chart-bar')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z"></path>
                        @break
                    @case('cog')
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37 2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065z"></path>
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                        @break
                    @default
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.5" d="M9 12h6m-6 4h6m2 5H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z"></path>
                @endswitch
            </svg>
        @elseif($illustrationSvg)
            <svg class="w-16 h-16 text-gray-300 mx-auto" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                {!! $illustrationSvg !!}
            </svg>
        @endif
    </div>

    <h3 class="text-lg font-semibold text-gray-900 mb-2">{{ $title }}</h3>

    <p class="text-gray-500 max-w-sm mb-6">{{ $description }}</p>

    <div class="flex flex-col sm:flex-row gap-3 w-full max-w-sm">
        @if($action)
            @php
                $actionVariant = $action['variant'] ?? 'primary';
                $actionIcon = $action['icon'] ?? null;
            @endphp

            @if($action['url'])
                <a
                    href="{{ $action['url'] }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $actionVariant === 'primary' ? 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500' : ($actionVariant === 'secondary' ? 'bg-gray-100 text-gray-900 hover:bg-gray-200 focus:ring-gray-500' : ($actionVariant === 'danger' ? 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500' : ($actionVariant === 'success' ? 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500' : 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500'))) }}"
                    {{ $attributes->merge(['class' => '']) }}
                >
                    @if($actionIcon)
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            @switch($actionIcon)
                                @case('plus')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    @break
                                @case('arrow-right')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    @break
                                @case('magnifying-glass')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    @break
                                @default
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            @endswitch
                        </svg>
                    @endif
                    {{ $action['label'] }}
                </a>
            @elseif($action['onclick'])
                <button
                    type="button"
                    onclick="{{ $action['onclick'] }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $actionVariant === 'primary' ? 'bg-blue-600 text-white hover:bg-blue-700 focus:ring-blue-500' : ($actionVariant === 'secondary' ? 'bg-gray-100 text-gray-900 hover:bg-gray-200 focus:ring-gray-500' : ($actionVariant === 'danger' ? 'bg-red-600 text-white hover:bg-red-700 focus:ring-red-500' : ($actionVariant === 'success' ? 'bg-green-600 text-white hover:bg-green-700 focus:ring-green-500' : 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500'))) }}"
                    {{ $attributes->merge(['class' => '']) }}
                >
                    @if($actionIcon)
                        <svg class="w-4 h-4 mr-2" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                            @switch($actionIcon)
                                @case('plus')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                                    @break
                                @case('arrow-right')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17 8l4 4m0 0l-4 4m4-4H3"></path>
                                    @break
                                @case('magnifying-glass')
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                                    @break
                                @default
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 4v16m8-8H4"></path>
                            @endswitch
                        </svg>
                    @endif
                    {{ $action['label'] }}
                </button>
            @endif
        @endif

        @if($secondaryAction)
            @php
                $secondaryVariant = $secondaryAction['variant'] ?? 'ghost';
            @endphp

            @if($secondaryAction['url'])
                <a
                    href="{{ $secondaryAction['url'] }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $secondaryVariant === 'ghost' ? 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500' : ($secondaryVariant === 'outline' ? 'bg-transparent border border-gray-300 text-gray-700 hover:bg-gray-50 focus:ring-gray-500' : 'bg-gray-100 text-gray-900 hover:bg-gray-200 focus:ring-gray-500') }}"
                    {{ $attributes->merge(['class' => '']) }}
                >
                    {{ $secondaryAction['label'] }}
                </a>
            @elseif($secondaryAction['onclick'])
                <button
                    type="button"
                    onclick="{{ $secondaryAction['onclick'] }}"
                    class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium rounded-lg transition-colors focus:outline-none focus:ring-2 focus:ring-offset-2 {{ $secondaryVariant === 'ghost' ? 'bg-transparent text-gray-700 hover:bg-gray-100 focus:ring-gray-500' : ($secondaryVariant === 'outline' ? 'bg-transparent border border-gray-300 text-gray-700 hover:bg-gray-50 focus:ring-gray-500' : 'bg-gray-100 text-gray-900 hover:bg-gray-200 focus:ring-gray-500') }}"
                    {{ $attributes->merge(['class' => '']) }}
                >
                    {{ $secondaryAction['label'] }}
                </button>
            @endif
        @endif
    </div>
</div>