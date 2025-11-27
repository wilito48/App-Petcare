@extends('layouts.sbadmin')

@section('title', 'Dashboard')

@section('content')
    {{-- Header Principal Mejorado --}}
    <div class="dashboard-header mb-4">
        <div class="row align-items-center">
            <div class="col-lg-8">
                <div class="dashboard-title-section">
                    <h1 class="dashboard-title mb-2">
                        <span class="title-icon">
                            <i class="fas fa-chart-pie"></i>
                        </span>
                        Panel de Control Administrativo
                    </h1>
                    <p class="dashboard-subtitle mb-0">
                        <i class="far fa-clock mr-2"></i>
                        <span>{{ \Carbon\Carbon::now()->isoFormat('dddd, D [de] MMMM [de] YYYY') }}</span>
                        <span class="mx-2">•</span>
                        <span>{{ \Carbon\Carbon::now()->format('H:i') }}</span>
                    </p>
                </div>
            </div>
            <div class="col-lg-4 text-lg-right mt-3 mt-lg-0">
                <div class="dashboard-user-info">
                    <div class="user-badge mb-2">
                        <i class="fas fa-user-shield mr-2"></i>
                        <strong>{{ auth()->user()->name }}</strong>
                    </div>
                    <div class="system-status">
                        <span class="status-indicator"></span>
                        <span class="status-text">Sistema Operativo</span>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Resumen Rápido con Estadísticas --}}
    <div class="stats-summary-card mb-4">
        <div class="row text-center">
            <div class="col-md-4">
                <div class="summary-item">
                    <i class="fas fa-paw summary-icon text-success"></i>
                    <div class="summary-value">{{ $stats['pets'] }}</div>
                    <div class="summary-label">Mascotas Registradas</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-item">
                    <i class="fas fa-calendar-day summary-icon text-warning"></i>
                    <div class="summary-value">{{ $stats['appointmentsToday'] }}</div>
                    <div class="summary-label">Citas de Hoy</div>
                </div>
            </div>
            <div class="col-md-4">
                <div class="summary-item">
                    <i class="fas fa-dollar-sign summary-icon text-primary"></i>
                    <div class="summary-value">S/ {{ number_format($stats['salesToday'], 2) }}</div>
                    <div class="summary-label">Ventas de Hoy</div>
                </div>
            </div>
        </div>
    </div>

    {{-- Título de Sección: KPIs --}}
    <div class="d-flex align-items-center mb-3">
        <h5 class="text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-tachometer-alt text-primary mr-2"></i>Indicadores Clave de Rendimiento
        </h5>
        <div class="ml-auto">
            <span class="text-muted small"><i class="fas fa-sync-alt mr-1"></i>Datos en tiempo real</span>
        </div>
    </div>

    {{-- KPIs (tarjetas estilo SBAdmin) --}}
    <div class="row">

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Propietarios</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['owners'] }}</div>
                    </div>
                    <i class="fas fa-users fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-success shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-success text-uppercase mb-1">Mascotas</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['pets'] }}</div>
                    </div>
                    <i class="fas fa-paw fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Adoptables</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['adoptablePets'] }}</div>
                    </div>
                    <i class="fas fa-heart fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-warning shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-warning text-uppercase mb-1">Citas hoy</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['appointmentsToday'] }}</div>
                    </div>
                    <i class="fas fa-calendar-check fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        {{-- KPIs extra --}}
        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-secondary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-secondary text-uppercase mb-1">Citas pendientes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['appointmentsPending'] }}</div>
                    </div>
                    <i class="fas fa-hourglass-half fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-dark shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-dark text-uppercase mb-1">Ventas hoy (S/.)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['salesToday'],2) }}</div>
                    </div>
                    <i class="fas fa-cash-register fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-primary shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-primary text-uppercase mb-1">Ventas del mes (S/.)</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ number_format($stats['salesMonth'],2) }}</div>
                    </div>
                    <i class="fas fa-chart-line fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-danger shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-danger text-uppercase mb-1">Bajo stock</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['lowStockProducts'] }}</div>
                    </div>
                    <i class="fas fa-box-open fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>

        <div class="col-xl-3 col-md-6 mb-4">
            <div class="card border-left-info shadow h-100 py-2">
                <div class="card-body d-flex justify-content-between align-items-center">
                    <div>
                        <div class="text-xs font-weight-bold text-info text-uppercase mb-1">Adopciones Pendientes</div>
                        <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $stats['adoptionsPending'] }}</div>
                    </div>
                    <i class="fas fa-hand-holding-heart fa-2x text-gray-300"></i>
                </div>
            </div>
        </div>
    </div>

    {{-- Título de Sección: Gráficos --}}
    <div class="d-flex align-items-center mb-3 mt-4">
        <h5 class="text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-chart-area text-primary mr-2"></i>Análisis Visual
        </h5>
    </div>

    {{-- Gráficos - Grid 2x2 --}}
    <div class="row">
        {{-- Gráfico 1: Ventas por mes --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-chart-line mr-2"></i>Ventas Últimos 12 Meses
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="salesChart" 
                                data-labels="{{ json_encode($salesByMonth->pluck('mes')) }}"
                                data-data="{{ json_encode($salesByMonth->pluck('total')) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico 2: Citas por Estado --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-calendar-alt mr-2"></i>Citas por Estado
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="appointmentsChart"
                                data-labels="{{ json_encode($appointmentsByStatus->pluck('estado')) }}"
                                data-data="{{ json_encode($appointmentsByStatus->pluck('total')) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico 3: Distribución por Especie --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-paw mr-2"></i>Distribución por Especie
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="speciesChart" 
                                data-labels="{{ json_encode($speciesDistribution->pluck('especie')) }}"
                                data-data="{{ json_encode($speciesDistribution->pluck('total')) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico 4: Registros Mensuales --}}
        <div class="col-lg-6 mb-4">
            <div class="card shadow h-100">
                <div class="card-header py-3 d-flex justify-content-between align-items-center">
                    <h6 class="m-0 font-weight-bold text-primary">
                        <i class="fas fa-users mr-2"></i>Registros Mensuales (Últimos 6 Meses)
                    </h6>
                </div>
                <div class="card-body">
                    <div class="chart-container" style="position: relative; height: 280px;">
                        <canvas id="registrosChart"
                                data-labels="{{ json_encode($registrosMensuales->pluck('mes')) }}"
                                data-mascotas="{{ json_encode($registrosMensuales->pluck('mascotas')) }}"
                                data-owners="{{ json_encode($registrosMensuales->pluck('owners')) }}">
                        </canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Título de Sección: Próximas Citas --}}
    <div class="d-flex align-items-center mb-3 mt-4">
        <h5 class="text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-calendar-check text-primary mr-2"></i>Próximas Citas
        </h5>
        <div class="ml-auto">
            <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-list mr-1"></i>Ver todas
            </a>
        </div>
    </div>

    {{-- Próximas citas --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-primary text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-clock mr-2"></i>Agenda - Próximos 5 Eventos
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Fecha/Hora</th>
                            <th>Mascota</th>
                            <th>Propietario</th>
                            <th>Tipo</th>
                            <th>Estado</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($upcomingAppointments as $cita)
                        <tr>
                            <td>{{ \Illuminate\Support\Carbon::parse($cita->inicio)->format('d/m/Y H:i') }}</td>
                            <td>{{ $cita->pet_nombre ?? '—' }}</td>
                            <td>{{ $cita->owner_nombre ?? '—' }}</td>
                            <td>{{ ucfirst($cita->tipo) }}</td>
                            <td>
                                <span class="badge
                                    @class([
                                        'badge-warning' => $cita->estado === 'PENDIENTE',
                                        'badge-primary' => $cita->estado === 'CONFIRMADA',
                                        'badge-success' => $cita->estado === 'COMPLETADA',
                                        'badge-danger'  => $cita->estado === 'NO_SHOW',
                                        'badge-secondary' => !in_array($cita->estado, ['PENDIENTE','CONFIRMADA','COMPLETADA','NO_SHOW'])
                                    ])">
                                    {{ $cita->estado }}
                                </span>
                            </td>
                        </tr>
                        @empty
                        <tr><td colspan="5" class="text-muted">Sin próximas citas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    {{-- Título de Sección: Top Productos --}}
    <div class="d-flex align-items-center mb-3 mt-4">
        <h5 class="text-gray-800 font-weight-bold mb-0">
            <i class="fas fa-trophy text-primary mr-2"></i>Productos Más Vendidos
        </h5>
        <div class="ml-auto">
            <a href="{{ route('sale.index') }}" class="btn btn-sm btn-outline-primary">
                <i class="fas fa-receipt mr-1"></i>Ver ventas
            </a>
        </div>
    </div>

    {{-- Top productos --}}
    <div class="card shadow mb-4">
        <div class="card-header py-3 bg-gradient-success text-white">
            <h6 class="m-0 font-weight-bold">
                <i class="fas fa-star mr-2"></i>Top 5 - Mayor Cantidad Vendida
            </h6>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table table-sm">
                    <thead class="thead-light">
                        <tr>
                            <th>Producto</th>
                            <th>Cantidad vendida</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($topProducts as $p)
                        <tr>
                            <td>{{ $p->nombre }}</td>
                            <td>{{ (int) $p->total_cantidad }}</td>
                        </tr>
                        @empty
                        <tr><td colspan="2" class="text-muted">Sin ventas registradas.</td></tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/dashboard.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/dashboard.js') }}" defer></script>
@endpush
