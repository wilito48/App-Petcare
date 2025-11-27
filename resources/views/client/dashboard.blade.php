@extends('layouts.sbadmin')
@section('page-title', 'Mi Panel')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/dashboard/client/shared.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboard/client/client.css') }}">
<link rel="stylesheet" href="{{ asset('css/dashboard/client/weather.css') }}">
@endpush

@section('content')
<div class="container-fluid client-dashboard">

    {{-- Header Mejorado --}}
    <div class="dashboard-header shadow-lg mb-4">
        <div class="row align-items-center position-relative">
            <div class="col-lg-7">
                <h1 class="h2 mb-2 font-weight-bold">
                    <i class="fas fa-home mr-2"></i> ¡Bienvenido de nuevo, {{ Auth::user()->name }}!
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
                                <i class="fas fa-calendar-plus"></i>
                            </div>
                            <div class="quick-action-text">
                                <div class="quick-action-title">Nueva Cita</div>
                                <small class="quick-action-subtitle">Agendar</small>
                            </div>
                        </a>
                    </div>
                    <div class="col-6">
                        <a href="{{ route('pet.index') }}" class="quick-action-btn">
                            <div class="quick-action-icon">
                                <i class="fas fa-paw"></i>
                            </div>
                            <div class="quick-action-text">
                                <div class="quick-action-title">Mis Mascotas</div>
                                <small class="quick-action-subtitle">Ver todas</small>
                            </div>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @if(!$stats)
        {{-- Mensaje si no tiene owner asociado --}}
        <div class="alert alert-warning shadow-sm border-0" style="border-left: 4px solid #f6c23e;">
            <div class="d-flex align-items-center">
                <i class="fas fa-exclamation-triangle fa-2x mr-3"></i>
                <div>
                    <h5 class="mb-1">Perfil Incompleto</h5>
                    <p class="mb-0">No tienes un perfil de propietario asociado. Por favor, contacta al administrador.</p>
                </div>
            </div>
        </div>
    @else

    {{-- Estadísticas y Clima --}}
    <div class="row mb-4">
        <div class="col-xl col-md-6 mb-4">
            <div class="card stat-card primary shadow-sm h-100">
                <div class="card-body p-4">
                    <div class="d-flex justify-content-between align-items-center">
                        <div>
                            <div class="text-xs font-weight-bold text-primary text-uppercase mb-2">
                                Mis Mascotas
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['total_pets'] }}</div>
                            <small class="text-muted">Registradas</small>
                        </div>
                        <div class="stat-icon text-primary">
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
                                Citas Próximas
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['upcoming_appointments'] }}</div>
                            <small class="text-muted">Pendientes</small>
                        </div>
                        <div class="stat-icon text-warning">
                            <i class="fas fa-calendar-check"></i>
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
                                Tratamientos
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['active_treatments'] }}</div>
                            <small class="text-muted">Activos</small>
                        </div>
                        <div class="stat-icon text-info">
                            <i class="fas fa-syringe"></i>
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
                                Completadas
                            </div>
                            <div class="h3 mb-0 font-weight-bold text-gray-800">{{ $stats['completed_appointments'] }}</div>
                            <small class="text-muted">Citas totales</small>
                        </div>
                        <div class="stat-icon text-success">
                            <i class="fas fa-check-circle"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>


    </div>

    {{-- Gráfico de Citas --}}
    <div class="row mb-4">
        <div class="col-12">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-chart-area text-primary"></i> Historial de Citas
                    </h6>
                    <small class="text-muted">Últimos 6 meses</small>
                </div>
                <div class="card-body p-4">
                    <canvas id="appointmentsChart" 
                            height="80" 
                            data-chart-data='@json(["labels" => $appointmentsChart["labels"], "data" => $appointmentsChart["data"]])'></canvas>
                </div>
            </div>
        </div>
    </div>

    {{-- Mascotas y Citas --}}
    <div class="row">
        {{-- Mis Mascotas --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-paw text-primary"></i> Mis Mascotas
                    </h6>
                    <a href="{{ route('pet.index') }}" class="btn btn-sm btn-primary" style="border-radius: 20px;">
                        <i class="fas fa-plus mr-1"></i> Ver Todas
                    </a>
                </div>
                <div class="card-body p-4">
                    @forelse($pets->take(4) as $pet)
                        <div class="pet-card-mini d-flex align-items-center mb-3 p-3" 
                             onclick="window.location='{{ route('pet.show', $pet) }}'">
                            <img src="{{ $pet->foto === 'img/PetAvatarDefault.png' 
                                ? asset('img/PetAvatarDefault.png') 
                                : asset('storage/' . $pet->foto) }}" 
                                 class="rounded-circle pet-avatar mr-3" alt="{{ $pet->nombre }}">
                            <div class="flex-grow-1">
                                <h6 class="mb-1 font-weight-bold text-dark">{{ $pet->nombre }}</h6>
                                <small class="text-muted d-block">
                                    <i class="fas fa-info-circle mr-1"></i>
                                    {{ $pet->specie->nombre ?? 'Especie' }} • {{ $pet->raza ?? 'Sin raza' }}
                                </small>
                                <div class="mt-1">
                                    @if($pet->sexo === 'M')
                                        <span class="badge badge-primary badge-custom">
                                            <i class="fas fa-mars"></i> Macho
                                        </span>
                                    @elseif($pet->sexo === 'H')
                                        <span class="badge badge-danger badge-custom">
                                            <i class="fas fa-venus"></i> Hembra
                                        </span>
                                    @endif
                                    @if($pet->edad)
                                        <span class="badge badge-info badge-custom">
                                            <i class="fas fa-birthday-cake"></i> {{ $pet->edad }}
                                        </span>
                                    @endif
                                </div>
                            </div>
                            <div>
                                <i class="fas fa-chevron-right text-muted"></i>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-paw"></i>
                            <p class="mb-0">No tienes mascotas registradas</p>
                            <a href="{{ route('pet.create') }}" class="btn btn-sm btn-primary mt-3" style="border-radius: 20px;">
                                <i class="fas fa-plus mr-1"></i> Registrar Primera Mascota
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>

        {{-- Próximas Citas --}}
        <div class="col-xl-6 mb-4">
            <div class="card shadow-sm border-0" style="border-radius: 15px;">
                <div class="card-header-custom d-flex justify-content-between align-items-center">
                    <h6 class="section-title mb-0">
                        <i class="fas fa-calendar-alt text-primary"></i> Próximas Citas
                    </h6>
                    <a href="{{ route('appointments.index') }}" class="btn btn-sm btn-primary" style="border-radius: 20px;">
                        <i class="fas fa-calendar-plus mr-1"></i> Nueva Cita
                    </a>
                </div>
                <div class="card-body p-4">
                    @forelse($upcomingAppointments as $appointment)
                        <div class="appointment-card d-flex align-items-center mb-3 p-3">
                            <div class="appointment-date mr-3">
                                <div class="font-weight-bold" style="font-size: 1.5rem; line-height: 1;">
                                    {{ $appointment->inicio->format('d') }}
                                </div>
                                <small style="font-size: 0.7rem; opacity: 0.9;">
                                    {{ $appointment->inicio->locale('es')->isoFormat('MMM') }}
                                </small>
                            </div>
                            <div class="flex-grow-1">
                                <h6 class="mb-1 font-weight-bold text-dark">{{ $appointment->pet->nombre ?? 'Mascota' }}</h6>
                                <small class="text-muted d-block mb-2">
                                    <i class="fas fa-clock mr-1"></i> {{ $appointment->inicio->format('H:i') }}
                                    • <i class="fas fa-user-md mr-1"></i> Dr. {{ $appointment->vet->name ?? 'Veterinario' }}
                                </small>
                                <span class="badge badge-{{ $appointment->estado === 'CONFIRMADA' ? 'success' : 'warning' }} badge-custom">
                                    {{ $appointment->estado }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="empty-state">
                            <i class="fas fa-calendar-times"></i>
                            <p class="mb-0">No tienes citas próximas</p>
                            <a href="{{ route('appointments.create') }}" class="btn btn-sm btn-primary mt-3" style="border-radius: 60px;">
                                <i class="fas fa-plus mr-1"></i> Agendar Cita
                            </a>
                        </div>
                    @endforelse
                </div>
            </div>
        </div>
    </div>

    @endif

</div>
@endsection

@push('scripts')
<script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
<script src="{{ asset('js/dashboard/client/client.js') }}"></script>
<script src="{{ asset('js/dashboard/client/weather.js') }}"></script>
@endpush
