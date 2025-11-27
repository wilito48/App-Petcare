<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Estado de solicitud de adopción</title>
</head>
<body>
    <h2>¡Hola {{ $adoption->owner->nombre }}!</h2>
    <p>
        Tu solicitud de adopción de la mascota <b>{{ $adoption->pet->nombre }}</b> 
        ha sido <b>
            @if($adoption->estado === 'aprobada') APROBADA
            @elseif($adoption->estado === 'rechazada') RECHAZADA
            @else ACTUALIZADA
            @endif
        </b>.
    </p>
    @if($adoption->estado === 'rechazada' && $adoption->motivo_rechazo)
        <p><b>Motivo:</b> {{ $adoption->motivo_rechazo }}</p>
    @endif

    <p>
        Estado final: <b>{{ ucfirst($adoption->estado) }}</b><br>
        Fecha: {{ $adoption->fecha_resolucion ?? now()->toDateString() }}
    </p>

    <hr>
    <p>Gracias por usar Petcare :)</p>
</body>
</html>
