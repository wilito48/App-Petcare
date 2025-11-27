@props([
    'title' => 'Confirmar',
    'confirmText' => 'Confirmar',
    'cancelText' => 'Cancelar',
    'confirmClass' => 'btn-danger',
    'requirePassword' => false,
])

<div {{ $attributes->merge(['class' => 'modal fade']) }} tabindex="-1" role="dialog">
    <div class="modal-dialog" role="document">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">{{ $title }}</h5>
                <button class="close" type="button" data-dismiss="modal">
                    <span>&times;</span>
                </button>
            </div>
            <div class="modal-body">
                {{ $slot }}
                
                @if($requirePassword)
                    <div class="form-group mt-3">
                        <label class="small font-weight-bold">Ingrese su contraseña:</label>
                        <input type="password" name="password" class="form-control" required>
                    </div>
                @endif
            </div>
            <div class="modal-footer">
                <button class="btn btn-secondary" type="button" data-dismiss="modal">
                    <i class="fas fa-times"></i> {{ $cancelText }}
                </button>
                <button class="btn {{ $confirmClass }}" type="submit">
                    {{ $confirmText }}
                </button>
            </div>
        </div>
    </div>
</div>
