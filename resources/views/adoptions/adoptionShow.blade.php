@extends('layouts.sbadmin')
@section('page-title', 'Datos de la Empresa')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/adoptions/adoptionShow.css') }}">
@endpush

@section('content')

@php
  $pet       = $adoption->pet;
  $owner     = $adoption->owner;
  $petName   = $pet->nombre ?? '—';
  $ownerName = $owner->nombre ?? 'No asignado';
  $petPhoto  = ($pet && $pet->foto)
    ? asset('storage/' . $pet->foto)
    : 'https://ui-avatars.com/api/?name=' . urlencode($petName) . '&background=ded7be&color=5a5a5a&size=128';

  $estadoIcon = match($adoption->estado) {
    'pendiente' => 'fa-clock',
    'aprobada'  => 'fa-check',
    'rechazada' => 'fa-times',
    default     => 'fa-info'
  };
@endphp

<div class="adoption-show card shadow mb-4" aria-labelledby="adoptionTitle">
  {{-- Header cálido con avatar, estado y acciones rápidas --}}
  <div class="card-header py-3">
    <div class="adoption-show-header d-flex align-items-center justify-content-between flex-wrap">
      <div class="d-flex align-items-center mb-3 mb-md-0">
        <img src="{{ $petPhoto }}" alt="Foto de {{ $petName }}" class="pet-avatar mr-3" />
        <div>
          <h4 id="adoptionTitle" class="m-0 font-weight-bold text-white">
            Adopción #{{ str_pad($adoption->id, 4, '0', STR_PAD_LEFT) }}
          </h4>
          <p class="header-subtitle text-white-50 mb-0">
            <i class="fas fa-paw mr-1" aria-hidden="true"></i> {{ $petName }}
            @if($owner)
              <span class="dot mx-2" aria-hidden="true"></span>
              <i class="fas fa-user mr-1" aria-hidden="true"></i> {{ $ownerName }}
            @endif
          </p>
        </div>
      </div>

      {{-- Estado + Acciones rápidas --}}
      <div class="text-right header-actions">
        <div class="mb-2">
          <span class="status-chip
            @if($adoption->estado === 'pendiente') chip-pending
            @elseif($adoption->estado === 'aprobada') chip-approved
            @elseif($adoption->estado === 'rechazada') chip-rejected
            @else chip-neutral @endif"
            aria-label="Estado: {{ ucfirst($adoption->estado) }}">
            <i class="fas {{ $estadoIcon }} mr-1" aria-hidden="true"></i>
            {{ ucfirst($adoption->estado) }}
          </span>
        </div>

<div class="quick-actions btn-group" role="group" aria-label="Acciones rápidas">
  <button type="button" class="btn btn-ghost" title="Imprimir"
          onclick="window.print()">
    <i class="fas fa-print"></i> Imprimir
  </button>
  @if($pet)
    <a class="btn btn-ghost" title="Ver mascota" href="{{ route('pet.show', $pet->id ?? 0) }}">
      <i class="fas fa-external-link-alt"></i> Ver Mascota
    </a>
  @endif
  @if($owner && $owner->user_id)
    <a class="btn btn-ghost" title="Ver solicitante" href="{{ route('user.show', $owner->user_id) }}">
      <i class="fas fa-user-circle"></i> Solicitante
    </a>
  @endif
