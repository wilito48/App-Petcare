<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Boleta de Venta #{{ $sale->id }}</title>
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }
        body {
            font-family: 'DejaVu Sans', Arial, sans-serif;
            font-size: 11px;
            color: #333;
            line-height: 1.4;
        }
        .container {
            padding: 20px;
        }
        .header {
            border-bottom: 2px solid #2c3e50;
            padding-bottom: 15px;
            margin-bottom: 20px;
        }
        .header-top {
            display: table;
            width: 100%;
            margin-bottom: 10px;
        }
        .logo {
            display: table-cell;
            width: 25%;
            vertical-align: middle;
        }
        .logo img {
            max-width: 80px;
            max-height: 80px;
        }
        .company-info {
            display: table-cell;
            width: 50%;
            vertical-align: middle;
            padding-left: 15px;
        }
        .company-name {
            font-size: 16px;
            font-weight: bold;
            color: #2c3e50;
            margin-bottom: 3px;
        }
        .company-details {
            font-size: 9px;
            color: #666;
            line-height: 1.5;
        }
        .invoice-box {
            display: table-cell;
            width: 25%;
            vertical-align: middle;
            text-align: right;
        }
        .invoice-title {
            background: #3498db;
            color: white;
            padding: 8px 12px;
            font-size: 14px;
            font-weight: bold;
            border-radius: 3px;
            margin-bottom: 5px;
        }
        .invoice-number {
            font-size: 12px;
            font-weight: bold;
            color: #2c3e50;
        }
        .section {
            margin-bottom: 20px;
        }
        .section-title {
            background: #ecf0f1;
            padding: 6px 10px;
            font-weight: bold;
            font-size: 11px;
            color: #2c3e50;
            margin-bottom: 10px;
            border-left: 3px solid #3498db;
        }
        .info-grid {
            display: table;
            width: 100%;
            margin-bottom: 15px;
        }
        .info-row {
            display: table-row;
        }
        .info-label {
            display: table-cell;
            width: 30%;
            padding: 4px 0;
            font-weight: bold;
            color: #555;
        }
        .info-value {
            display: table-cell;
            padding: 4px 0;
            color: #333;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 15px;
        }
        th {
            background: #34495e;
            color: white;
            padding: 8px 6px;
            text-align: left;
            font-size: 10px;
            font-weight: bold;
        }
        td {
            padding: 6px;
            border-bottom: 1px solid #ecf0f1;
        }
        tr:hover {
            background: #f8f9fa;
        }
        .text-right {
            text-align: right;
        }
        .text-center {
            text-align: center;
        }
        .totals {
            float: right;
            width: 40%;
            margin-top: 10px;
        }
        .total-row {
            display: table;
            width: 100%;
            padding: 5px 0;
        }
        .total-label {
            display: table-cell;
            text-align: right;
            padding-right: 15px;
            font-weight: bold;
            color: #555;
        }
        .total-value {
            display: table-cell;
            text-align: right;
            width: 100px;
        }
        .grand-total {
            border-top: 2px solid #2c3e50;
            padding-top: 8px;
            margin-top: 5px;
        }
        .grand-total .total-label {
            font-size: 13px;
            color: #2c3e50;
        }
        .grand-total .total-value {
            font-size: 14px;
            font-weight: bold;
            color: #27ae60;
        }
        .footer {
            margin-top: 30px;
            padding-top: 15px;
            border-top: 1px solid #ecf0f1;
            text-align: center;
            font-size: 9px;
            color: #7f8c8d;
        }
        .badge {
            display: inline-block;
            padding: 3px 8px;
            border-radius: 3px;
            font-size: 9px;
            font-weight: bold;
        }
        .badge-success {
            background: #27ae60;
            color: white;
        }
        .badge-warning {
            background: #f39c12;
            color: white;
        }
        .clearfix::after {
            content: "";
            display: table;
            clear: both;
        }
    </style>
