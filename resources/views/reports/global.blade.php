@extends('layouts.sbadmin')
@section('content')
@section('title', 'Reporte | Petcare')

<div class="container-fluid pt-4">

    <div class="d-flex flex-column flex-md-row justify-content-between align-items-start align-items-md-center mb-4 gap-2">
        <h2 class="text-dark">
            <i class="fas fa-file-alt mr-2"></i>
            Reporte de administración
        </h2>
        <a href="{{ route('reports.pdf', ['fecha_inicio' => $fechaInicio, 'fecha_fin' => $fechaFin]) }}" 
           class="btn btn-dark shadow-sm my-2 my-md-0">
            <i class="fas fa-download mr-2"></i>Descargar PDF
        </a>
    </div>

    <!-- FILTRO POR FECHA -->
    <div class="card mb-3 shadow">
        <div class="card-header bg-secondary text-light">
            <h6 class="m-0">Filtrar por período</h6>
        </div>
        <div class="card-body py-2">
            <form method="GET" class="row row-cols-1 row-cols-sm-2 row-cols-lg-3 g-2 align-items-end">
                <div class="form-group col mb-2">
                    <label for="fecha_inicio" class="mr-2">Fecha inicio:</label>
                    <input type="date" id="fecha_inicio" name="fecha_inicio" class="form-control" value="{{ $fechaInicio }}">
                </div>
                <div class="form-group col mb-2">
                    <label for="fecha_fin" class="mr-2">Fecha fin:</label>
                    <input type="date" id="fecha_fin" name="fecha_fin" class="form-control" value="{{ $fechaFin }}">
                </div>
                <div class="form-group col-auto mb-2">
                    <button type="submit" class="btn btn-dark btn-block">
                        <i class="fas fa-filter mr-1"></i>Filtrar
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- KPIs + comparación con mes anterior -->
    @php
        $inicioAnterior = \Carbon\Carbon::parse($fechaInicio)->copy()->subDays(\Carbon\Carbon::parse($fechaFin)->diffInDays(\Carbon\Carbon::parse($fechaInicio)) + 1);
        $finAnterior = \Carbon\Carbon::parse($fechaInicio)->copy()->subDay();
        $mascotasAnt = \App\Models\Pet::whereBetween('created_at', [$inicioAnterior, $finAnterior])->count();
        $tratamientosAnt = \App\Models\Treatment::whereBetween('created_at', [$inicioAnterior, $finAnterior])->count();
        $ventasAnt = \App\Models\Sale::whereBetween('created_at', [$inicioAnterior, $finAnterior])->sum('total');
    @endphp
    <div class="row mb-4">
        <div class="col-12 col-md-4 mb-2">
            <div class="card" style="border-left: 5px solid #8b5e3c;">
                <div class="card-body text-center">
                    <i class="fas fa-dog fa-2x" style="color: #6d7f4b;"></i>
                    <div class="fs-6">Mascotas nuevas</div>
                    <div class="h4 font-weight-bold">{{ $mascotasNuevas }}</div>
                    <small style="color: #6d7f4b;" class="d-block">
                        @if($mascotasAnt > 0)
                            {{ ($mascotasNuevas - $mascotasAnt >= 0 ? '+' : '') . ($mascotasNuevas - $mascotasAnt) }} vs periodo anterior
                        @else
                            Sin datos previos
                        @endif
                    </small>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-2">
            <div class="card" style="border-left: 5px solid #a47c48;">
                <div class="card-body text-center">
                    <i class="fas fa-stethoscope fa-2x" style="color: #a47c48;"></i>
                    <div class="fs-6">Tratamientos nuevos</div>
                    <div class="h4 font-weight-bold">{{ $tratamientosNuevos }}</div>
                    <small style="color: #a47c48;" class="d-block">
                        @if($tratamientosAnt > 0)
                            {{ ($tratamientosNuevos - $tratamientosAnt >= 0 ? '+' : '') . ($tratamientosNuevos - $tratamientosAnt) }} vs periodo anterior
                        @else
                            Sin datos previos
                        @endif
                    </small>
                </div>
            </div>
        </div>
        <div class="col-12 col-md-4 mb-2">
            <div class="card" style="border-left: 5px solid #b26432;">
                <div class="card-body text-center">
                    <i class="fas fa-cash-register fa-2x" style="color: #b26432;"></i>
                    <div class="fs-6">Monto ventas</div>
                    <div class="h4 font-weight-bold">S/. {{ number_format($ventasTotal,2) }}</div>
                    <small style="color: #b26432;" class="d-block">
                        @if($ventasAnt > 0)
                            {{ ($ventasTotal - $ventasAnt >= 0 ? '+' : '') . number_format($ventasTotal-$ventasAnt, 2) }} vs anterior
                        @else
                            Sin datos previos
                        @endif
                    </small>
                </div>
            </div>
        </div>
    </div>

    <div class="alert" style="background:#f7f4ed; color:#5c5650; border-left:5px solid #b26432;">
        <strong>Período del reporte:</strong> {{ \Carbon\Carbon::parse($fechaInicio)->format('d/m/Y') }}
        al {{ \Carbon\Carbon::parse($fechaFin)->format('d/m/Y') }}
    </div>

    <!-- TABLA: MASCOTAS DEL PERIODO -->
    <div class="card mb-3 shadow">
        <div class="card-header" style="background:#7e8366; color:#fff;">
            <h6 class="m-0">
                <i class="fas fa-dog mr-2"></i>
                Mascotas registradas ({{ $petsPeriodo->count() }})
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-sm mb-0">
                    <thead style="background: #ede9e3;">
                        <tr>
                            <th>Nombre</th>
                            <th>Raza</th>
                            <th>Color</th>
                            <th>Especie</th>
                            <th>Edad</th>
                            <th>Sexo</th>
                            <th>Dueño</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($petsPeriodo as $pet)
                            <tr>
                                <td>{{ $pet->nombre }}</td>
                                <td>{{ $pet->raza }}</td>
                                <td>{{ $pet->color }}</td>
                                <td>{{ $pet->specie->nombre ?? 'N/A' }}</td>
                                <td>{{ $pet->edad ?? '—' }}</td>
                                <td>
                                    @if($pet->sexo === 'H')
                                        <span style="background: linear-gradient(135deg,#ff6aa2,#ff89b7); color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <i class="fas fa-venus"></i> Hembra
                                        </span>
                                    @elseif($pet->sexo === 'M')
                                        <span style="background: linear-gradient(135deg,#0d6efd,#3b8cff); color: white; padding: 0.25rem 0.75rem; border-radius: 999px; font-weight: 600; display: inline-flex; align-items: center; gap: 0.3rem;">
                                            <i class="fas fa-mars"></i> Macho
                                        </span>
                                    @else
                                        <span class="badge badge-secondary">{{ $pet->sexo ?? '—' }}</span>
                                    @endif
                                </td>
                                <td>{{ $pet->owner->nombre ?? 'Sin dueño' }}</td>
                                <td>{{ $pet->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="8" class="text-center text-muted">No hay mascotas en este período</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

<!-- TABLA: CITAS DEL PERÍODO -->
<div class="card mb-3 shadow">
    <div class="card-header" style="background:#1e90ff; color:#fff;">
        <h6 class="m-0">
            <i class="fas fa-calendar-alt mr-2"></i>
            Citas registradas ({{ $citasPeriodo->count() }})
        </h6>
    </div>
    <div class="card-body p-0">
        <div class="table-responsive">
            <table class="table table-striped table-sm mb-0">
                <thead style="background: #e3eafc;">
                    <tr>
                        <th>#ID</th>
                        <th>Mascota</th>
                        <th>Dueño</th>
                        <th>Veterinario</th>
                        <th>Estado</th>
                        <th>Tipo</th>
                        <th>Inicio</th>
                        <th>Fin</th>
                        <th>Motivo</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($citasPeriodo as $cita)
                        <tr>
                            <td>{{ $cita->id }}</td>
                            <td>{{ $cita->pet->nombre ?? '—' }}</td>
                            <td>{{ $cita->owner->nombre ?? '—' }}</td>
                            <td>{{ $cita->vet->name ?? '—' }}</td>
                            <td>{{ ucfirst($cita->estado) }}</td>
                            <td>{{ ucfirst($cita->tipo) }}</td>
                            <td>{{ $cita->inicio?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ $cita->fin?->format('d/m/Y H:i') ?? '—' }}</td>
                            <td>{{ $cita->motivo }}</td>
                        </tr>
                    @empty
                        <tr><td colspan="9" class="text-center text-muted">No hay citas en este período</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>


    <!-- TABLA: TRATAMIENTOS DEL PERÍODO -->
    <div class="card mb-3 shadow">
        <div class="card-header" style="background:#a47c48; color:#fff;">
            <h6 class="m-0">
                <i class="fas fa-syringe mr-2"></i>
                Tratamientos registrados ({{ $tratamientosPeriodo->count() }})
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-sm mb-0">
                    <thead style="background: #ede9e3;">
                        <tr>
                            <th>Nombre</th>
                            <th>Tipo</th>
                            <th>Dosis</th>
                            <th>Caducidad</th>
                            <th>Frecuencia</th>
                            <th>Estado</th>
                            <th>Fecha registro</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($tratamientosPeriodo as $t)
                            <tr>
                                <td>{{ $t->nombre }}</td>
                                <td>{{ ucfirst($t->tipo) }}</td>
                                <td>{{ $t->dosis }}</td>
                                <td>{{ $t->fecha_caducidad }}</td>
                                <td>{{ ucfirst($t->frecuencia) }}</td>
                                <td>{{ ucfirst($t->estado) }}</td>
                                <td>{{ $t->created_at->format('d/m/Y') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="7" class="text-center text-muted">No hay tratamientos en este período</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- TABLA: VENTAS DEL PERÍODO -->
    <div class="card mb-3 shadow">
        <div class="card-header" style="background:#8b5e3c; color:#fff;">
            <h6 class="m-0">
                <i class="fas fa-coins mr-2"></i>
                Ventas del período ({{ $ventasPeriodo->count() }}) |
                Total: <strong>S/. {{ number_format($ventasTotal, 2) }}</strong>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-striped table-sm mb-0">
                    <thead style="background: #ede9e3;">
                        <tr>
                            <th>#ID</th>
                            <th>Vendedor</th>
                            <th>Total</th>
                            <th>Fecha</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($ventasPeriodo as $sale)
                            <tr>
                                <td>{{ $sale->id }}</td>
                                <td>{{ $sale->user->name ?? 'N/A' }}</td>
                                <td><strong>S/. {{ number_format($sale->total, 2) }}</strong></td>
                                <td>{{ $sale->created_at->format('d/m/Y H:i') }}</td>
                            </tr>
                        @empty
                            <tr><td colspan="4" class="text-center text-muted">No hay ventas en este período</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
