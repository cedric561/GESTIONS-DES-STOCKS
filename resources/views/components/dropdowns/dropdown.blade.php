{{--
    Dropdown Component
    Props:
    - trigger: button | link | custom
    - triggerContent: content for trigger (when not using slot)
    - align: left | right
    - offset: number (pixels from trigger)
    - closeOnClick: bool
    - closeOnEscape: bool
    - class: additional classes for dropdown menu
    - triggerClass: additional classes for trigger
--}}
@props([
    'trigger' => 'button',
    'triggerContent' => null,
    'align' => 'right',
    'offset' => 8,
    'closeOnClick' => true,
    'closeOnEscape' => true,
    'class' => '',
    'triggerClass' => '',
])

@php
    $id = $id ?? 'dropdown-' . uniqid();
    $alignClass = $align === 'left' ? 'left-0' : 'right-0';
@endphp

<div class="relative inline-block text-left" {{ $attributes->except(['trigger','triggerContent','align','offset','closeOnClick','closeOnEscape','class','triggerClass']) }}>
    @if($trigger === 'button')
        <button
            type="button"
            id="{{ $id }}-trigger"
            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 bg-white border border-gray-300 rounded-lg hover:bg-gray-50 focus:outline-none focus:ring-2 focus:ring-blue-500 focus:ring-offset-2 transition-colors {{ $triggerClass }}"
            aria-expanded="false"
            aria-haspopup="true"
            aria-controls="{{ $id }}-menu"
            data-dropdown-trigger="{{ $id }}"
        >
            {{ $triggerContent ?? $slot }}
            <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </button>
    @elseif($trigger === 'link')
        <a
            href="#"
            id="{{ $id }}-trigger"
            class="inline-flex items-center justify-center px-4 py-2 text-sm font-medium text-gray-700 hover:text-blue-600 transition-colors {{ $triggerClass }}"
            aria-expanded="false"
            aria-haspopup="true"
            aria-controls="{{ $id }}-menu"
            data-dropdown-trigger="{{ $id }}"
        >
            {{ $triggerContent ?? $slot }}
            <svg class="ml-2 -mr-1 w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
            </svg>
        </a>
    @else
        <div
            id="{{ $id }}-trigger"
            class="inline-flex items-center {{ $triggerClass }}"
            aria-expanded="false"
            aria-haspopup="true"
            aria-controls="{{ $id }}-menu"
            data-dropdown-trigger="{{ $id }}"
        >
            {{ $triggerContent ?? $slot }}
        </div>
    @endif

    <div
        id="{{ $id }}-menu"
        class="hidden absolute z-50 mt-2 min-w-[160px] bg-white rounded-lg shadow-lg border border-gray-200 py-1 text-base {{ $alignClass }} {{ $class }}"
        role="menu"
        aria-orientation="vertical"
        aria-labelledby="{{ $id }}-trigger"
        data-dropdown-menu="{{ $id }}"
        style="margin-top: {{ $offset }}px;"
    >
        {{ $menu }}
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const dropdownId = '{{ $id }}';
    const trigger = document.getElementById(dropdownId + '-trigger');
    const menu = document.getElementById(dropdownId + '-menu');

    if (!trigger || !menu) return;

    let isOpen = false;

    function openDropdown() {
        menu.classList.remove('hidden');
        trigger.setAttribute('aria-expanded', 'true');
        isOpen = true;

        // Position the dropdown
        positionDropdown();

        // Focus first menu item
        const firstItem = menu.querySelector('[role="menuitem"]');
        if (firstItem) firstItem.focus();

        // Add event listeners
        document.addEventListener('click', handleClickOutside);
        document.addEventListener('keydown', handleKeydown);
    }

    function closeDropdown() {
        menu.classList.add('hidden');
        trigger.setAttribute('aria-expanded', 'false');
        isOpen = false;

        // Remove event listeners
        document.removeEventListener('click', handleClickOutside);
        document.removeEventListener('keydown', handleKeydown);

        // Return focus to trigger
        trigger.focus();
    }

    function toggleDropdown() {
        if (isOpen) {
            closeDropdown();
        } else {
            openDropdown();
        }
    }

    function positionDropdown() {
        const triggerRect = trigger.getBoundingClientRect();
        const menuRect = menu.getBoundingClientRect();
        const viewportWidth = window.innerWidth;
        const viewportHeight = window.innerHeight;

        // Reset positioning
        menu.style.left = '';
        menu.style.right = '';
        menu.style.top = '';
        menu.style.bottom = '';

        const align = '{{ $align }}';
        const offset = {{ $offset }};

        if (align === 'left') {
            menu.style.left = '0';
            if (triggerRect.left + menuRect.width > viewportWidth) {
                menu.style.left = 'auto';
                menu.style.right = '0';
            }
        } else {
            menu.style.right = '0';
            if (triggerRect.right - menuRect.width < 0) {
                menu.style.right = 'auto';
                menu.style.left = '0';
            }
        }

        // Vertical positioning
        const spaceBelow = viewportHeight - triggerRect.bottom;
        if (spaceBelow < menuRect.height && triggerRect.top > menuRect.height) {
            menu.style.top = 'auto';
            menu.style.bottom = '100%';
            menu.style.marginBottom = offset + 'px';
            menu.style.marginTop = '0';
        } else {
            menu.style.top = '100%';
            menu.style.marginTop = offset + 'px';
            menu.style.bottom = 'auto';
            menu.style.marginBottom = '0';
        }
    }

    function handleClickOutside(event) {
        if (!trigger.contains(event.target) && !menu.contains(event.target)) {
            if ({{ $closeOnClick ? 'true' : 'false' }}) {
                closeDropdown();
            }
        }
    }

    function handleKeydown(event) {
        if (event.key === 'Escape') {
            if ({{ $closeOnEscape ? 'true' : 'false' }}) {
                closeDropdown();
            }
        } else if (event.key === 'Tab') {
            const focusableItems = menu.querySelectorAll('[role="menuitem"]:not([disabled])');
            const firstItem = focusableItems[0];
            const lastItem = focusableItems[focusableItems.length - 1];

            if (event.shiftKey && document.activeElement === firstItem) {
                event.preventDefault();
                lastItem?.focus();
            } else if (!event.shiftKey && document.activeElement === lastItem) {
                event.preventDefault();
                firstItem?.focus();
            }
        } else if (event.key === 'ArrowDown') {
            event.preventDefault();
            const focusableItems = Array.from(menu.querySelectorAll('[role="menuitem"]:not([disabled])'));
            const currentIndex = focusableItems.indexOf(document.activeElement);
            const nextIndex = (currentIndex + 1) % focusableItems.length;
            focusableItems[nextIndex]?.focus();
        } else if (event.key === 'ArrowUp') {
            event.preventDefault();
            const focusableItems = Array.from(menu.querySelectorAll('[role="menuitem"]:not([disabled])'));
            const currentIndex = focusableItems.indexOf(document.activeElement);
            const prevIndex = (currentIndex - 1 + focusableItems.length) % focusableItems.length;
            focusableItems[prevIndex]?.focus();
        } else if (event.key === 'Home') {
            event.preventDefault();
            menu.querySelector('[role="menuitem"]:not([disabled])')?.focus();
        } else if (event.key === 'End') {
            event.preventDefault();
            const focusableItems = menu.querySelectorAll('[role="menuitem"]:not([disabled])');
            focusableItems[focusableItems.length - 1]?.focus();
        }
    }

    // Trigger click
    trigger.addEventListener('click', function(event) {
        event.preventDefault();
        event.stopPropagation();
        toggleDropdown();
    });

    // Handle menu item clicks
    menu.addEventListener('click', function(event) {
        const item = event.target.closest('[role="menuitem"]');
        if (item && {{ $closeOnClick ? 'true' : 'false' }}) {
            closeDropdown();
        }
    });

    // Expose API
    window.Dropdown = window.Dropdown || {};
    window.Dropdown[dropdownId] = { open: openDropdown, close: closeDropdown, toggle: toggleDropdown };
});
</script>
@endpush