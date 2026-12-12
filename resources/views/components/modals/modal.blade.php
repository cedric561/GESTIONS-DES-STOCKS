{{--
    Modal Component
    Props:
    - id: unique identifier (required)
    - title: modal title
    - size: sm | md | lg | xl | full
    - closeable: bool (show close button)
    - backdrop: bool (show backdrop)
    - closeOnBackdropClick: bool
    - class: additional classes
    - headerClass: additional classes for header
    - bodyClass: additional classes for body
    - footerClass: additional classes for footer
--}}
@props([
    'id' => null,
    'title' => '',
    'size' => 'md',
    'closeable' => true,
    'backdrop' => true,
    'closeOnBackdropClick' => true,
    'class' => '',
    'headerClass' => '',
    'bodyClass' => '',
    'footerClass' => '',
])

@php
    $id = $id ?? 'modal-' . uniqid();
    $sizes = [
        'sm' => 'max-w-sm',
        'md' => 'max-w-md',
        'lg' => 'max-w-lg',
        'xl' => 'max-w-xl',
        '2xl' => 'max-w-2xl',
        '3xl' => 'max-w-3xl',
        '4xl' => 'max-w-4xl',
        'full' => 'max-w-full mx-4',
    ];
    $sizeClass = $sizes[$size] ?? $sizes['md'];
@endphp

<div
    id="{{ $id }}"
    class="fixed inset-0 z-50 overflow-y-auto hidden"
    role="dialog"
    aria-modal="true"
    aria-labelledby="{{ $id }}-title"
    {{ $attributes->except(['id','title','size','closeable','backdrop','closeOnBackdropClick','class','headerClass','bodyClass','footerClass']) }}
>
    @if($backdrop)
        <div
            class="fixed inset-0 bg-gray-500 bg-opacity-75 transition-opacity"
            aria-hidden="true"
            {{ $closeOnBackdropClick ? 'wire:click="$dispatch(\'close-modal\', \'' . $id . '\')"' : '' }}
            data-modal-backdrop="{{ $id }}"
        ></div>
    @endif

    <div class="flex min-h-full items-center justify-center p-4 text-center">
        <div
            class="relative w-full {{ $sizeClass }} transform overflow-hidden rounded-2xl bg-white text-left align-middle shadow-xl transition-all {{ $class }}"
            role="document"
        >
            @if($title || $closeable)
                <div class="flex items-center justify-between px-6 py-4 border-b border-gray-200 {{ $headerClass }}">
                    @if($title)
                        <h3
                            id="{{ $id }}-title"
                            class="text-lg font-semibold text-gray-900"
                        >
                            {{ $title }}
                        </h3>
                    @endif
                    @if($closeable)
                        <button
                            type="button"
                            class="text-gray-400 hover:text-gray-500 focus:outline-none focus:ring-2 focus:ring-blue-500 rounded-lg p-1 transition-colors"
                            aria-label="Fermer"
                            data-modal-close="{{ $id }}"
                        >
                            <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M6 18L18 6M6 6l12 12"></path>
                            </svg>
                        </button>
                    @endif
                </div>
            @endif

            <div class="px-6 py-4 overflow-y-auto {{ $bodyClass }}">
                {{ $slot }}
            </div>

            @isset($footer)
                <div class="px-6 py-4 border-t border-gray-200 flex items-center justify-end gap-3 {{ $footerClass }}">
                    {{ $footer }}
                </div>
            @endisset
        </div>
    </div>
</div>

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const modal = document.getElementById('{{ $id }}');
    if (!modal) return;

    // Close on Escape key
    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && !modal.classList.contains('hidden')) {
            closeModal('{{ $id }}');
        }
    });

    // Close button listeners
    modal.querySelectorAll('[data-modal-close="{{ $id }}"]').forEach(btn => {
        btn.addEventListener('click', () => closeModal('{{ $id }}'));
    });

    // Backdrop click listener
    if ({{ $closeOnBackdropClick ? 'true' : 'false' }}) {
        document.querySelector('[data-modal-backdrop="{{ $id }}"]')?.addEventListener('click', () => closeModal('{{ $id }}'));
    }
});

function openModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.remove('hidden');
        document.body.style.overflow = 'hidden';
        // Focus first focusable element
        const focusable = modal.querySelector('button, [href], input, select, textarea, [tabindex]:not([tabindex="-1"])');
        if (focusable) focusable.focus();
    }
}

function closeModal(id) {
    const modal = document.getElementById(id);
    if (modal) {
        modal.classList.add('hidden');
        document.body.style.overflow = '';
    }
}

// Global close function for Alpine-free usage
window.Modal = { open: openModal, close: closeModal };
</script>
@endpush