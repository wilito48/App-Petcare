@extends('layouts.sbadmin')

@section('page-title', 'Ventas')

@section('content')

{{-- Encabezado --}}
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3">
  <div class="d-flex align-items-center">
    <div class="bg-gradient-primary rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-list-alt fa-lg text-white"></i>
    </div>
    <h1 class="h4 text-dark mb-0 font-weight-bold">Ventas registradas</h1>
  </div>

  @role('admin|vet')
    <a href="{{ route('sale.create') }}" class="btn btn-success shadow-sm btn-lg font-weight-bold d-none d-md-block">
      <i class="fas fa-plus fa-lg mr-1"></i> Nueva venta
    </a>
  @endrole
</div>

{{-- Filtros --}}
<form method="GET" class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <div class="form-row">
      <div class="form-group col-md-3">
        <label class="small font-weight-bold">Método de pago</label>
        <select name="metodo_pago" class="form-control form-control-sm">
          <option value="">— Todos —</option>
          @foreach($metodosPago as $mp)
            <option value="{{ $mp }}" {{ request('metodo_pago')===$mp?'selected':'' }}>
              {{ ucfirst($mp) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="form-group col-md-3">
        <label class="small font-weight-bold">Canal</label>
        <select name="canal" class="form-control form-control-sm">
          <option value="">— Todos —</option>
          @foreach($canales as $cn)
            <option value="{{ $cn }}" {{ request('canal')===$cn?'selected':'' }}>
              {{ ucfirst($cn) }}
            </option>
          @endforeach
        </select>
      </div>
      <div class="form-group col-md-2">
        <label class="small font-weight-bold">Desde</label>
        <input type="date" name="desde" class="form-control form-control-sm" value="{{ request('desde') }}">
      </div>
      <div class="form-group col-md-2">
        <label class="small font-weight-bold">Hasta</label>
        <input type="date" name="hasta" class="form-control form-control-sm" value="{{ request('hasta') }}">
      </div>
      <div class="form-group col-md-2">
        <label class="small font-weight-bold">Buscar</label>
        <input type="text" name="q" class="form-control form-control-sm" value="{{ request('q') }}" placeholder="Cliente / Doc">
      </div>
    </div>
    <div class="d-flex">
      <button class="btn btn-primary btn-sm mr-2"><i class="fas fa-search"></i> Filtrar</button>
      <a href="{{ route('sale.index') }}" class="btn btn-light btn-sm">Limpiar</a>
    </div>
  </div>
</form>

@if(session('message'))
  <x-alert type="success">{{ session('message') }}</x-alert>
@endif

<div class="card shadow border-0 rounded-lg">
  <div class="card-body table-responsive p-0">
    <table class="table table-hover align-middle mb-0">
      <thead class="bg-primary text-white text-center">
        <tr>
          <th class="border-0">#</th>
          <th class="border-0">Fecha</th>
          <th class="border-0">Usuario</th>
          <th class="border-0">Cliente</th>
          <th class="border-0">Método</th>
          <th class="border-0">Canal</th>
          <th class="border-0">Subtotal</th>
          <th class="border-0">Impuestos</th>
          <th class="border-0">Descuento</th>
          <th class="border-0">Total</th>
          <th class="border-0">Estado</th>
          <th class="border-0">Acciones</th>
        </tr>
      </thead>
      <tbody>
        @forelse($sales as $s)
        <tr>
          <td class="text-center text-muted">{{ $s->id }}</td>
          <td class="text-nowrap">{{ optional($s->created_at)->format('d/m/Y H:i') }}</td>
          <td>{{ optional($s->user)->name }}</td>
          <td>{{ $s->cliente_nombre ?? '-' }}</td>
          <td><span class="badge badge-light border px-3 py-2">{{ ucfirst($s->metodo_pago ?? '-') }}</span></td>
          <td><span class="badge badge-light border px-3 py-2">{{ ucfirst($s->canal ?? '-') }}</span></td>
          <td><span class="badge badge-light border px-3 py-2">S/ {{ number_format($s->subtotal, 2) }}</span></td>
          <td><span class="badge badge-light border px-3 py-2">S/ {{ number_format($s->impuestos, 2) }}</span></td>
          
          {{-- ML FIELD: Descuento y Código Promocional --}}
          <td class="text-center">
            @if($s->descuento_aplicado > 0 || $s->codigo_promocion)
              @if($s->codigo_promocion)
                <span class="badge badge-success px-2 py-1 mb-1" style="font-size: 0.75rem;">
                  <i class="fas fa-tag"></i> {{ $s->codigo_promocion }}
                </span>
              @endif
              @if($s->descuento_aplicado > 0)
                <div class="text-danger font-weight-bold" style="font-size: 0.85rem;">
                  -S/ {{ number_format($s->descuento_aplicado, 2) }}
                </div>
              @endif
            @else
              <span class="text-muted">—</span>
            @endif
          </td>
          
          <td class="font-weight-bold text-success">S/ {{ number_format($s->total, 2) }}</td>
          <td class="text-center">
            <span class="badge badge-success px-3 py-2 font-weight-bold">{{ $s->estado }}</span>
          </td>
          <td class="text-center">
            <a class="btn btn-sm btn-info btn-icon" href="{{ route('sale.show', $s) }}" title="Ver detalle">
              <i class="fas fa-eye"></i>
            </a>
          </td>
        </tr>
        @empty
        <tr>
          <td colspan="11" class="text-center text-muted py-4">
            <i class="fas fa-inbox fa-2x mb-2"></i>
            <div>No hay ventas registradas</div>
          </td>
        </tr>
        @endforelse
      </tbody>
    </table>
    <div class="p-3">{{ $sales->links() }}</div>
  </div>
</div>

{{-- FAB MÓVIL --}}
@role('admin|vet')
  <a href="{{ route('sale.create') }}"
     class="d-md-none btn btn-success rounded-circle shadow-lg position-fixed"
     style="right: 18px; bottom: 18px; width: 56px; height: 56px; z-index: 1030; display:flex; align-items:center; justify-content:center;"
     aria-label="Nueva venta (móvil)">
    <i class="fas fa-plus fa-lg"></i>
  </a>
@endrole

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/sales/sales-index.css') }}">
@endpush
