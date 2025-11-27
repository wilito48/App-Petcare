@php
  $soles = fn($n) => 'S/ ' . number_format((float) $n, 2);

  $statusColor = match($sale->estado) {
    'Completada', 'Pagada' => '#28a745',
    'Pendiente'            => '#ffc107',
    'Anulada'              => '#dc3545',
    default                => '#6c757d',
  };
  $orientation = $orientation ?? 'portrait';
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
  <meta charset="UTF-8">
  <title>Venta #{{ $sale->id }} - Petcare</title>
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <style>
    @page {
      @if($orientation === 'landscape')
        size: A4 landscape;
      @else
        size: A4 portrait;
      @endif
      margin: 16mm;
    }
    :root {
      --primary: #466ff5;
      --text: #19213a;
      --muted: #7b809a;
      --border: #e6e8ef;
      --alt: #f7f9fc;
    }
    html, body { margin:0; padding:0; color:var(--text); background:#fff; font: 13px/1.45 'DejaVu Sans', Roboto, Arial; }
    body { -webkit-print-color-adjust:exact; print-color-adjust:exact; }

    .sheet { max-width: 850px; margin: 0 auto 20px; }
    .header { display: flex; justify-content: space-between; align-items: center; border-bottom:2.5px solid var(--primary); padding-bottom:20px; margin-bottom: 24px; gap:12px; }
    .brand { display:flex; align-items:center; gap:13px; }
    .brand img { height:52px;width:auto; border-radius:14px; box-shadow:0 3px 10px 0 #e3ebff; }
    .brand h1 { margin:0; font-size:1.35rem; color:var(--primary); font-weight:800; letter-spacing:0.03em;}
    .brand small { color:var(--muted); display:block;}
    .meta { text-align:right; font-size:13px;}
    .badge {
      display:inline-block; padding:3.5px 11px; border-radius:999px; font-weight:700;
      color:#fff; background:{{ $statusColor }}; font-size:0.98em; letter-spacing:0.03em;
      box-shadow: 0 0 6px 0 #e8efff;
    }
    .section { border:1.6px solid var(--border); border-radius:10px; padding:13px 16px; margin-bottom:15px; box-shadow:0 3px 12px 0 rgba(90,110,183,0.03);}
    .section-title { margin:0 0 11px; font-weight:800; font-size:15px; color:var(--primary);}
    .grid-2 { display:grid; grid-template-columns: 1fr 1fr; gap:18px; }
    .label { color:var(--muted); font-weight:600; font-size:13px; margin-bottom:3px; }
    .value { color:#19213a; font-weight:700; font-size:14.2px;}
    table { width:100%; border-collapse:collapse; margin:0;}
    thead th {
      background:linear-gradient(100deg,#466ff5 0%,#9eaefc 100%);
      color:#fff; font-weight:800; font-size:1.04em;
      border:1px solid var(--border); padding:10px 8px; text-align:center; letter-spacing:.05em;
    }
    tbody td {
      padding:9px 8px; border:1px solid var(--border); vertical-align: middle; font-size:13px;
      background:#fff;
      text-align:center;
    }
    .desc { text-align:left;}
    tbody tr:nth-child(odd) td { background:var(--alt); }
    tfoot th, tfoot td {
      background:#f4f6fb; padding:11px 8px; border:1px solid var(--border);
      font-size:1.02em; letter-spacing:.03em; font-weight:800;
    }
    .grand { font-size:17px; color:var(--primary); }
    .small-msg { margin-top:7px; color:var(--muted); font-size:11px; }
    .nowrap { white-space:nowrap; }
    .actions { margin:18px auto 18px; display:flex; gap:9px; justify-content:flex-end; }
    .btn { padding: 9px 15px; border-radius:9px; border:1.2px solid var(--border); background:#fff; color:#2a345a; text-decoration:none; font-size:14px; }
    .btn.primary { background:var(--primary); color:#fff; border:none; font-weight:700;}
    .btn:hover { background:#ecefff; color:var(--primary); }
    .btn.primary:hover { background:#224abe; }
    @media (max-width: 600px) {
      .header, .section, .actions { flex-direction:column; gap:13px; text-align:center;}
      .grid-2 { grid-template-columns: 1fr; }
      .sheet { padding: 7px; }
    }
    @media print { .actions { display:none !important; } a[href]:after { content: none !important; } }
  </style>
</head>
<body>

<div class="actions">
  <a href="{{ route('sale.index') }}" class="btn">Volver</a>
  @php $toggle = $orientation === 'landscape' ? 'portrait' : 'landscape'; @endphp
  <a href="{{ route('sale.pdf', $sale) }}?o={{ $toggle }}" class="btn">PDF {{ $toggle === 'landscape' ? 'Horizontal' : 'Vertical' }}</a>
  <a href="{{ route('sale.pdf', $sale) }}?o={{ $orientation }}" class="btn">Descargar PDF</a>
  <button onclick="window.print()" class="btn primary">Imprimir</button>
</div>

<div class="sheet">
  {{-- Header --}}
  <div class="header">
    <div class="brand">
      <img src="{{ $logoPath }}" alt="Logo empresa">
      <div>
        <small><strong>RUC:</strong> {{ $company->ruc ?? '—' }}</small>
        <small><strong>Dirección:</strong> {{ $company->direccion ?? '' }}</small>
        <small><strong>Teléfono:</strong> {{ $company->telefono ?? '' }}</small>
      </div>
    </div>

    <div class="meta">
      <div><strong>Nota de Venta Interna:</strong>&nbsp;NV-{{ str_pad($sale->id, 6, '0', STR_PAD_LEFT) }}</div>
      <div><strong>Fecha:</strong> {{ optional($sale->created_at)->format('d/m/Y H:i') }}</div>
      <div><strong>Usuario:</strong> {{ optional($sale->user)->name ?? '—' }}</div>
      <div><span class="badge">{{ $sale->estado }}</span></div>
    </div>
  </div>

  {{-- Datos de Cliente --}}
  <div class="section">
    <div class="section-title"><i class="fas fa-user-circle mr-1"></i>Datos del cliente</div>
    <div class="grid-2">
      <div>
        <div class="label">Cliente</div>
        <div class="value">{{ $sale->cliente_nombre ?? '—' }}</div>
      </div>
      <div>
        <div class="label">Documento</div>
        <div class="value">{{ $sale->cliente_doc ?? '—' }}</div>
      </div>
    </div>
  </div>

  {{-- Detalle de la venta --}}
  <div class="section">
    <div class="section-title"><i class="fas fa-file-invoice mr-1"></i>Detalle de la venta</div>
    <table>
      <thead>
        <tr>
          <th class="desc">Producto</th>
          <th>Unidad</th>
          <th>PU (sin IGV)</th>
          <th>Cant.</th>
          <th>IGV %</th>
          <th>Impuesto</th>
          <th>Total línea</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sale->items as $it)
          <tr>
            <td class="desc">{{ $it->descripcion }}</td>
            <td>{{ $it->unidad }}</td>
            <td class="nowrap">{{ $soles($it->precio_unitario) }}</td>
            <td>{{ (int) $it->cantidad }}</td>
            <td>{{ rtrim(rtrim(number_format((float)$it->impuesto_pct,2), '0'), '.') }}%</td>
            <td class="nowrap">{{ $soles($it->impuesto_monto) }}</td>
            <td class="nowrap"><strong>{{ $soles($it->total_linea) }}</strong></td>
          </tr>
        @empty
          <tr>
            <td colspan="7" style="color:var(--muted); padding:18px; text-align:center;">
              No hay ítems en esta venta.
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot>
        <tr>
          <th colspan="5" class="right">Subtotal</th>
          <td class="right" colspan="2">{{ $soles($sale->subtotal) }}</td>
        </tr>
        <tr>
          <th colspan="5" class="right">Impuestos</th>
          <td class="right" colspan="2">{{ $soles($sale->impuestos) }}</td>
        </tr>
        <tr class="grand">
          <th colspan="5" class="right">TOTAL</th>
          <td class="right" colspan="2">{{ $soles($sale->total) }}</td>
        </tr>
      </tfoot>
    </table>
    <div class="small-msg">
      <i class="fas fa-info-circle"></i>
      Este documento es informativo y no sustituye un comprobante electrónico autorizado por SUNAT.
    </div>
  </div>
</div>

</body>
</html>
