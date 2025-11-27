@extends('layouts.sbadmin')
@section('page-title', 'Pedido #{{ $order->id }}')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div class="d-flex align-items-center">
    <div class="bg-gradient-info rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-file-invoice fa-lg text-white"></i>
    </div>
    <h1 class="h4 text-dark mb-0 font-weight-bold">Pedido #{{ $order->id }}</h1>
  </div>
  <a href="{{ route('orders.index') }}" class="btn btn-secondary">
    <i class="fas fa-arrow-left mr-2"></i> Volver
  </a>
</div>
<div class="row">
  <div class="col-lg-8">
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
                <td>{{ $item->descripcion }}</td>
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
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0 font-weight-bold">Información del Pedido</h5>
      </div>
      <div class="card-body">
        <p><strong>Estado:</strong><br>{!! $order->estado_badge !!}</p>
        <p><strong>Método de Pago:</strong><br>{{ $order->metodo_pago_formatted }}</p>
        <p><strong>Fecha de Pedido:</strong><br>{{ $order->created_at->format('d/m/Y H:i') }}</p>
        
        @if($order->comprobante_pago)
          <p><strong>Comprobante:</strong></p>
          <img src="{{ asset('storage/'.$order->comprobante_pago) }}" class="img-fluid rounded" alt="Comprobante">
        @endif
        @if($order->notas)
          <p><strong>Notas:</strong><br>{{ $order->notas }}</p>
        @endif
        @if($order->motivo_rechazo)
          <div class="alert alert-danger">
            <strong>Motivo de Rechazo:</strong><br>
            {{ $order->motivo_rechazo }}
          </div>
        @endif
      </div>
    </div>
  </div>
</div>
@endsection