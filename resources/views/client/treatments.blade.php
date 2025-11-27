@extends('layouts.sbadmin')
@section('page-title', 'Mis tratamientos')
@section('content')

<div class="container py-4">
    <h2 class="mb-3 text-primary"><i class="fas fa-stethoscope"></i> Historial de tratamientos</h2>
    <hr>
    @if($treatments->isEmpty())
        <div class="alert alert-info">No hay tratamientos registrados para tus mascotas.</div>
    @else
        <div class="table-responsive">
            <table class="table table-hover table-bordered shadow">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre</th>
                        <th>Tipo</th>
                        <th>Dosis</th>
                        <th>Caducidad</th>
                        <th>Frecuencia</th>
                        <th>Estado</th>
                        <th>Descripción</th>
                        <th>Mascota</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($treatments as $treatment)
                    <tr>
                        <td>{{ $treatment->nombre }}</td>
                        <td>
                            <span class="badge badge-info">{{ ucfirst($treatment->tipo) }}</span>
                        </td>
                        <td>{{ $treatment->dosis }} ml/mg</td>
                        <td><i class="far fa-calendar-alt"></i> {{ $treatment->fecha_caducidad }}</td>
                        <td>{{ ucfirst($treatment->frecuencia) }}</td>
                        <td>
                            <span class="badge badge-pill badge-{{ $treatment->estado === 'activo' ? 'success' : ($treatment->estado === 'suspendido' ? 'warning' : 'secondary') }}">
                                {{ ucfirst($treatment->estado) }}
                            </span>
                        </td>
                        <td><span class="text-muted">{{ \Illuminate\Support\Str::limit($treatment->descripcion, 40) }}</span></td>
                        <td>
                            @foreach($treatment->pets as $pet)
                                <span class="badge badge-secondary">{{ $pet->nombre }}</span>
                            @endforeach
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    @endif
</div>
@endsection
