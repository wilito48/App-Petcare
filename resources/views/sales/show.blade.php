@extends('layouts.sbadmin')
@section('page-title', 'Detalle de venta')
@section('content')

@php
  $soles = fn($n) => 'S/ ' . number_format((float) $n, 2);
  $statusClass = [
    'Completada' => 'success',
    'Pagada'     => 'success',
    'Pendiente'  => 'warning',
    'Anulada'    => 'danger',
  ];
  $badge = $statusClass[$sale->estado] ?? 'secondary';

  // Logo de empresa seguro
  $companyLogoPath = (optional($company)->logo && \Storage::disk('public')->exists($company->logo))
      ? asset('storage/'.$company->logo)
      : asset('img/logo-default/logo-default.jpg');
@endphp

{{-- Acciones top: volver / imprimir / PDF / (ANULAR si admin) --}}
<div class="d-flex justify-content-between align-items-center mb-4">
  <a href="{{ route('sale.index') }}" class="btn btn-outline-secondary shadow-sm">
    <i class="fas fa-arrow-left"></i> Volver al listado
  </a>

  <div class="btn-group">
    <a href="{{ route('sale.print', $sale) }}" class="btn btn-primary shadow-sm" target="_blank" rel="noopener">
      <i class="fas fa-print"></i>
      <span class="d-none d-sm-inline">Imprimir</span>
    </a>
    <a href="{{ route('sale.pdf', $sale) }}" class="btn btn-outline-primary shadow-sm">
      <i class="fas fa-file-pdf"></i>
      <span class="d-none d-sm-inline">PDF</span>
    </a>
    <a href="{{ route('sale.invoice', $sale) }}" class="btn btn-success shadow-sm">
      <i class="fas fa-file-invoice"></i>
      <span class="d-none d-sm-inline">Boleta</span>
    </a>

    {{-- Botón para enviar por WhatsApp --}}
    @if($sale->owner && $sale->owner->telefono)
      @php
        // Limpiar número de teléfono (solo dígitos)
        $phone = preg_replace('/[^0-9]/', '', $sale->owner->telefono);
        
        // Agregar código de país de Perú si no lo tiene
        if (strlen($phone) === 9) {
          $phone = '51' . $phone;
        }
        
        // Crear mensaje personalizado
        $clientName = $sale->cliente_nombre ?? 'Cliente';
        $invoiceUrl = route('sale.invoice', $sale);
        $message = "Hola {$clientName}, tu boleta de compra está lista. Puedes descargarla aquí: {$invoiceUrl}";
        
        // URL de WhatsApp
        $whatsappUrl = "https://wa.me/{$phone}?text=" . urlencode($message);
      @endphp
      
      <a href="{{ $whatsappUrl }}" target="_blank" rel="noopener" class="btn btn-success shadow-sm" style="background-color: #25D366; border-color: #25D366;">
        <i class="fab fa-whatsapp"></i>
        <span class="d-none d-sm-inline">WhatsApp</span>
      </a>
    @endif

    @can('delete', $sale)
      @if (strtoupper($sale->estado) !== 'ANULADA')
        <form method="POST" action="{{ route('sale.cancel', $sale) }}" onsubmit="return confirm('¿Seguro que deseas ANULAR esta venta? Esto devolverá el stock de los productos.');">
          @csrf
          <button type="submit" class="btn btn-danger shadow-sm">
            <i class="fas fa-ban"></i>
            <span class="d-none d-sm-inline">Anular</span>
          </button>
        </form>
      @endif
    @endcan

    {{-- Botón para marcar como entregada (solo para ventas online pendientes) --}}
    @if ($sale->estado === 'PENDIENTE_ENTREGA')
      <form method="POST" action="{{ route('sale.deliver', $sale) }}" onsubmit="return confirm('¿Confirmar que el cliente recogió el producto?');" class="ml-2">
        @csrf
        <button type="submit" class="btn btn-success shadow-sm">
          <i class="fas fa-check-circle"></i>
          <span class="d-none d-sm-inline">Marcar como Entregada</span>
        </button>
      </form>
    @endif
  </div>
</div>

{{-- Banner aviso si está ANULADA --}}
@if (strtoupper($sale->estado) === 'ANULADA')
  <div class="alert alert-danger shadow-sm d-flex align-items-center">
    <i class="fas fa-ban mr-2"></i>
    <div><strong>Venta ANULADA.</strong> El stock de los productos ha sido restaurado.</div>
  </div>
@endif

{{-- Banner aviso si está PENDIENTE DE ENTREGA --}}
@if ($sale->estado === 'PENDIENTE_ENTREGA')
  <div class="alert alert-warning shadow-sm d-flex align-items-center">
    <i class="fas fa-clock mr-2"></i>
    <div><strong>Venta Pendiente de Entrega.</strong> El cliente aún no ha recogido el producto. Usa el botón "Marcar como Entregada" cuando lo recoja.</div>
  </div>
@endif

