<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Nuevo Pedido</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd; background: #fff3cd;">
        <h2 style="color: #856404;">🔔 Nuevo Pedido Recibido</h2>
        
        <p><strong>Pedido #{{ $order->id }}</strong></p>
        
        <p><strong>Cliente:</strong> {{ $order->owner->nombre }} {{ $order->owner->apellido_paterno }}</p>
        <p><strong>Email:</strong> {{ $order->owner->correo }}</p>
        <p><strong>Teléfono:</strong> {{ $order->owner->telefono }}</p>
        
        <p><strong>Método de Pago:</strong> {{ $order->metodo_pago_formatted }}</p>
        <p><strong>Total:</strong> S/ {{ number_format($order->total, 2) }}</p>
        
        <p><strong>Productos:</strong></p>
        <ul>
            @foreach($order->items as $item)
                <li>{{ $item->descripcion }} (x{{ $item->cantidad }})</li>
            @endforeach
        </ul>
        
        <p style="margin-top: 20px;">
            <a href="{{ route('admin.orders.show', $order) }}" style="background: #007bff; color: white; padding: 10px 20px; text-decoration: none; border-radius: 5px;">
                Ver Pedido en el Sistema
            </a>
        </p>
    </div>
</body>
</html>