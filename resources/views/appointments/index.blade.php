@extends('layouts.sbadmin')
@section('title', 'Gestión de Citas | Petcare')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointments/index.css') }}">
@endpush

@section('content')

{{-- ALERTAS --}}
@if(session('success'))
    <x-alert type="success">{{ session('success') }}</x-alert>
@endif

@if(session('error'))
    <x-alert type="danger">{{ session('error') }}</x-alert>
@endif

@if ($errors->any())
    <div class="alert alert-danger alert-dismissible fade show shadow-sm" role="alert">
        <div class="d-flex align-items-start">
            <i class="fas fa-exclamation-circle fa-lg mr-2 mt-1"></i>
            <ul class="mb-0 pl-3">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@php
    $isAdmin   = auth()->user()->hasRole('admin');
    $isVet     = auth()->user()->hasRole('vet');
    $isClient  = auth()->user()->hasRole('client');

    function estadoBadge($estado) {
        return match($estado) {
            'PENDIENTE'          => 'warning',
            'CONFIRMADA'         => 'info',
            'EN_CONSULTA'        => 'primary',
            'COMPLETADA'         => 'success',
            'CANCELADA_ADMIN',
            'CANCELADA_VET',
            'CANCELADA_CLIENTE'  => 'secondary',
            'NO_SHOW'            => 'dark',
            default              => 'light',
        };
    }

    function riesgoBadge($bucket) {
        return match($bucket) {
            'alto'  => 'danger',
            'medio' => 'warning',
            default => 'success',
        };
    }
@endphp

