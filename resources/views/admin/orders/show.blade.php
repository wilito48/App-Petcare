@extends('layouts.sbadmin')
@section('page-title', 'Pedido #{{ $order->id }}')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div class="d-flex align-items-center">
    <div class="bg-gradient-warning rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-file-invoice fa-lg text-white"></i>
    </div>
    <h1 class="h4 text-dark mb-0 font-weight-bold">Pedido #{{ $order->id }}</h1>
  </div>
  <a href="{{ route('admin.orders.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left mr-2"></i> Volver
  </a>
</div>
@if(session('message'))
  <div class="alert alert-success alert-dismissible fade show">
    {{ session('message') }}
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
@endif
@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show">
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
@endif
<div class="row">
  <div class="col-lg-8">
    {{-- Productos --}}
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 font-weight-bold">Productos del Pedido</h5>
      </div>
      <div class="card-body">
        <table class="table">
          <thead>
            <tr>
              <th>Producto</th>
              <th class="text-center">Cantidad</th>
              <th class="text-right">Precio Unit.</th>
              <th class="text-right">Subtotal</th>
            </tr>
          </thead>
          <tbody>
            @foreach($order->items as $item)
              <tr>
                <td>
                  {{ $item->descripcion }}<br>
                  <small class="text-muted">Stock actual: {{ $item->product->existencias }}</small>
                </td>
                <td class="text-center">{{ $item->cantidad }}</td>
                <td class="text-right">S/ {{ number_format($item->precio_unitario, 2) }}</td>
                <td class="text-right font-weight-bold">S/ {{ number_format($item->subtotal, 2) }}</td>
              </tr>
            @endforeach
          </tbody>
          <tfoot>
            <tr>
              <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
              <td class="text-right">S/ {{ number_format($order->subtotal, 2) }}</td>
            </tr>
            <tr>
              <td colspan="3" class="text-right"><strong>IGV (18%):</strong></td>
              <td class="text-right">S/ {{ number_format($order->impuestos, 2) }}</td>
            </tr>
            <tr class="table-success">
              <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
              <td class="text-right"><strong class="h5 mb-0">S/ {{ number_format($order->total, 2) }}</strong></td>
            </tr>
          </tfoot>
        </table>
      </div>
    </div>
  </div>
  <div class="col-lg-4">
    {{-- Información --}}
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-warning text-white">
        <h5 class="mb-0 font-weight-bold">Información</h5>
      </div>
      <div class="card-body">
        <p><strong>Cliente:</strong><br>
          {{ $order->owner->nombre }} {{ $order->owner->apellido_paterno }}<br>
          <small>{{ $order->owner->correo }}</small><br>
          <small>{{ $order->owner->telefono }}</small>
        </p>
        <p><strong>Estado:</strong><br>{!! $order->estado_badge !!}</p>
        <p><strong>Método de Pago:</strong><br>{{ $order->metodo_pago_formatted }}</p>
        <p><strong>Fecha:</strong><br>{{ $order->created_at->format('d/m/Y H:i') }}</p>
        
        @if($order->comprobante_pago)
          <p><strong>Comprobante de Pago:</strong></p>
          <a href="{{ asset('storage/'.$order->comprobante_pago) }}" target="_blank">
            <img src="{{ asset('storage/'.$order->comprobante_pago) }}" class="img-fluid rounded border" alt="Comprobante">
          </a>
        @endif
        @if($order->notas)
          <p class="mt-3"><strong>Notas del Cliente:</strong><br>{{ $order->notas }}</p>
        @endif
        @if($order->motivo_rechazo)
          <div class="alert alert-danger mt-3">
            <strong>Motivo de Rechazo:</strong><br>
            {{ $order->motivo_rechazo }}
          </div>
        @endif
      </div>
    </div>
    {{-- Acciones --}}
    @if($order->estado === 'pendiente' || $order->estado === 'pago_enviado')
      <div class="card shadow-sm border-0">
        <div class="card-header bg-success text-white">
          <h5 class="mb-0 font-weight-bold">Acciones</h5>
        </div>
        <div class="card-body">
          <form action="{{ route('admin.orders.approve', $order) }}" method="POST" class="mb-2">
            @csrf
            <button type="submit" class="btn btn-success btn-block" onclick="return confirm('¿Aprobar este pedido y crear la venta?')">
              <i class="fas fa-check-circle mr-2"></i> Aprobar Pedido
            </button>
          </form>
          <button class="btn btn-danger btn-block" data-toggle="modal" data-target="#rejectModal">
            <i class="fas fa-times-circle mr-2"></i> Rechazar Pedido
          </button>
        </div>
      </div>
    @endif
  </div>
</div>
{{-- Modal Rechazar --}}
<div class="modal fade" id="rejectModal" tabindex="-1">
  <div class="modal-dialog">
    <div class="modal-content">
      <form action="{{ route('admin.orders.reject', $order) }}" method="POST">
        @csrf
        <div class="modal-header bg-danger text-white">
          <h5 class="modal-title">Rechazar Pedido</h5>
          <button type="button" class="close text-white" data-dismiss="modal">&times;</button>
        </div>
        <div class="modal-body">
          <div class="form-group">
            <label class="font-weight-bold">Motivo del Rechazo *</label>
            <textarea name="motivo_rechazo" class="form-control" rows="4" required placeholder="Explica por qué se rechaza el pedido..."></textarea>
          </div>
        </div>
        <div class="modal-footer">
          <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancelar</button>
          <button type="submit" class="btn btn-danger">Rechazar Pedido</button>
        </div>
      </form>
    </div>
  </div>
</div>
@endsection