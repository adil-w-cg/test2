@props([
'name',
'id' => null,
'value' => '',
'label' => '',
'extraLabelClass' => '',
'rows' => 3,
'required' => false,
'divStyle' => '',
'form' => null
])

<div class="form-group text-area-div" style="{{ $divStyle }}">

    @php
    $textareaId = $id ?? $name;
    @endphp

    @if($label)
    <label for="{{ $textareaId }}" class="form-label {{ $extraLabelClass }}">
        {{ $label }}
        @if($required)
        <span class="text-danger">*</span>
        @endif
    </label>
    @endif

    <textarea
        {{ $attributes->merge([
            'class' => 'form-control mb-3 tinymceExample',
            'name' => $name,
            'id' => $textareaId,
            'rows' => $rows,
            'form' => $form
        ]) }}
        {{ $required ? 'required' : '' }}>{!! $value ?? '' !!}</textarea>

    @error($name)
    <div class="text text-danger">{{ $message }}</div>
    @enderror

    <div class="invalid-feedback-custom text-danger small mt-1" style="display:none;"></div>
</div>