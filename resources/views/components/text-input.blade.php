@props([
    'type'           => 'text',
    'name',
    'id'             => null,
    'label'          => '',
    'placeholder'    => '',
    'value'          => '',
    'required'       => false,
    'disabled'       => false,
    'extraClass'     => '',
    'extraLabelClass'=> '',
    'group'          => false,
])

@php
$inputId = $id ?? $name;
$extraLabelClass = $extraLabelClass ?? '';
@endphp

<div>
    @if(!$group)
    <label {{ $attributes->only('for')->merge(['class' => 'form-label '.$extraLabelClass]) }}>
        {{ $label }}
        @if($required)
        <span class="text-danger">*</span>
        @endif
    </label>
    <input
        {{ $disabled ? 'disabled' : '' }}
        {{ $required ? 'required' : '' }}
        type="{{ $type }}"
        name="{{ $name }}"
        id="{{ $inputId }}"
        placeholder="{{ $placeholder }}"
        value="{{ $value }}"
        autocomplete="off"
        {!! $attributes->except(['for'])->merge(['class' => 'form-control '.$extraClass.($errors->has($name) ? ' is-invalid' : '')]) !!}
    >
    @else
    <div class="input-group mb-3 mt-3">
        {{ $icon ?? '' }}
        <input
            {{ $disabled ? 'disabled' : '' }}
            {{ $required ? 'required' : '' }}
            type="{{ $type }}"
            name="{{ $name }}"
            id="{{ $inputId }}"
            placeholder="{{ $placeholder }}"
            value="{{ $value }}"
            autocomplete="off"
            {!! $attributes->except(['for'])->merge(['class' => 'form-control '.$extraClass.($errors->has($name) ? ' is-invalid' : '')]) !!}
        >
    </div>
    @endif
    @error($name)
    <div class="text text-danger mb-3">{{ $message }}</div>
    @enderror
    <div class="invalid-feedback-custom text-danger small mt-1" style="display:none;"></div>
</div>
