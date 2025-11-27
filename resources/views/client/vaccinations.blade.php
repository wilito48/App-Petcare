@extends('layouts.sbadmin')
@section('page-title', 'Vacunación')
@section('content')

<div class="container py-4">
    <h2 class="mb-3 text-success"><i class="fas fa-syringe"></i> Cartelera de vacunación</h2>
    <hr>
    @if($treatments->isEmpty())
        <div class="alert alert-warning">No hay vacunas registradas para tus mascotas.</div>
    @else
        <div class="table-responsive">
            <table class="table table-striped table-bordered shadow">
                <thead class="thead-dark">
                    <tr>
                        <th>Nombre de la vacuna</th>
                        <th>Dosis</th>
                        <th>Fecha de caducidad</th>
                        <th>Frecuencia</th>
                        <th>Estado</th>
                        <th>Indicaciones</th>
                        <th>Mascota</th>
                        <th>Fecha de aplicación</th>
                        <th>Observaciones</th>
                    </tr>
                </thead>
                <tbody>
                @foreach($treatments as $treatment)
                    <tr>
                        <td>{{ $treatment->nombre }}</td>
                        <td>{{ $treatment->dosis }} ml/mg</td>
                        <td><i class="far fa-calendar-check"></i> {{ $treatment->fecha_caducidad }}</td>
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
                        <td>
                            @foreach($treatment->pets as $pet)
                                @if($pet->pivot->fecha_aplicacion)
                                    <span class="badge badge-info">{{ $pet->pivot->fecha_aplicacion }}</span>
                                @else
                                    <span class="text-muted">No registrada</span>
                                @endif
                            @endforeach
                        </td>
                        <td>
                            @foreach($treatment->pets as $pet)
                                @if($pet->pivot->observaciones_aplicacion)
                                    <span class="badge badge-light">{{ $pet->pivot->observaciones_aplicacion }}</span>
                                @else
                                    <span class="text-muted">Sin observaciones</span>
                                @endif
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
