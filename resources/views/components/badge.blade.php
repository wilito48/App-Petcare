@props([
    'type' => 'primary', // primary, success, danger, warning, info, secondary
    'size' => 'md', // sm, md, lg
])

@php
    $sizeClass = match($size) {
        'sm' => 'badge-sm px-2 py-1',
        'lg' => 'badge-lg px-4 py-2',
        default => 'px-3 py-2'
    };
@endphp

<span {{ $attributes->merge(['class' => "badge badge-{$type} {$sizeClass}"]) }}>
    {{ $slot }}
</span>
