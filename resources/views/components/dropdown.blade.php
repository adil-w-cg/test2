@props([
    'align'          => 'end',
    'width'          => '48',
    'contentClasses' => '',
])

<div class="dropdown">
    <div data-bs-toggle="dropdown" aria-expanded="false" style="cursor:pointer;">
        {{ $trigger }}
    </div>
    <ul class="dropdown-menu dropdown-menu-{{ $align }} {{ $contentClasses }}">
        {{ $content }}
    </ul>
</div>
