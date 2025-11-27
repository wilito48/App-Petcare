@props([
    'header' => null,
    'shadow' => true,
    'border' => false,
])

<div {{ $attributes->merge(['class' => 'card' . ($shadow ? ' shadow' : '') . ($border ? ' border-0' : '') . ' mb-4']) }}>
    @if($header)
        <div class="card-header py-3">
            <h6 class="m-0 font-weight-bold text-primary">{{ $header }}</h6>
        </div>
    @endif
    
    <div class="card-body">
        {{ $slot }}
    </div>
</div>
