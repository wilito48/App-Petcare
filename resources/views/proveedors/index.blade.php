@extends('layouts.sbadmin')
@section('title', 'Proveedores')

@section('content')
<div class="container-fluid px-4">
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h1 class="mt-4">📦 Proveedores</h1>

        @can('create', \App\Models\Proveedor::class)
        <a href="{{ route('proveedor.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Nuevo Proveedor
        </a>
        @endcan
    </div>

    {{-- Buscador --}}
    <form method="GET" class="row g-2 mb-4">
        <div class="col-md-4">
            <input type="text" name="q" class="form-control" placeholder="Buscar por nombre, RUC, teléfono o correo"
                   value="{{ request('q') }}">
        </div>
        <div class="col-md-2 d-flex gap-2">
            <button type="submit" class="btn btn-outline-primary w-100">
                <i class="fas fa-search"></i> Buscar
            </button>
            @if(request()->filled('q'))
            <a href="{{ route('proveedor.index') }}" class="btn btn-outline-secondary" title="Limpiar">
                <i class="fas fa-times"></i>
            </a>
            @endif
        </div>
    </form>

    {{-- Mensajes --}}
    @if (session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @elseif (session('error'))
        <div class="alert alert-danger">{{ session('error') }}</div>
    @endif

    {{-- Tabla --}}
    <div class="card shadow-sm">
        <div class="card-body">
            @if($proveedors->count() === 0)
                <div class="text-center text-muted py-5">
                    <p class="mb-3">Sin resultados.</p>
                    @can('create', \App\Models\Proveedor::class)
                    <a href="{{ route('proveedor.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus"></i> Registrar primer proveedor
                    </a>
                    @endcan
                </div>
            @else
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>#</th>
                                <th>Nombre</th>
                                <th>RUC</th>
                                <th>Teléfono</th>
                                <th>Correo</th>
                                <th>Dirección</th>
                                <th class="text-end">Acciones</th>
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($proveedors as $p)
                                <tr>
                                    <td>{{ ($proveedors->currentPage()-1)*$proveedors->perPage() + $loop->iteration }}</td>
                                    <td><a href="{{ route('proveedor.show', $p) }}">{{ $p->nombre }}</a></td>
                                    <td>{{ $p->ruc ?? '—' }}</td>
                                    <td>{{ $p->telefono ?? '—' }}</td>
                                    <td>{{ $p->correo ?? '—' }}</td>
                                    <td>{{ $p->direccion ?? '—' }}</td>
                                    <td class="text-end">
                                        @can('update', $p)
                                        <a href="{{ route('proveedor.edit', $p) }}" class="btn btn-sm btn-outline-secondary" title="Editar">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                        @endcan

                                        @can('delete', $p)
                                        <form action="{{ route('proveedor.destroy', $p) }}" method="POST" class="d-inline">
                                            @csrf @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"
                                                onclick="return confirm('¿Eliminar proveedor {{ $p->nombre }}?')"
                                                title="Eliminar">
                                                <i class="fas fa-trash"></i>
                                            </button>
                                        </form>
                                        @endcan
                                    </td>
                                </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>

                <div class="mt-3">
                    {{ $proveedors->links() }}
                </div>
            @endif
        </div>
    </div>
</div>
@endsection
