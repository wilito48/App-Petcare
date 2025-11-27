@extends('layouts.sbadmin')
@section('title', 'Detalle de Proveedor')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">👤 {{ $proveedor->nombre }}</h1>
        <a href="{{ route('proveedor.edit', $proveedor) }}" class="btn btn-primary">
            <i class="fas fa-edit"></i> Editar
        </a>
    </div>

    <div class="card mb-4 shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">📋 Información general</h5>
            <dl class="row mb-0">
                <dt class="col-sm-3">RUC:</dt>
                <dd class="col-sm-9">{{ $proveedor->ruc ?? '—' }}</dd>

                <dt class="col-sm-3">Teléfono:</dt>
                <dd class="col-sm-9">{{ $proveedor->telefono ?? '—' }}</dd>

                <dt class="col-sm-3">Correo:</dt>
                <dd class="col-sm-9">{{ $proveedor->correo ?? '—' }}</dd>

                <dt class="col-sm-3">Dirección:</dt>
                <dd class="col-sm-9">{{ $proveedor->direccion ?? '—' }}</dd>
            </dl>
        </div>
    </div>

    {{-- Productos asociados --}}
    <div class="card shadow-sm">
        <div class="card-body">
            <h5 class="card-title mb-3">🧩 Productos asociados</h5>
            @if($proveedor->productos->count() > 0)
                <div class="table-responsive">
                    <table class="table table-striped align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>SKU</th>
                                <th>Nombre</th>
                                <th>Precio Venta</th>
                                <th>Existencias</th>
                                <th>Stock Mínimo</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proveedor->productos as $p)
                                <tr>
                                    <td>{{ $p->sku ?? '—' }}</td>
                                    <td><a href="{{ route('product.show', $p) }}">{{ $p->nombre }}</a></td>
                                    <td>S/ {{ number_format($p->precio_venta, 2) }}</td>
                                    <td>{{ $p->existencias }}</td>
                                    <td>{{ $p->stock_minimo }}</td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            @else
                <p class="text-muted">Este proveedor aún no tiene productos asociados.</p>
            @endif
        </div>
    </div>
</div>
@endsection