</div>

      </div>
    </div>

    {{-- Timeline de fechas --}}
    <div class="dates-timeline mt-3" aria-label="Línea de tiempo">
      <div class="timeline">
        <div class="timeline-item" aria-label="Fecha de solicitud">
          <div class="timeline-dot" aria-hidden="true"></div>
          <div class="timeline-content">
            <div class="t-label">Solicitud</div>
            <div class="t-value">
              {{ \Carbon\Carbon::parse($adoption->fecha_solicitud)->format('d/m/Y') }}
            </div>
          </div>
        </div>
        <div class="timeline-line" aria-hidden="true"></div>
        <div class="timeline-item" aria-label="Fecha de resolución">
          <div class="timeline-dot {{ $adoption->fecha_resolucion ? 'filled' : '' }}" aria-hidden="true"></div>
          <div class="timeline-content">
            <div class="t-label">Resolución</div>
            <div class="t-value">
              {{ $adoption->fecha_resolucion ? \Carbon\Carbon::parse($adoption->fecha_resolucion)->format('d/m/Y') : '—' }}
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  {{-- Body --}}
  <div class="card-body">
    {{-- Mensajes --}}
    @if(session('message'))
      <div class="alert alert-success" role="status">{{ session('message') }}</div>
    @endif

    @if($errors->any())
      <div class="alert alert-danger" role="alert">
        <ul class="mb-0">
          @foreach($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    {{-- Grid de información --}}
    <div class="row info-grid">
      <div class="col-md-6 mb-3">
        <div class="info-card">
          <div class="info-title"><i class="fas fa-info-circle mr-2" aria-hidden="true"></i>Detalle</div>
          <div class="kv">
            <div class="kv-row">
              <div class="kv-label">Mascota</div>
              <div class="kv-value">{{ $petName }}</div>
            </div>
            <div class="kv-row">
              <div class="kv-label">Especie</div>
              <div class="kv-value">{{ $pet->specie->nombre ?? '—' }}</div>
            </div>
<div class="kv-row">
  <div class="kv-label">Edad</div>
  <div class="kv-value">{{ $pet->edad ?? '—' }}</div>
</div>
<div class="kv-row">
  <div class="kv-label">Sexo</div>
  <div class="kv-value">
    @if($pet->sexo === 'H')
      <span class="badge badge-female"><i class="fas fa-venus"></i> Hembra</span>
    @elseif($pet->sexo === 'M')
      <span class="badge badge-male"><i class="fas fa-mars"></i> Macho</span>
    @else
      <span class="badge badge-secondary">{{ $pet->sexo ?? '—' }}</span>
    @endif
  </div>
</div>


            <div class="kv-row">
              <div class="kv-label">Solicitante</div>
              <div class="kv-value">{{ $ownerName }}</div>
            </div>
            <div class="kv-row">
              <div class="kv-label">Estado</div>
              <div class="kv-value">
                <span class="status-dot
                  @if($adoption->estado === 'pendiente') dot-pending
                  @elseif($adoption->estado === 'aprobada') dot-approved
                  @elseif($adoption->estado === 'rechazada') dot-rejected
                  @else dot-neutral @endif"></span>
                {{ ucfirst($adoption->estado) }}
              </div>
            </div>
          </div>
        </div>
      </div>

      <div class="col-md-6 mb-3">
        <div class="info-card">
          <div class="info-title"><i class="far fa-calendar-alt mr-2" aria-hidden="true"></i>Fechas</div>
          <div class="kv">
            <div class="kv-row">
              <div class="kv-label">Solicitud</div>
              <div class="kv-value">
                {{ \Carbon\Carbon::parse($adoption->fecha_solicitud)->format('d/m/Y') }}
              </div>
            </div>
            <div class="kv-row">
              <div class="kv-label">Resolución</div>
              <div class="kv-value">
                {{ $adoption->fecha_resolucion ? \Carbon\Carbon::parse($adoption->fecha_resolucion)->format('d/m/Y') : '—' }}
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Notas --}}
      <div class="col-12 mb-2">
        <div class="info-card">
          <div class="info-title"><i class="fas fa-sticky-note mr-2" aria-hidden="true"></i>Notas</div>
          <p class="mb-0 text-muted">{{ $adoption->notas ?? '—' }}</p>
        </div>
      </div>

      {{-- Motivo de rechazo --}}
      @if($adoption->estado === 'rechazada' && $adoption->motivo_rechazo)
        <div class="col-12">
          <div class="alert alert-danger mb-0">
            <strong>Motivo del rechazo:</strong> {{ $adoption->motivo_rechazo }}
          </div>
        </div>
      @endif
    </div>

    {{-- Acciones --}}
    <div class="actions-bar d-flex justify-content-between align-items-center mt-3">
      <a href="{{ route('adoption.index') }}" class="btn btn-secondary" title="Volver al listado">
        <i class="fas fa-arrow-left"></i> Volver
      </a>

      @if($adoption->estado === 'pendiente' && Auth::user()->hasAnyRole(['admin','vet']))
        <div class="btn-group" role="group" aria-label="Aprobar o rechazar adopción">
          <form action="{{ route('panel.adoption.approve', $adoption->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-success"
              onclick="return confirm('¿Confirmar aprobación de esta adopción?')"
              title="Aprobar adopción">
              <i class="fas fa-check"></i> Aprobar
            </button>
          </form>
          <form action="{{ route('panel.adoption.reject', $adoption->id) }}" method="POST" class="d-inline">
            @csrf
            <button type="submit" class="btn btn-danger"
              onclick="return confirm('¿Confirmar rechazo de esta adopción?')"
              title="Rechazar adopción">
              <i class="fas fa-times"></i> Rechazar
            </button>
          </form>
        </div>
      @endif
    </div>
  </div>
</div>
@endsection
