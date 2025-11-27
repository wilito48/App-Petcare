@extends('layouts.sbadmin')
@section('title', 'Editar Proveedor')

@section('content')
<div class="container-fluid px-4">
    <h1 class="mt-4">✏️ Editar Proveedor</h1>

    <div class="card mt-3 shadow-sm">
        <div class="card-body">
            <form method="POST" action="{{ route('proveedor.update', $proveedor) }}">
                @csrf
                @method('PUT')

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Nombre *</label>
                        <input type="text" name="nombre" class="form-control" required
                               value="{{ old('nombre', $proveedor->nombre) }}">
                        @error('nombre') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">RUC</label>
                        <input type="text" name="ruc" class="form-control"
                               value="{{ old('ruc', $proveedor->ruc) }}">
                        @error('ruc') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-3">
                        <label class="form-label">Teléfono</label>
                        <input type="text" name="telefono" class="form-control"
                               value="{{ old('telefono', $proveedor->telefono) }}">
                        @error('telefono') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="row mb-3">
                    <div class="col-md-6">
                        <label class="form-label">Correo</label>
                        <input type="email" name="correo" class="form-control"
                               value="{{ old('correo', $proveedor->correo) }}">
                        @error('correo') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>

                    <div class="col-md-6">
                        <label class="form-label">Dirección</label>
                        <input type="text" name="direccion" class="form-control"
                               value="{{ old('direccion', $proveedor->direccion) }}">
                        @error('direccion') <small class="text-danger">{{ $message }}</small> @enderror
                    </div>
                </div>

                <div class="text-end">
                    <a href="{{ route('proveedor.index') }}" class="btn btn-outline-secondary">
                        <i class="fas fa-arrow-left"></i> Volver
                    </a>
                    <button type="submit" class="btn btn-primary">
                        <i class="fas fa-save"></i> Actualizar
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
