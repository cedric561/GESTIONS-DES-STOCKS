{{--
    Card Component
    Props:
    - title (string) - optional
    - subtitle (string) - optional
    - headerActions (slot) - optional actions in header
    - footer (slot) - optional footer content
    - class (string) - additional CSS classes
    - padded (bool) - whether to add padding to body (default: true)
--}}
@props([
    'title' => null,
    'subtitle' => null,
    'class' => '',
    'padded' => true,
])

<div class="bg-white border border-gray-200 rounded-lg shadow-sm {{ $class }}">
    @if($title || $subtitle || $attributes->get('headerActions'))
        <div class="px-4 py-3 border-b border-gray-200 flex items-center justify-between flex-wrap gap-2">
            <div>
                @if($title)
                    <h3 class="text-lg font-semibold text-gray-900">{{ $title }}</h3>
                @endif
                @if($subtitle)
                    <p class="text-sm text-gray-500 mt-0.5">{{ $subtitle }}</p>
                @endif
            </div>
            @if($attributes->get('headerActions'))
                <div class="flex items-center gap-2">
                    {{ $attributes->get('headerActions') }}
                </div>
            @endif
        </div>
    @endif

    <div class="{{ $padded ? 'p-4' : '' }}">
        {{ $slot }}
    </div>

    @if($attributes->get('footer'))
        <div class="px-4 py-3 border-t border-gray-200 flex items-center justify-end gap-2 bg-gray-50 rounded-b-lg">
            {{ $attributes->get('footer') }}
        </div>
    @endif
</div>