<div class="container-fluid px-4">
    {{-- HEADER PRINCIPAL --}}
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h1 class="h3 mb-1 text-gray-800 font-weight-bold">
                <i class="fas fa-calendar-check text-primary mr-2"></i>
                Gestión de Citas
            </h1>
            <p class="text-muted mb-0">
                <small>Administra y supervisa todas las citas veterinarias</small>
            </p>
        </div>
        <div class="d-flex gap-2">
            <button id="btnExportCsv" class="btn btn-outline-primary btn-icon-split shadow-sm">
                <span class="icon">
                    <i class="fas fa-download"></i>
                </span>
                <span class="text">Exportar CSV</span>
            </button>
            @if ($isAdmin || $isClient)
                <a href="{{ route('appointments.create') }}" class="btn btn-primary shadow-sm">
                    <i class="fas fa-plus-circle mr-1"></i> Nueva Cita
                </a>
            @endif
        </div>
    </div>

    {{-- TARJETA DE FILTROS --}}
    <div class="card shadow-sm mb-4 border-left-primary">
        <div class="card-header bg-gradient-primary-subtle py-3">
            <h6 class="m-0 font-weight-bold text-primary">
                <i class="fas fa-filter mr-1"></i> Filtros de Búsqueda
            </h6>
        </div>
        <div class="card-body">
            <form method="GET" class="filter-form">
                <div class="row">
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="small font-weight-bold text-gray-700 mb-1">Fecha Inicio</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0">
                                    <i class="far fa-calendar-alt text-primary"></i>
                                </span>
                            </div>
                            <input type="date" name="desde" class="form-control border-left-0" value="{{ request('desde') }}">
                        </div>
                    </div>
                    <div class="col-lg-3 col-md-6 mb-3">
                        <label class="small font-weight-bold text-gray-700 mb-1">Fecha Fin</label>
                        <div class="input-group input-group-sm">
                            <div class="input-group-prepend">
                                <span class="input-group-text bg-light border-right-0">
                                    <i class="far fa-calendar-alt text-primary"></i>
                                </span>
                            </div>
                            <input type="date" name="hasta" class="form-control border-left-0" value="{{ request('hasta') }}">
                        </div>
                    </div>
                    <div class="col-lg-2 col-md-6 mb-3">
                        <label class="small font-weight-bold text-gray-700 mb-1">Estado</label>
                        <select name="estado" class="form-control form-control-sm">
                            <option value="">Todos los estados</option>
                            @foreach($estados as $estado)
                                <option value="{{ $estado }}" {{ request('estado') == $estado ? 'selected' : '' }}>
                                    {{ ucfirst(strtolower(str_replace('_',' ', $estado))) }}
                                </option>
                            @endforeach
                        </select>
                    </div>
                    @if($isAdmin)
                        <div class="col-lg-2 col-md-6 mb-3">
                            <label class="small font-weight-bold text-gray-700 mb-1">Veterinario</label>
                            <select name="vet_id" class="form-control form-control-sm">
                                <option value="">Todos</option>
                                @foreach($vets as $vet)
                                    <option value="{{ $vet->id }}" {{ (string)request('vet_id') === (string)$vet->id ? 'selected' : '' }}>
                                        {{ $vet->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                    @endif
                    <div class="col-lg-2 col-md-12 mb-3">
                        <label class="small d-block mb-1 invisible">Acción</label>
                        <button class="btn btn-primary btn-block btn-sm shadow-sm" type="submit">
                            <i class="fas fa-search mr-1"></i>Buscar
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    {{-- TABLA DE CITAS --}}
    <div class="card shadow-sm border-0">
        <div class="card-header bg-gradient-light py-3">
            <h6 class="m-0 font-weight-bold text-gray-800">
                <i class="fas fa-table mr-1"></i> Listado de Citas
                <span class="badge badge-primary badge-pill ml-2">{{ $appointments->total() }}</span>
            </h6>
        </div>
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover table-striped mb-0" id="citas-table">
                    <thead class="thead-gradient">
                        <tr>
                            <th class="text-center" width="60">
                                <i class="fas fa-hashtag"></i>
                            </th>
                            <th>
                                <i class="fas fa-paw mr-1"></i>Mascota
                            </th>
                            <th>
                                <i class="fas fa-user mr-1"></i>Dueño
                            </th>
                            <th>
                                <i class="fas fa-user-md mr-1"></i>Veterinario
                            </th>
                            <th>
                                <i class="far fa-clock mr-1"></i>Inicio
                            </th>
                            <th>
                                <i class="far fa-clock mr-1"></i>Fin
                            </th>
                            <th class="text-center">Tipo</th>
                            <th class="text-center">Estado</th>
                            <th class="text-center">Satisfacción</th>
                            <th class="text-center">
                                <i class="fas fa-exclamation-triangle mr-1"></i>Riesgo
                            </th>
                            <th class="text-center" width="180">Acciones</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($appointments as $a)
                        <tr id="row-{{ $a->id }}" data-id="{{ $a->id }}" data-show-url="{{ route('appointments.show', $a) }}" class="appointment-row">
                            <td class="text-center cell-id font-weight-bold text-primary">
                                #{{ $a->id }}
                            </td>
                            <td class="cell-pet">
                                <i class="fas fa-paw text-muted mr-1"></i>
                                {{ $a->pet->nombre ?? '—' }}
                            </td>
                            <td class="cell-owner">{{ $a->owner->nombre ?? '—' }}</td>
                            <td class="cell-vet">
                                <i class="fas fa-stethoscope text-info mr-1"></i>
                                {{ $a->vet->name ?? '—' }}
                            </td>
                            <td class="cell-inicio">
                                <small class="text-muted d-block">{{ $a->inicio->format('d/m/Y') }}</small>
                                <strong>{{ $a->inicio->format('H:i') }}</strong>
                            </td>
                            <td class="cell-fin">
                                <small class="text-muted d-block">{{ $a->fin->format('d/m/Y') }}</small>
                                <strong>{{ $a->fin->format('H:i') }}</strong>
                            </td>
                            <td class="text-center cell-tipo">
                                <span class="badge badge-soft-primary">{{ ucfirst($a->tipo) }}</span>
                            </td>
                            <td class="text-center cell-estado">
                                <span class="badge badge-{{ estadoBadge($a->estado) }} badge-pill">
                                    {{ ucfirst(strtolower(str_replace('_',' ', $a->estado))) }}
                                </span>
                            </td>
                            
                            {{-- ML FIELD: Satisfacción --}}
                            <td class="text-center cell-satisfaccion">
                                @if($a->satisfaccion)
                                    @for($i = 1; $i <= 5; $i++)
                                        @if($i <= $a->satisfaccion)
                                            <i class="fas fa-star text-warning" style="font-size: 0.75rem;"></i>
                                        @else
                                            <i class="far fa-star text-muted" style="font-size: 0.75rem;"></i>
                                        @endif
                                    @endfor
                                @else
                                    <span class="text-muted">—</span>
                                @endif
                            </td>
                            
                            <td class="text-center cell-riesgo">
                                @php
                                    $bucket = $a->riesgo_bucket ?? 'bajo';
                                    $prob   = isset($a->riesgo_no_show) ? round($a->riesgo_no_show * 100) : 0;
                                @endphp
                                <span class="badge badge-{{ riesgoBadge($bucket) }} badge-pill" 
                                      title="Probabilidad de no-show: {{ $prob }}%" 
                                      data-toggle="tooltip">
                                    {{ ucfirst($bucket) }}
                                </span>
                            </td>
                            <td class="text-center cell-actions">
                                <div class="btn-group btn-group-sm" role="group">
                                    <a href="{{ route('appointments.show', $a) }}" 
                                       class="btn btn-info" 
                                       title="Ver detalles"
                                       data-toggle="tooltip">
                                        <i class="fas fa-eye"></i>
                                    </a>

                                    @if(($isAdmin || $isClient) && $a->estado === 'PENDIENTE')
                                        <a href="{{ route('appointments.edit', $a) }}" 
                                           class="btn btn-warning" 
                                           title="Editar"
                                           data-toggle="tooltip">
                                            <i class="fas fa-edit"></i>
                                        </a>
                                    @endif

                                    @if($isAdmin && $a->estado === 'PENDIENTE')
                                        <form action="{{ route('appointments.confirmar', $a) }}" 
                                              method="POST"
                                              class="d-inline js-ajax js-ajax-confirm" 
                                              data-id="{{ $a->id }}">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-success" 
                                                    title="Confirmar cita"
                                                    data-toggle="tooltip">
                                                <i class="fas fa-check"></i>
                                            </button>
                                        </form>
                                    @endif

                                    @if(
                                        ($isAdmin && in_array($a->estado, ['PENDIENTE','CONFIRMADA']))
                                        || ($isClient && $a->estado === 'PENDIENTE')
                                    )
                                        <form action="{{ route('appointments.cancelar', $a) }}" 
                                              method="POST"
                                              class="d-inline js-ajax js-ajax-cancel" 
                                              data-id="{{ $a->id }}">
                                            @csrf
                                            <button type="submit" 
                                                    class="btn btn-danger" 
                                                    title="Cancelar cita"
                                                    data-toggle="tooltip">
                                                <i class="fas fa-times"></i>
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="10" class="text-center py-5 text-muted">
                                <i class="fas fa-inbox fa-3x mb-3 d-block text-gray-300"></i>
                                <p class="mb-0">No se encontraron citas con los filtros seleccionados</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
        @if($appointments->hasPages())
        <div class="card-footer bg-white border-top">
            <div class="d-flex justify-content-between align-items-center">
                <div class="text-muted small">
                    Mostrando {{ $appointments->firstItem() }} a {{ $appointments->lastItem() }} de {{ $appointments->total() }} registros
                </div>
                {{ $appointments->links() }}
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/appointments/index.js') }}"></script>
@endpush
