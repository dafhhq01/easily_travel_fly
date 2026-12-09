@props([
    'label' => null,
    'name' => null,
    'type' => 'text',
    'value' => null,
    'required' => false,
    'placeholder' => null,
    'hint' => null,
    'class' => null,
    'disabled' => false,
    'id' => null,
])

@php
    $inputId = $id ?? str_replace(['[', ']'], ['-', ''], $name);
    $oldValue = old($name, $value);
    $messages = $errors->get($name);
    $hasError = $messages && count((array) $messages) > 0;
    $inputClass = 'w-full bg-slate-50 border border-slate-200/60 rounded-xl px-3.5 py-2.5 text-xs font-semibold outline-none focus:bg-white focus:border-slate-900 focus:ring-4 focus:ring-slate-900/5 transition appearance-none';
    if ($hasError) {
        $inputClass .= ' border-red-300 focus:border-red-500 focus:ring-red-500/5';
    }
    if ($class) {
        $inputClass .= ' ' . $class;
    }
@endphp

<div {{ $attributes->merge(['class' => 'flex flex-col gap-1.5 ' . $class]) }}>

    @if ($label)
        <label for="{{ $inputId }}"
            class="text-[10px] font-bold text-slate-400 uppercase tracking-wider px-1 {{ $hasError ? 'text-red-600' : '' }} {{ $required ? 'font-extrabold' : '' }}">
            {{ $label }}
            @if ($required)
                <span class="ml-1 text-red-500">*</span>
            @endif
        </label>
    @endif

    <input type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $inputId }}"
        value="{{ $oldValue }}"
        placeholder="{{ $placeholder }}"
        {{ $required ? 'required' : '' }}
        {{ $disabled ? 'disabled' : '' }}
        class="{{ $inputClass }}"
        autocomplete="off">

    @if ($hint)
        <p class="text-[10px] text-slate-400 mt-0.5">{{ $hint }}</p>
    @endif

    @if ($hasError)
        <x-input-error :messages="((array) $messages)" class="mt-0.5" />
    @endif
</div>
