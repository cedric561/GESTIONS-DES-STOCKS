{{--
    Form Input Component
    Props:
    - type: text | email | password | number | tel | url | search | date | datetime-local | time | month | week | color | file | hidden
    - name: input name (required)
    - label: label text
    - value: input value
    - placeholder: placeholder text
    - required: bool
    - disabled: bool
    - readonly: bool
    - error: error message string
    - hint: helper text
    - icon: heroicon name (left icon)
    - iconRight: heroicon name (right icon)
    - autocomplete: autocomplete attribute
    - maxlength: max length
    - min: min value (for number/date)
    - max: max value (for number/date)
    - step: step value (for number)
    - class: additional classes
    - labelClass: additional classes for label
    - inputClass: additional classes for input
    - wrapperClass: additional classes for wrapper
--}}
@props([
    'type' => 'text',
    'name' => null,
    'label' => null,
    'value' => null,
    'placeholder' => '',
    'required' => false,
    'disabled' => false,
    'readonly' => false,
    'error' => null,
    'hint' => null,
    'icon' => null,
    'iconRight' => null,
    'autocomplete' => 'off',
    'maxlength' => null,
    'min' => null,
    'max' => null,
    'step' => null,
    'class' => '',
    'labelClass' => '',
    'inputClass' => '',
    'wrapperClass' => '',
])

@php
    $name = $name ?? 'input-' . uniqid();
    $id = $id ?? $name;
    $hasError = !is_null($error);
    $hasIcon = !is_null($icon);
    $hasIconRight = !is_null($iconRight);

    $inputClasses = 'block w-full rounded-lg border transition-colors focus:outline-none focus:ring-2 focus:ring-offset-0';
    $inputClasses .= ' bg-white border-gray-300';
    $inputClasses .= ' text-gray-900 placeholder-gray-400';
    $inputClasses .= ' focus:ring-blue-500 focus:border-blue-500';
    $inputClasses .= $hasError ? ' border-red-500 focus:ring-red-500 focus:border-red-500' : '';
    $inputClasses .= $disabled ? ' bg-gray-100 cursor-not-allowed' : '';
    $inputClasses .= $readonly ? ' bg-gray-50' : '';
    $inputClasses .= $hasIcon ? ' pl-10' : '';
    $inputClasses .= $hasIconRight ? ' pr-10' : '';
    $inputClasses .= ' ' . $inputClass;

    $labelClasses = 'block text-sm font-medium text-gray-700 mb-1.5';
    $labelClasses .= ' ' . $labelClass;

    $wrapperClasses = 'relative';
    $wrapperClasses .= ' ' . $wrapperClass;
@endphp

<div class="{{ $wrapperClasses }}" {{ $attributes->except(['type','name','label','value','placeholder','required','disabled','readonly','error','hint','icon','iconRight','autocomplete','maxlength','min','max','step','class','labelClass','inputClass','wrapperClass']) }}>
    @if($label)
        <label for="{{ $id }}" class="{{ $labelClasses }}">
            {{ $label }}
            @if($required)
                <span class="text-red-500 ml-1" aria-hidden="true">*</span>
            @endif
        </label>
    @endif

    <div class="relative">
        @if($hasIcon)
            <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    @switch($icon)
                        @case('user')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                            @break
                        @case('envelope')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 8l7.89 5.26a2 2 0 002.22 0L21 8M5 19h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path>
                            @break
                        @case('lock-closed')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 15v2m-6 4h12a2 2 0 002-2v-6a2 2 0 00-2-2H6a2 2 0 00-2 2v6a2 2 0 002 2zm10-10V7a4 4 0 00-8 0v4h8z"></path>
                            @break
                        @case('magnifying-glass')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M21 21l-6-6m2-5a7 7 0 11-14 0 7 7 0 0114 0z"></path>
                            @break
                        @case('phone')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 5a2 2 0 012-2h3.28a1 1 0 01.948.684l1.498 4.493a1 1 0 01-.502 1.21l-2.257 1.13a11.042 11.042 0 005.516 5.516l1.13-2.257a1 1 0 011.21-.502l4.493 1.498a1 1 0 01.684.949V19a2 2 0 01-2 2h-1C9.716 21 3 14.284 3 6V5z"></path>
                            @break
                        @case('calendar-days')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"></path>
                            @break
                        @case('currency-dollar')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 8c-1.657 0-3 .895-3 2s1.343 2 3 2 3 .895 3 2-1.343 2-3 2m0-8c1.11 0 2.08.402 2.599 1M12 8V7m0 1v8m0 0v1m0-1c-1.11 0-2.08-.402-2.599-1M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            @break
                        @case('building-store')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path>
                            @break
                        @default
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 7a4 4 0 11-8 0 4 4 0 018 0zM12 14a7 7 0 00-7 7h14a7 7 0 00-7-7z"></path>
                    @endswitch
                </svg>
            </div>
        @endif

        <input
            type="{{ $type }}"
            id="{{ $id }}"
            name="{{ $name }}"
            value="{{ old($name, $value) }}"
            placeholder="{{ $placeholder }}"
            @if($required) required @endif
            @if($disabled) disabled @endif
            @if($readonly) readonly @endif
            @if($maxlength) maxlength="{{ $maxlength }}" @endif
            @if($min !== null) min="{{ $min }}" @endif
            @if($max !== null) max="{{ $max }}" @endif
            @if($step !== null) step="{{ $step }}" @endif
            autocomplete="{{ $autocomplete }}"
            class="{{ $inputClasses }}"
            aria-invalid="{{ $hasError ? 'true' : 'false' }}"
            @if($hasError) aria-describedby="{{ $id }}-error" @endif
            @if($hint) aria-describedby="{{ $id }}-hint" @endif
            {{ $attributes->merge(['class' => $inputClasses])->except(['type','name','label','value','placeholder','required','disabled','readonly','error','hint','icon','iconRight','autocomplete','maxlength','min','max','step','class','labelClass','inputClass','wrapperClass']) }}
        />

        @if($hasIconRight)
            <div class="absolute inset-y-0 right-0 pr-3 flex items-center pointer-events-none text-gray-400">
                <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24" aria-hidden="true">
                    @switch($iconRight)
                        @case('chevron-down')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                            @break
                        @case('eye')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"></path>
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M2.458 12C3.732 7.943 7.523 5 12 5c4.478 0 8.268 2.943 9.542 7-1.274 4.057-5.064 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"></path>
                            @break
                        @case('eye-slash')
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13.875 18.825A10.05 10.05 0 0112 19c-4.478 0-8.268-2.943-9.543-7a9.97 9.97 0 011.563-3.029m5.858.908a3 3 0 114.243 4.243M9.878 9.878l4.242 4.242M9.88 9.88l-3.29-3.29m7.532 7.532l3.29 3.29M3 3l3.59 3.59m0 0A9.953 9.953 0 0112 5c4.478 0 8.268 2.943 9.543 7a10.025 10.025 0 01-4.132 5.411m0 0L21 21"></path>
                            @break
                        @default
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7"></path>
                    @endswitch
                </svg>
            </div>
        @endif
    </div>

    @if($hasError)
        <p id="{{ $id }}-error" class="mt-1.5 text-sm text-red-600" role="alert">
            {{ $error }}
        </p>
    @elseif($hint)
        <p id="{{ $id }}-hint" class="mt-1.5 text-sm text-gray-500">
            {{ $hint }}
        </p>
    @endif
</div>