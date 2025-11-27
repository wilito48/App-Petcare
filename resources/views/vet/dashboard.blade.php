@extends('layouts.sbadmin')
@section('page-title', 'Panel del Veterinario')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard/vet/shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboard/vet/vet.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboard/vet/weather.css') }}">
@endpush

@section('content')
<div class="container-fluid vet-dashboard">

    {{-- Header Mejorado --}}
    <div class="dashboard-header shadow-lg mb-4">
        <div class="row align-items-center position-relative">
            <div class="col-lg-7">
                <h1 class="h2 mb-2 font-weight-bold">
                    <i class="fas fa-stethoscope mr-2"></i> Panel del Veterinario
                </h1>
                <p class="mb-0" style="opacity: 0.9;">
                    <i class="fas fa-calendar-alt mr-2"></i>
                    {{ now()->locale('es')->isoFormat('dddd, D [de] MMMM [de] YYYY') }}
                </p>
                <div id="minimalWeatherWidget" class="weather-widget-minimal mt-3"></div>
            </div>
            <div class="col-lg-5 mt-3 mt-lg-0">
                <div class="row g-3">
                    <div class="col-6">
                        <a href="{{ route('appointments.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-calendar-check"></i>
                            </div>
                            <div class="quick-action-text">
                                <div class="quick-action-title">Citas</div>
                                <small class="quick-action-subtitle">Ver todas</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('treatment.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-syringe"></i>
                            </div>
                            <div class="quick-action-text">
                                <div class="quick-action-title">Tratamientos</div>
                                <small class="quick-action-subtitle">Gestionar</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Estadísticas y Clima --}}
    <div class="row mb-4">
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card primary shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">
                                Citas Hoy
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['appointments_today'] }}</div>
                            <small class="text-muted">Programadas</small>
                        </div>
                        <div class="stat-icon text-primary">
                            <i class="fas fa-calendar-day"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card success shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-success text-uppercase mb-2">
                                Tratamientos Activos
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['active_treatments'] }}</div>
                            <small class="text-muted">En curso</small>
                        </div>
                        <div class="stat-icon text-success">
                            <i class="fas fa-syringe"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card info shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-info text-uppercase mb-2">
                                Pacientes Totales
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['total_pets'] }}</div>
                            <small class="text-muted">Registrados</small>
                        </div>
                        <div class="stat-icon text-info">
                            <i class="fas fa-paw"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card warning shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-warning text-uppercase mb-2">
                                Pendientes
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['pending_appointments'] }}</div>
                            <small class="text-muted">Por confirmar</small>
                        </div>
                        <div class="stat-icon text-warning">
                            <i class="fas fa-clock"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    {{-- Gráficos Principales --}}
    <div class="row mb-4">
        {{-- Gráfico de Citas por Mes --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-chart-bar text-primary"></i> Citas por Mes
                    </h6>
                    <small class="text-muted">Últimos 6 meses</small>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="appointmentsChart" 
                                data-chart-data='@json(["labels" => $appointmentsChart["labels"], "data" => $appointmentsChart["data"]])'></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Gráfico de Citas por Estado --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-chart-pie text-success"></i> Por Estado
                    </h6>
                    <small class="text-muted">Distribución</small>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="statusChart" 
                                data-chart-data='@json(["labels" => $statusChart["labels"], "data" => $statusChart["data"]])'></canvas>
                    </div>
                </div>
            </div>
        </div>
    </div>

    {{-- Especies y Citas del Día --}}
    <div class="row">
        {{-- Gráfico de Especies --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-paw text-info"></i> Especies Atendidas
                    </h6>
                    <small class="text-muted">Top especies</small>
                </div>
                <div class="card-body p-4">
                    <div class="chart-container">
                        <canvas id="speciesChart" 
                                data-chart-data='@json(["labels" => $speciesChart["labels"], "data" => $speciesChart["data"]])'></canvas>
                    </div>
                </div>
            </div>
        </div>

        {{-- Citas del Día --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-calendar-day text-primary"></i> Citas de Hoy
                    </h6>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-primary" style="border-radius: 20px;">
                        <i class="fas fa-calendar-alt mr-1"></i> Ver Todas
                    </a>
                </div>
                <div class="card-body p-4" style="max-height: 400px; overflow-y: auto;">
                    @forelse($todayAppointments as $appointment)
                        <div class="appointment-item d-flex align-items-center mb-3 p-3">
                            <img src="{{ $appointment->pet->foto === 'img/PetAvatarDefault.png' 
                                ? asset('img/PetAvatarDefault.png') 
                                : asset('storage/' . $appointment->pet->foto) }}" 
                                 class="rounded-circle pet-avatar-small mr-3" 
                                 alt="{{ $appointment->pet->nombre }}">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 font-weight-bold text-dark">{{ $appointment->pet->nombre }}</h6>
                                <small class="text-muted d-block mb-2">
                                    <i class="fas fa-user mr-1"></i> {{ $appointment->owner->nombre ?? 'Propietario' }}
                                    • <i class="fas fa-info-circle mr-1"></i> {{ $appointment->pet->specie->nombre ?? 'Especie' }}
                                </small>
                                <div>
                                    <span class="badge badge-{{ $appointment->estado === 'CONFIRMADA' ? 'success' : ($appointment->estado === 'PENDIENTE' ? 'warning' : 'secondary') }} badge-custom">
                                        {{ $appointment->estado }}
                                    </span>
                                    @if($appointment->tipo)
                                        <span class="badge badge-secondary badge-custom">
                                            <i class="fas fa-tag mr-1"></i>{{ ucfirst($appointment->tipo) }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div class="text-right d-flex flex-column align-items-end gap-2">
                                <div class="time-badge">
                                    <i class="fas fa-clock"></i> {{ $appointment->inicio->format('H:i') }}
                                </div>
                                <a href="{{ route('appointments.show', $appointment) }}" 
                                   class="btn btn-sm btn-outline-primary" style="border-radius: 20px;">
                                    <i class="fas fa-eye"></i> Ver
                                </a>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p class="mb-0">No hay citas programadas para hoy</p>
                            <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary mt-3" style="border-radius: 20px;">
                                <i class="fas fa-plus mr-1"></i> Agendar Cita
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="{{ asset('js/dashboard/vet/vet.js') }}"></script>
<script src="{{ asset('js/dashboard/vet/weather.js') }}"></script>
@endpush
