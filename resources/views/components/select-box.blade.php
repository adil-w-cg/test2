@props([
'name',
'label' => null,
'placeholder' => 'Select Option',
'required' => false,
'extraClass' => '',
'extraLabelClass' => '',
'value' => '',
'values' => [],
'endpoint' => '',
'field1' => '',
'field2' => '',
'removeTextSelection' => false,
'optionText' => '',
'id' => null,
'form' => null
])

<div class="form-group mb-0 position-relative">
    @if($label)
    <label class="form-label {{ $extraLabelClass }}">
        {{ $label }}
        @if($required)
        <span class="text-danger">*</span>
        @endif
    </label>
    @endif

    <select
        name="{{ $name }}"
        id="{{ $id ?? $name }}"
        @if($form) form="{{ $form }}" @endif
        data-width="100%"
        @if($endpoint) data-endpoint="{{ $endpoint }}" @endif
        @if($field1) data-field1-id="{{ $field1 }}" @endif
        @if($field2) data-field2-id="{{ $field2 }}" @endif
        @if($required) required @endif
        {{ $attributes->merge([
            'class' => 'js-example-basic-single form-select w-100 ' . $extraClass . ($errors->has($name) ? ' is-invalid' : '')
        ]) }}>
        <option value="">{{ $removeTextSelection ? '' : $placeholder }}</option>

        @if(!empty($values))
        @foreach($values as $key => $data)
        <option value="{{ $key }}" {{ ($key == $value) ? 'selected' : '' }}>
            {{ $data }}
        </option>
        @endforeach
        @endif

        @if(!empty($value) && (strpos($extraClass, 'ajax-endpoint') !== false))
        <option value="{{ $value }}" selected>{{ $optionText }}</option>
        @endif
    </select>

    @error($name)
    <div class="invalid-feedback d-block">{{ $message }}</div>
    @enderror
    <div class="invalid-feedback-custom text-danger small mt-1" style="display:none;"></div>
</div>