</head>
<body>
    <div class="container">
        {{-- Header --}}
        <div class="header">
            <div class="header-top">
                <div class="logo">
                    @if($company && $company->logo && file_exists(public_path('storage/'.$company->logo)))
                        <img src="{{ public_path('storage/'.$company->logo) }}" alt="Logo">
                    @else
                        <img src="{{ public_path('img/logo-default/petcare.png') }}" alt="Logo">
                    @endif
                </div>
                <div class="company-info">
                    <div class="company-name">{{ $company->nombre ?? 'Petcare Veterinaria' }}</div>
                    <div class="company-details">
                        <strong>RUC:</strong> {{ $company->ruc ?? '---' }}<br>
                        <strong>Dirección:</strong> {{ $company->direccion ?? '---' }}<br>
                        <strong>Teléfono:</strong> {{ $company->telefono ?? '---' }}
                    </div>
                </div>
                <div class="invoice-box">
                    <div class="invoice-title">BOLETA DE VENTA</div>
                    <div class="invoice-number">N° {{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</div>
                </div>
            </div>
        </div>

        {{-- Información del Cliente --}}
        <div class="section">
            <div class="section-title">DATOS DEL CLIENTE</div>
            <div class="info-grid">
                <div class="info-row">
                    <div class="info-label">Cliente:</div>
                    <div class="info-value">{{ $sale->cliente_nombre ?? 'Cliente General' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Documento:</div>
                    <div class="info-value">{{ $sale->cliente_doc ?? '---' }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Fecha de Emisión:</div>
                    <div class="info-value">{{ $sale->created_at->format('d/m/Y H:i') }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Método de Pago:</div>
                    <div class="info-value">{{ strtoupper($sale->metodo_pago) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Canal:</div>
                    <div class="info-value">{{ ucfirst($sale->canal) }}</div>
                </div>
                <div class="info-row">
                    <div class="info-label">Estado:</div>
                    <div class="info-value">
                        @if($sale->estado === 'COMPLETADA')
                            <span class="badge badge-success">COMPLETADA</span>
                        @else
                            <span class="badge badge-warning">{{ $sale->estado }}</span>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        {{-- Detalle de Productos --}}
        <div class="section">
            <div class="section-title">DETALLE DE PRODUCTOS</div>
            <table>
                <thead>
                    <tr>
                        <th style="width: 10%;">CANT.</th>
                        <th style="width: 40%;">DESCRIPCIÓN</th>
                        <th style="width: 12%;" class="text-center">UNIDAD</th>
                        <th style="width: 13%;" class="text-right">P. UNIT.</th>
                        <th style="width: 10%;" class="text-center">IGV %</th>
                        <th style="width: 15%;" class="text-right">TOTAL</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach($sale->items as $item)
                    <tr>
                        <td class="text-center">{{ (int) $item->cantidad }}</td>
                        <td>{{ $item->descripcion }}</td>
                        <td class="text-center">{{ ucfirst($item->unidad) }}</td>
                        <td class="text-right">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                        <td class="text-center">{{ number_format($item->impuesto_pct, 0) }}%</td>
                        <td class="text-right"><strong>S/ {{ number_format($item->total_linea, 2) }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
            </table>
        </div>

        {{-- Totales --}}
        <div class="clearfix">
            <div class="totals">
                <div class="total-row">
                    <div class="total-label">Subtotal:</div>
                    <div class="total-value">S/ {{ number_format($sale->subtotal, 2) }}</div>
                </div>
                <div class="total-row">
                    <div class="total-label">IGV (18%):</div>
                    <div class="total-value">S/ {{ number_format($sale->impuestos, 2) }}</div>
                </div>
                <div class="total-row grand-total">
                    <div class="total-label">TOTAL:</div>
                    <div class="total-value">S/ {{ number_format($sale->total, 2) }}</div>
                </div>
            </div>
        </div>

        {{-- Footer --}}
        <div class="footer">
            <p><strong>¡Gracias por su compra!</strong></p>
            <p>Este documento es una representación impresa de la boleta electrónica.</p>
            <p>Generado el {{ now()->format('d/m/Y H:i:s') }}</p>
        </div>
    </div>
</body>
</html>
