@php
    $soles = fn($n) => 'S/ ' . number_format((float) $n, 2);
    $statusColor = match($sale->estado) {
        'Completada', 'Pagada' => '#28a745',
        'Pendiente'            => '#ffc107',
        'Anulada'              => '#dc3545',
        default                => '#6c757d',
    };
    $blue = '#3d5afe';
@endphp
<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <title>Venta #{{ $sale->id }} - Petcare</title>
    <style>
        @page { margin: 17mm; }
        body { font-family: DejaVu Sans, Arial, Helvetica, sans-serif; font-size: 13.2px; color: #21254c; }
        .container { width: 100%; max-width: 740px; margin: 0 auto; }
        .subtitle { font-weight:700; font-size:15.5px; color: {{ $blue }}; margin-top:12px; margin-bottom:7px; }
        .box { border:1.3px solid #e4e8f6; border-radius:12px; margin-bottom:15.5px; padding:12px 17px; background:#fff; }
        .box-table { padding:7px 10px 11px 10px; }
        .table { width:100%; border-collapse:collapse; margin:0; }
        th, td { padding:9px 7px; border-bottom:1px solid #e7eaef; }
        th { background: {{ $blue }}; color:#fff; font-size:13.5px; font-weight:700; text-align:center; }
        td { text-align:center; }
        td.left { text-align:left; }
        tfoot td { font-weight:700; background:#fafaff; }
        .subtotal-row td, .impuestos-row td { color:#21254c; }
        .total-row td { color:{{ $blue }}; font-size:17px; }
        .footer { color:#8a91b8; font-size:11.5px; margin-top:24px; }
        .label { color:#7180c7; font-weight:600; }
        .value { color:#1e244d; font-weight:700; }
    </style>
</head>
<body>
<div class="container">

    {{-- Header en tabla para alineación perfecta PDF --}}
    <table width="100%" style="border:none; margin-bottom:10px;">
        <tr>
            {{-- Logo + info empresa --}}
            <td style="width:61%; border:none; vertical-align:top;">
                <div style="display:flex; align-items:center; gap:15px;">
                    <img src="{{ $logoPath }}" alt="Logo empresa" style="height:62px; max-width:120px;">
                    <div style="display:flex; flex-direction:column;">
                        <small><strong>RUC:</strong> {{ $company->ruc ?? '—' }}<br></small>
                        <small><strong>Dirección:</strong> {{ $company->direccion ?? '' }}<br></small>
                        <small><strong>Teléfono:</strong> {{ $company->telefono ?? '' }}</small>
                    </div>
                </div>
            </td>

            {{-- Nota de venta + estado --}}
            <td style="width:39%; border:none; vertical-align:top; text-align:right;">
                <div style="font-size:13px;">
                    <b>Nota de Venta Interna:</b> NV-{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}<br>
                    <b>Fecha:</b> {{ optional($sale->created_at)->format('d/m/Y H:i') }}<br>
                    <b>Usuario:</b> {{ optional($sale->user)->name ?? '—' }}
                </div>
                <div style="margin-top:7px;">
                    <span style="
                        display:inline-block;
                        min-width:76px;
                        padding:5px 17px;
                        font-size:13px;
                        font-weight:600;
                        text-align:center;
                        color:#fff;
                        border-radius:16px;
                        background:{{ $statusColor }};
                    ">
                        {{ mb_strtoupper($sale->estado) }}
                    </span>
                </div>
            </td>
        </tr>
    </table>

    <hr style="border:none; border-top:1.5px solid {{ $blue }}; margin-top:0; margin-bottom:17px;">

    {{-- Cliente --}}
    <div class="box" style="padding-bottom:7px;">
        <span class="subtitle">Datos del cliente</span>
        <table style="width:100%;">
            <tr>
                <td class="label" style="width:25%;">Cliente</td>
                <td class="value" style="width:25%;">{{ $sale->cliente_nombre ?? '—' }}</td>
                <td class="label" style="width:25%;">Documento</td>
                <td class="value" style="width:25%;">{{ $sale->cliente_doc ?? '—' }}</td>
            </tr>
        </table>
    </div>

    {{-- Detalle --}}
    <div class="box box-table">
        <span class="subtitle">Detalle de la venta</span>
        <table class="table">
            <thead>
                <tr>
                    <th style="width:32%;">Producto</th>
                    <th style="width:11%;">Unidad</th>
                    <th style="width:13%;">PU (sin IGV)</th>
                    <th style="width:8%;">Cant.</th>
                    <th style="width:10%;">IGV %</th>
                    <th style="width:13%;">Impuesto</th>
                    <th style="width:13%;">Total línea</th>
                </tr>
            </thead>
            <tbody>
            @forelse($sale->items as $it)
                <tr>
                    <td class="left">{{ $it->descripcion }}</td>
                    <td>{{ $it->unidad }}</td>
                    <td>{{ $soles($it->precio_unitario) }}</td>
                    <td>{{ (int) $it->cantidad }}</td>
                    <td>{{ rtrim(rtrim(number_format((float)$it->impuesto_pct,2), '0'), '.') }}%</td>
                    <td>{{ $soles($it->impuesto_monto) }}</td>
                    <td style="font-weight:700;">{{ $soles($it->total_linea) }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="7" style="text-align:center; color:#888">No hay ítems en esta venta.</td>
                </tr>
            @endforelse
            </tbody>
            <tfoot>
                <tr class="subtotal-row">
                    <td colspan="5"></td>
                    <td class="label">Subtotal</td>
                    <td class="value">{{ $soles($sale->subtotal) }}</td>
                </tr>
                <tr class="impuestos-row">
                    <td colspan="5"></td>
                    <td class="label">Impuestos</td>
                    <td class="value">{{ $soles($sale->impuestos) }}</td>
                </tr>
                <tr class="total-row">
                    <td colspan="5"></td>
                    <td class="label">TOTAL</td>
                    <td class="value">{{ $soles($sale->total) }}</td>
                </tr>
            </tfoot>
        </table>
        <div class="footer">
            Este documento es informativo y no sustituye un comprobante electrónico autorizado por SUNAT.
        </div>
    </div>

</div>
</body>
</html>
