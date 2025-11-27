@props([
    'type' => 'success', // success, danger, warning, info
    'dismissible' => true,
    'icon' => null,
])

@php
    $iconMap = [
        'success' => 'fa-check-circle',
        'danger' => 'fa-exclamation-circle',
        'warning' => 'fa-exclamation-triangle',
        'info' => 'fa-info-circle',
    ];
    $displayIcon = $icon ?? $iconMap[$type] ?? 'fa-info-circle';
@endphp

<div {{ $attributes->merge(['class' => "alert alert-{$type}" . ($dismissible ? ' alert-dismissible fade show' : '')]) }} role="alert">
    <i class="fas {{ $displayIcon }} mr-2"></i>{{ $slot }}
    
    @if($dismissible)
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    @endif
</div>
