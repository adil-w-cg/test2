@props(['messages', 'class' => ''])

@if ($messages)
    <div {{ $attributes->merge(['class' => 'invalid-feedback d-block text-danger mt-1 ' . $class]) }}>
        @foreach ((array) $messages as $message)
            <div>{{ $message }}</div>
        @endforeach
    </div>
@endif
