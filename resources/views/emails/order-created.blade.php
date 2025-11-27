<!DOCTYPE html>
<html>
<head>
    <meta charset="UTF-8">
    <title>Pedido Recibido</title>
</head>
<body style="font-family: Arial, sans-serif; line-height: 1.6; color: #333;">
    <div style="max-width: 600px; margin: 0 auto; padding: 20px; border: 1px solid #ddd;">
        <h2 style="color: #28a745;">¡Pedido Recibido!</h2>
        
        <p>Hola <strong>{{ $order->owner->nombre }}</strong>,</p>
        
        <p>Hemos recibido tu pedido <strong>#{{ $order->id }}</strong>. Te contactaremos pronto para confirmar.</p>
        
        <h3>Resumen del Pedido:</h3>
        <table style="width: 100%; border-collapse: collapse;">
            <thead>
                <tr style="background: #f8f9fa;">
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: left;">Producto</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: center;">Cant.</th>
                    <th style="padding: 10px; border: 1px solid #ddd; text-align: right;">Subtotal</th>
                </tr>
            </thead>
            <tbody>
                @foreach($order->items as $item)
                <tr>
                    <td style="padding: 10px; border: 1px solid #ddd;">{{ $item->descripcion }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: center;">{{ $item->cantidad }}</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">S/ {{ number_format($item->subtotal, 2) }}</td>
                </tr>
                @endforeach
                <tr style="background: #28a745; color: white; font-weight: bold;">
                    <td colspan="2" style="padding: 10px; border: 1px solid #ddd; text-align: right;">TOTAL:</td>
                    <td style="padding: 10px; border: 1px solid #ddd; text-align: right;">S/ {{ number_format($order->total, 2) }}</td>
                </tr>
            </tbody>
        </table>
        
        <p style="margin-top: 20px;"><strong>Método de Pago:</strong> {{ $order->metodo_pago_formatted }}</p>
        
        <p>Gracias por tu preferencia,<br><strong>Petcare</strong></p>
    </div>
</body>
</html>