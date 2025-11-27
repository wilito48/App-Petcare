@extends('layouts.sbadmin')
@section('title', 'Detalle de Cita | Petcare')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointments/show.css') }}">
@endpush

@section('content')

{{-- ALERTAS --}}
@if(session('success'))
    <x-alert type="success">{{ session('success') }}</x-alert>
@endif
@if(session('error'))
    <x-alert type="danger">{{ session('error') }}</x-alert>
@endif

@php
    $a = $appointment;
    $isAdmin  = auth()->user()->hasRole('admin');
    $isVet    = auth()->user()->hasRole('vet');
    $isClient = auth()->user()->hasRole('client');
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
@endphp

<div class="container-fluid px-3 px-md-4 px-lg-5">
    <div class="card shadow-lg border-0 my-4">
        <div class="card-header bg-primary text-white py-3 py-md-4">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <h4 class="mb-0">
                    <i class="fas fa-calendar-check mr-2"></i>
                    <span class="d-none d-sm-inline">Detalle de cita</span>
                    <span class="d-inline d-sm-none">Cita</span>
                    <span class="badge badge-light text-primary ml-2 px-3 py-2">#{{ $a->id }}</span>
                </h4>
                <a href="{{ route('appointments.index') }}" class="btn btn-light btn-sm px-3 py-2">
                    <i class="fas fa-arrow-left mr-2"></i>
                    <span class="d-none d-sm-inline">Volver</span>
                </a>
            </div>
        </div>

        <div class="card-body bg-light p-3 p-md-4 p-lg-5">
            {{-- Foto de mascota en móvil (arriba) --}}
            @if($a->pet && $a->pet->foto)
                <div class="d-block d-lg-none text-center mb-4 pb-3">
                    <img
                        src="{{ $a->pet->foto === 'img/PetAvatarDefault.png'
                                ? asset('img/PetAvatarDefault.png')
                                : asset('storage/'.$a->pet->foto) }}"
                        class="img-thumbnail rounded shadow-sm border border-primary cursor-zoom"
                        style="max-width: 200px; transition: box-shadow .15s;"
                        id="petPhotoMobile"
                        alt="Foto de la mascota"
                        data-toggle="modal"
                        data-target="#photoModal"
                    >
                </div>
            @endif

            <div class="row mb-4 mb-md-5">
                <div class="col-12 col-lg-7 mb-4 mb-lg-0">
                    <div class="info-section">
                        <table class="table table-borderless mb-0 table-detail">
                            <tbody>
                                <tr>
                                    <th><i class="fas fa-paw text-primary mr-2"></i>Mascota:</th>
                                    <td>
                                        <span class="font-weight-bold">{{ $a->pet->nombre ?? '—' }}</span>
                                        @if($a->pet?->raza)
                                            <span class="badge badge-info ml-2 mt-1 mt-sm-0">{{ $a->pet->raza }}</span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-user text-secondary mr-2"></i>Dueño:</th>
                                    <td>{{ $a->owner->nombre ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-user-md text-info mr-2"></i>Veterinario:</th>
                                    <td>{{ $a->vet->name ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="far fa-clock text-warning mr-2"></i>Inicio:</th>
                                    <td>{{ $a->inicio->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th><i class="far fa-clock text-warning mr-2"></i>Fin:</th>
                                    <td>{{ $a->fin->format('d/m/Y H:i') }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-tasks text-success mr-2"></i>Tipo:</th>
                                    <td><span class="badge badge-primary px-3 py-2">{{ ucfirst($a->tipo) }}</span></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-flag text-secondary mr-2"></i>Estado:</th>
                                    <td>
                                        <span class="badge badge-{{ estadoBadge($a->estado) }} badge-pill px-3 py-2">
                                            {{ ucfirst(strtolower(str_replace('_',' ', $a->estado))) }}
                                        </span>
                                    </td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-bullhorn text-warning mr-2"></i>Motivo:</th>
                                    <td>{{ $a->motivo ?? '—' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-align-left text-primary mr-2"></i>Notas:</th>
                                    <td><pre class="mb-0">{{ $a->notas ?? '—' }}</pre></td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-money-bill-wave text-success mr-2"></i>Precio:</th>
                                    <td>{{ $a->precio !== null ? 'S/ '.number_format($a->precio,2) : '—' }}</td>
                                </tr>
                                <tr>
                                    <th><i class="fas fa-globe text-info mr-2"></i>Canal:</th>
                                    <td><span class="badge badge-info text-uppercase px-3 py-2">{{ $a->canal }}</span></td>
                                </tr>
                                @if(isset($a->riesgo_bucket))
                                <tr>
                                    <th><i class="fas fa-exclamation-triangle text-danger mr-2"></i>Riesgo:</th>
                                    <td>
                                        @php
                                            $prob = isset($a->riesgo_no_show) ? round($a->riesgo_no_show*100) : 0;
                                            $badge = $a->riesgo_bucket === 'alto' ? 'danger' : ($a->riesgo_bucket === 'medio' ? 'warning' : 'success');
                                        @endphp
                                        <span class="badge badge-{{ $badge }} px-3 py-2">{{ ucfirst($a->riesgo_bucket) }}</span>
                                        <small class="text-muted ml-2">({{ $prob }}%)</small>
                                    </td>
                                </tr>
                                @endif
                                
                                {{-- ML FIELDS --}}
                                @if($a->diagnostico_principal)
                                <tr>
                                    <th><i class="fas fa-stethoscope text-info mr-2"></i>Diagnóstico:</th>
                                    <td><span class="badge badge-info px-3 py-2">{{ $a->diagnostico_principal }}</span></td>
                                </tr>
                                @endif
                                
                                @if($a->peso_registrado)
                                <tr>
                                    <th><i class="fas fa-weight text-success mr-2"></i>Peso Registrado:</th>
                                    <td>{{ number_format($a->peso_registrado, 2) }} kg</td>
                                </tr>
                                @endif
                                
                                @if($a->satisfaccion)
                                <tr>
                                    <th><i class="fas fa-star text-warning mr-2"></i>Satisfacción:</th>
                                    <td>
                                        @for($i = 1; $i <= 5; $i++)
                                            @if($i <= $a->satisfaccion)
                                                <i class="fas fa-star text-warning"></i>
                                            @else
                                                <i class="far fa-star text-muted"></i>
                                            @endif
                                        @endfor
                                        <small class="text-muted ml-2">({{ $a->satisfaccion }}/5)</small>
                                    </td>
                                </tr>
                                @endif
                                
                                @if($a->duracion_real)
                                <tr>
                                    <th><i class="fas fa-clock text-primary mr-2"></i>Duración Real:</th>
                                    <td>{{ $a->duracion_real }} minutos</td>
                                </tr>
                                @endif
                            </tbody>
                        </table>
                    </div>
                </div>

                {{-- Foto de mascota en desktop (derecha) --}}
                @if($a->pet && $a->pet->foto)
                    <div class="col-lg-5 d-none d-lg-flex flex-column align-items-center justify-content-center">
                        <img
                            src="{{ $a->pet->foto === 'img/PetAvatarDefault.png'
                                    ? asset('img/PetAvatarDefault.png')
                                    : asset('storage/'.$a->pet->foto) }}"
                            class="img-thumbnail rounded shadow border border-primary cursor-zoom"
                            style="max-width: 240px; transition: box-shadow .15s;"
                            id="petPhoto"
                            alt="Foto de la mascota"
                            data-toggle="modal"
                            data-target="#photoModal"
                        >
                    </div>
                @endif
            </div>

            {{-- Separador visual --}}
            <hr class="my-4">

            {{-- Botones de acción --}}
            <div class="row">
                <div class="col-12">
                    <div class="d-flex flex-wrap justify-content-center justify-content-md-end action-buttons">
                        @if(($isAdmin || ($isVet && $a->vet_id === auth()->id())) && $a->estado === 'PENDIENTE')
                            <form method="POST" action="{{ route('appointments.confirmar', $a) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success px-4 py-2 m-2">
                                    <i class="fas fa-check mr-2"></i>
                                    <span class="d-none d-sm-inline">Confirmar</span>
                                </button>
                            </form>
                        @endif
                        @if(($isAdmin || $isClient) && $a->estado === 'PENDIENTE')
                            <a href="{{ route('appointments.edit',$a) }}" class="btn btn-warning px-4 py-2 m-2">
                                <i class="fas fa-edit mr-2"></i>
                                <span class="d-none d-sm-inline">Editar</span>
                            </a>
                        @endif
                        @if(
                            ($isAdmin && in_array($a->estado,['PENDIENTE','CONFIRMADA'])) ||
                            ($isClient && $a->estado === 'PENDIENTE')
                        )
                            <form method="POST" action="{{ route('appointments.cancelar', $a) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-danger px-4 py-2 m-2">
                                    <i class="fas fa-times mr-2"></i>
                                    <span class="d-none d-sm-inline">Cancelar</span>
                                </button>
                            </form>
                        @endif
                        @if($isVet && $a->estado === 'CONFIRMADA' && $a->vet_id === auth()->id())
                            <form method="POST" action="{{ route('appointments.checkin', $a) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-primary px-4 py-2 m-2">
                                    <i class="fas fa-door-open mr-2"></i>
                                    <span class="d-none d-sm-inline">Iniciar</span>
                                </button>
                            </form>
                        @endif
                        @if(($isAdmin || $isVet) && $a->estado === 'EN_CONSULTA' && $a->vet_id === auth()->id())
                            <form method="POST" action="{{ route('appointments.finalizar', $a) }}" class="d-inline">
                                @csrf
                                <button type="submit" class="btn btn-success px-4 py-2 m-2">
                                    <i class="fas fa-flag-checkered mr-2"></i>
                                    <span class="d-none d-sm-inline">Finalizar</span>
                                </button>
                            </form>
                        @endif
                    </div>
                </div>
            </div>

            {{-- Historial de acciones --}}
            @php $logs = $a->auditLogs()->with('user')->latest()->get(); @endphp
            @if($logs->count())
                <div class="mt-5 pt-3 block-history">
                    <h5 class="mb-3 mb-md-4">
                        <i class="fas fa-history mr-2"></i>Historial de Acciones
                    </h5>
                    <ul class="list-group shadow-sm">
                        @foreach($logs as $log)
                            <li class="list-group-item py-3 px-3 px-md-4 mb-2">
                                <div class="d-flex flex-column flex-sm-row align-items-start">
                                    <span class="text-secondary small mr-3 mb-2 mb-sm-0" style="min-width: 110px;">
                                        {{ $log->created_at->format('d/m/Y H:i') }}
                                    </span>
                                    <div class="flex-grow-1">
                                        <b class="d-block d-sm-inline">{{ ucfirst($log->action) }}</b>
                                        <span class="mx-2 d-none d-sm-inline">—</span>
                                        <span class="text-primary d-block d-sm-inline mt-1 mt-sm-0">{{ $log->user->name }}</span>
                                        @if($log->description)
                                            <small class="text-muted d-block mt-2">
                                                <i class="fas fa-info-circle mr-1"></i>{{ $log->description }}
                                            </small>
                                        @endif
                                    </div>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            @endif
        </div>
    </div>
</div>

{{-- Modal para ampliar foto --}}
<div class="modal fade" id="photoModal" tabindex="-1" role="dialog" aria-labelledby="photoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
        <div class="modal-content bg-transparent border-0">
            <div class="modal-body d-flex justify-content-center align-items-center p-3 p-md-4">
                <img
                    src="{{ $a->pet->foto === 'img/PetAvatarDefault.png'
                            ? asset('img/PetAvatarDefault.png')
                            : asset('storage/'.$a->pet->foto) }}"
                    class="img-fluid rounded shadow-lg"
                    style="max-height: 85vh; background: #fff;"
                    alt="Foto de la mascota ampliada"
                >
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/appointments/show.js') }}"></script>
@endpush
