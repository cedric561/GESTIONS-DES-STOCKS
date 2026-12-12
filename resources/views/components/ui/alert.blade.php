{{--
    Alert Component
    Props:
    - variant: info | success | warning | danger | primary
    - dismissible: bool
    - icon: bool (show icon)
    - title: alert title
    - class: additional classes
--}}
@props([
    'variant' => 'info',
    'dismissible' => false,
    'icon' => true,
    'title' => null,
    'class' => '',
])

@php
    $variants = [
        'info' => [
            'bg' => 'bg-blue-50',
            'border' => 'border-blue-200',
            'text' => 'text-blue-800',
            'title' => 'text-blue-900',
            'icon' => 'text-blue-500',
            'iconSvg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
        'success' => [
            'bg' => 'bg-green-50',
            'border' => 'border-green-200',
            'text' => 'text-green-800',
            'title' => 'text-green-900',
            'icon' => 'text-green-500',
            'iconSvg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
        'warning' => [
            'bg' => 'bg-yellow-50',
            'border' => 'border-yellow-200',
            'text' => 'text-yellow-800',
            'title' => 'text-yellow-900',
            'icon' => 'text-yellow-500',
            'iconSvg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z"></path>',
        ],
        'danger' => [
            'bg' => 'bg-red-50',
            'border' => 'border-red-200',
            'text' => 'text-red-800',
            'title' => 'text-red-900',
            'icon' => 'text-red-500',
            'iconSvg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M10 14l2-2m0 0l2-2m-2 2l-2-2m2 2l2 2m7-2a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
        'primary' => [
            'bg' => 'bg-indigo-50',
            'border' => 'border-indigo-200',
            'text' => 'text-indigo-800',
            'title' => 'text-indigo-900',
            'icon' => 'text-indigo-500',
            'iconSvg' => '<path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>',
        ],
    ];

    $variantData = $variants[$variant] ?? $variants['info'];
@endphp

<div
    class="relative flex gap-3 p-4 rounded-xl border {{ $variantData['bg'] }} {{ $variantData['border'] }} {{ $class }}"
    role="alert"
    {{ $attributes->except(['variant','dismissible','icon','title','class']) }}
>
    @if($icon)
        <div class="flex-shrink-0">
            <svg class="w-5 h-5 {{ $variantData['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                {!! $variantData['iconSvg'] !!}
            </svg>
        </div>
    @endif

    <div class="flex-1 min-w-0">
        @if($title)
            <h4 class="text-sm font-semibold {{ $variantData['title'] }}">{{ $title }}</h4>
        @endif
        <div class="{{ $title ? 'mt-1' : '' }} text-sm {{ $variantData['text'] }}">
            {{ $slot }}
        </div>
    </div>

    @if($dismissible)
        <button
            type="button"
            class="flex-shrink-0 -ml-1 -mt-1 p-1 rounded-lg hover:bg-black/5 transition-colors"
            aria-label="Fermer l'alerte"
            onclick="this.closest('[role=\"alert\"]').remove()"
        >
            <svg class="w-5 h-5 {{ $variantData['icon'] }}" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
            </svg>
        </button>
    @endif
</div>