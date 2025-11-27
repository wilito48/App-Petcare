<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Actualización de Pedido</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd;">
        @if($order->estado === 'aprobado')
            <h2 style="color: #28a745;">¡Pedido Aprobado!</h2>
            <p>Hola <strong>{{ $order->owner->nombre }}</strong>,</p>
            <p>Tu pedido <strong>#{{ $order->id }}</strong> ha sido <strong>aprobado</strong>.</p>
            <p>Puedes pasar a recogerlo en nuestra tienda.</p>
        @elseif($order->estado === 'rechazado')
            <h2 style="color: #dc3545;">Pedido Rechazado</h2>
            <p>Hola <strong>{{ $order->owner->nombre }}</strong>,</p>
            <p>Lamentamos informarte que tu pedido <strong>#{{ $order->id }}</strong> ha sido rechazado.</p>
            @if($order->motivo_rechazo)
                <p><strong>Motivo:</strong> {{ $order->motivo_rechazo }}</p>
            @endif
        @endif
        
        <p><strong>Total del Pedido:</strong> S/ {{ number_format($order->total, 2) }}</p>
        
        <p>Si tienes alguna consulta, no dudes en contactarnos.</p>
        
        <p>Saludos,<br><strong>Petcare</strong></p>
    </div>
</body>
</html>