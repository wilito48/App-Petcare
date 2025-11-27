@extends('layouts.sbadmin')
@section('page-title', 'Gestión de Pedidos')
@section('content')
<div class="d-flex justify-content-between align-items-center mb-4">
  <div class="d-flex align-items-center">
    <div class="bg-gradient-warning rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-box fa-lg text-white"></i>
    </div>
    <h1 class="h4 text-dark mb-0 font-weight-bold">Gestión de Pedidos</h1>
  </div>
</div>
{{-- Filtros --}}
<form method="GET" class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <div class="form-row">
      <div class="form-group col-md-4">
        <label class="small font-weight-bold">Estado</label>
        <select name="estado" class="form-control form-control-sm">
          <option value="">— Todos —</option>
          <option value="pendiente" {{ request('estado')=='pendiente'?'selected':'' }}>Pendiente</option>
          <option value="pago_enviado" {{ request('estado')=='pago_enviado'?'selected':'' }}>Pago Enviado</option>
          <option value="aprobado" {{ request('estado')=='aprobado'?'selected':'' }}>Aprobado</option>
          <option value="rechazado" {{ request('estado')=='rechazado'?'selected':'' }}>Rechazado</option>
        </select>
      </div>
      <div class="form-group col-md-4">
        <label class="small font-weight-bold">Método de Pago</label>
        <select name="metodo_pago" class="form-control form-control-sm">
          <option value="">— Todos —</option>
          <option value="tienda" {{ request('metodo_pago')=='tienda'?'selected':'' }}>Tienda</option>
          <option value="yape" {{ request('metodo_pago')=='yape'?'selected':'' }}>Yape</option>
          <option value="plin" {{ request('metodo_pago')=='plin'?'selected':'' }}>Plin</option>
        </select>
      </div>
      <div class="form-group col-md-4 d-flex align-items-end">
        <button class="btn btn-primary btn-sm mr-2"><i class="fas fa-search"></i> Filtrar</button>
        <a href="{{ route('admin.orders.index') }}" class="btn btn-light btn-sm">Limpiar</a>
      </div>
    </div>
  </div>
</form>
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
<div class="card shadow-sm border-0">
  <div class="card-body table-responsive">
    <table class="table table-hover">
      <thead class="bg-warning text-white">
        <tr>
          <th>#</th>
          <th>Cliente</th>
          <th>Fecha</th>
          <th>Estado</th>
          <th>Método</th>
          <th>Total</th>
          <th>Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($orders as $order)
          <tr>
            <td>{{ $order->id }}</td>
            <td>
              {{ $order->owner->nombre }} {{ $order->owner->apellido_paterno }}<br>
              <small class="text-muted">{{ $order->owner->correo }}</small>
            </td>
            <td>{{ $order->created_at->format('d/m/Y H:i') }}</td>
            <td>{!! $order->estado_badge !!}</td>
            <td>{{ $order->metodo_pago_formatted }}</td>
            <td class="font-weight-bold text-success">S/ {{ number_format($order->total, 2) }}</td>
            <td>
              <a href="{{ route('admin.orders.show', $order) }}" class="btn btn-sm btn-info">
                <i class="fas fa-eye"></i> Ver
              </a>
            </td>
          </tr>
        @empty
          <tr>
            <td colspan="7" class="text-center py-4">
              <i class="fas fa-inbox fa-2x text-muted mb-2"></i>
              <p class="text-muted">No hay pedidos registrados</p>
            </td>
          </tr>
        @endforelse
      </tbody>
    </table>
    <div class="mt-3">{{ $orders->links() }}</div>
  </div>
</div>
@endsection