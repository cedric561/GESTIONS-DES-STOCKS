{{--
    Badge Component
    Props:
    - variant: default | primary | secondary | success | warning | danger | info | gray
    - size: sm | md | lg
    - dot: bool (show colored dot indicator)
    - class: additional classes
--}}
@props([
    'variant' => 'default',
    'size' => 'md',
    'dot' => false,
    'class' => '',
])

@php
    $variants = [
        'default' => 'bg-gray-100 text-gray-800',
        'primary' => 'bg-blue-100 text-blue-800',
        'secondary' => 'bg-gray-100 text-gray-800',
        'success' => 'bg-green-100 text-green-800',
        'warning' => 'bg-yellow-100 text-yellow-800',
        'danger' => 'bg-red-100 text-red-800',
        'info' => 'bg-cyan-100 text-cyan-800',
        'gray' => 'bg-gray-100 text-gray-800',
    ];

    $dotColors = [
        'default' => 'bg-gray-400',
        'primary' => 'bg-blue-500',
        'secondary' => 'bg-gray-400',
        'success' => 'bg-green-500',
        'warning' => 'bg-yellow-500',
        'danger' => 'bg-red-500',
        'info' => 'bg-cyan-500',
        'gray' => 'bg-gray-400',
    ];

    $sizes = [
        'sm' => 'px-2 py-0.5 text-xs gap-1',
        'md' => 'px-2.5 py-1 text-xs gap-1.5',
        'lg' => 'px-3 py-1.5 text-sm gap-2',
    ];

    $variantClass = $variants[$variant] ?? $variants['default'];
    $dotColor = $dotColors[$variant] ?? $dotColors['default'];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<span
    class="inline-flex items-center font-medium rounded-full {{ $variantClass }} {{ $sizeClass }} {{ $class }}"
    {{ $attributes->except(['variant','size','dot','class']) }}
>
    @if($dot)
        <span class="w-1.5 h-1.5 rounded-full {{ $dotColor }} flex-shrink-0" aria-hidden="true"></span>
    @endif
    {{ $slot }}
</span>