{{-- Encabezado tipo comprobante --}}
<div class="card shadow-sm border-0 mb-4">
  <div class="card-body pb-3 pt-4 px-4">
    <div class="row align-items-center mb-3">
      <div class="col-md-7 d-flex align-items-center mb-3 mb-md-0">
        <div class="bg-white rounded-circle mr-3 shadow-sm border d-flex align-items-center justify-content-center"
             style="width:64px; height:64px;">
          <img src="{{ $companyLogoPath }}" alt="Logo empresa" style="height:44px; width:auto;">
        </div>
        <div>
          <h3 class="mb-1 font-weight-bold text-primary">{{ $company->nombre ?? 'Empresa' }}</h3>
          <div class="small text-muted font-italic">
            <strong>RUC:</strong> {{ $company->ruc ?? '---' }} &nbsp;|&nbsp; {{ $company->direccion ?? '' }} &nbsp;|&nbsp; {{ $company->telefono ?? '' }}
          </div>
          <div class="mt-1">
            <span class="badge badge-pill badge-soft-primary px-3 py-2 mb-0 text-uppercase" style="font-size:0.97rem; letter-spacing:.08em; background: #e7eefe;">
              Detalle de venta
            </span>
          </div>
        </div>
      </div>
      <div class="col-md-5 text-md-right">
        <div class="mb-2"><span class="font-weight-bold text-muted">Venta:</span> <span class="h5 text-dark">#{{ $sale->id }}</span></div>
        <div class="mb-2"><span class="font-weight-bold text-muted">Fecha:</span> <span class="text-dark">{{ optional($sale->created_at)->format('d/m/Y H:i') }}</span></div>
        <div class="mb-2"><span class="font-weight-bold text-muted">Usuario:</span> <span class="text-dark">{{ optional($sale->user)->name ?? '—' }}</span></div>
        <div>
          <span class="font-weight-bold text-muted">Estado:</span>
          {!! $sale->estado_badge !!}
        </div>
      </div>
    </div>
    <hr class="mb-4">

    <div class="row text-center text-md-left">
      <div class="col-md-6 mb-2">
        <div class="px-3 py-2 bg-light rounded-lg font-weight-bold text-primary shadow-sm">
          <i class="fas fa-user mr-2"></i>Cliente: <span class="text-dark">{{ $sale->cliente_nombre ?? '—' }}</span>
        </div>
      </div>
      <div class="col-md-6 mb-2">
        <div class="px-3 py-2 bg-light rounded-lg font-weight-bold text-primary shadow-sm">
          <i class="fas fa-id-card mr-2"></i>Documento: <span class="text-dark">{{ $sale->cliente_doc ?? '—' }}</span>
        </div>
      </div>
    </div>
  </div>
</div>

{{-- Tabla Detalle --}}
<div class="card shadow border-0 mb-4">
  <div class="card-body table-responsive py-0 px-0">
    <table class="table table-bordered table-sm table-hover mb-0 text-center">
      <thead class="bg-primary text-white">
        <tr style="font-size:1.03rem;">
          <th style="width:35%">Producto</th>
          <th>Unidad</th>
          <th>PU <span class="font-weight-normal" style="font-size:.92em;">(sin IGV)</span></th>
          <th>Cant.</th>
          <th>IGV %</th>
          <th>Impuesto</th>
          <th>Total línea</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sale->items as $it)
          <tr>
            <td class="text-left text-dark font-weight-bold">{{ $it->descripcion }}</td>
            <td class="font-weight-bold">{{ $it->unidad }}</td>
            <td class="text-right">{{ $soles($it->precio_unitario) }}</td>
            <td class="font-weight-bold">{{ (int) $it->cantidad }}</td>
            <td><span class="badge badge-info">{{ rtrim(rtrim(number_format((float)$it->impuesto_pct, 2), '0'), '.') }}%</span></td>
            <td class="text-right">{{ $soles($it->impuesto_monto) }}</td>
            <td class="text-right font-weight-bold text-success">{{ $soles($it->total_linea) }}</td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="py-4 text-center text-muted">
              <i class="fas fa-inbox fa-2x mb-2"></i>
              <div>No hay ítems en esta venta.</div>
            </td>
          </tr>
        @endforelse
      </tbody>
      <tfoot class="bg-light">
        <tr>
          <th colspan="5" class="text-right">Subtotal</th>
          <th colspan="2" class="text-right">{{ $soles($sale->subtotal) }}</th>
        </tr>
        <tr>
          <th colspan="5" class="text-right">Impuestos</th>
          <th colspan="2" class="text-right">{{ $soles($sale->impuestos) }}</th>
        </tr>
        
        {{-- ML FIELDS: Descuento y Código Promocional --}}
        @if($sale->descuento_aplicado > 0 || $sale->codigo_promocion)
        <tr class="table-info">
          <th colspan="5" class="text-right">
            @if($sale->codigo_promocion)
              <i class="fas fa-tag text-success mr-1"></i> Descuento ({{ $sale->codigo_promocion }})
            @else
              <i class="fas fa-percent text-success mr-1"></i> Descuento
            @endif
          </th>
          <th colspan="2" class="text-right text-danger">- {{ $soles($sale->descuento_aplicado ?? 0) }}</th>
        </tr>
        @endif
        
        <tr>
          <th colspan="5" class="text-right h4 text-dark border-0 align-middle">TOTAL</th>
          <th colspan="2" class="text-right h3 text-success border-0 align-middle">{{ $soles($sale->total) }}</th>
        </tr>
      </tfoot>
    </table>
  </div>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/sales/sale-show.css') }}">
@endpush
