@extends('layouts.sbadmin')
@section('page-title', 'Tratamiento')
@section('content')
<link rel="icon" href="{{ asset('img/DrtreatmentLogo.png') }}" type="image/png">

<div class="container-fluid">

  <!-- Encabezado -->
  <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap">
    <div class="d-flex align-items-center mb-3 mb-md-0">
      <div class="rounded-circle text-white d-flex align-items-center justify-content-center mr-3 treatment-header-icon">
        <i class="fas {{ $treatment->tipo === 'vacuna' ? 'fa-syringe' : 'fa-pills' }} fa-lg"></i>
      </div>
      <div>
        <h1 class="h3 mb-1 font-weight-bold text-dark">{{ $treatment->nombre }}</h1>
        <div class="text-muted d-flex align-items-center flex-wrap" style="font-size: 0.9rem;">
          <span class="mr-3">
            <i class="far fa-clock mr-1"></i>
            {{ $treatment->created_at->format('d/m/Y H:i') }}
          </span>
          @if($treatment->user) 
            <span>
              <i class="fas fa-user-md mr-1"></i>{{ $treatment->user->name }}
            </span>
          @endif
        </div>
      </div>
    </div>
    <a class="btn btn-outline-primary btn-custom" href="{{ route('treatment.index') }}">
      <i class="fas fa-arrow-left mr-2"></i>Volver a la lista
    </a>
  </div>

  <!-- Badges de estado -->
  <div class="d-flex flex-wrap mb-4" style="gap: 0.75rem;">
    @php 
      $config = $treatment->status_badge_config;
    @endphp
    <span class="badge badge-{{ $config['color'] }} badge-custom px-4 py-2 shadow-sm">
      @if($config['pulse'])
        <span class="status-indicator bg-white"></span>
      @else
        <i class="fas {{ $config['icon'] }} mr-1"></i>
      @endif
      {{ ucfirst($treatment->estado) }}
    </span>
    <span class="badge badge-primary badge-custom px-4 py-2 shadow-sm">
      <i class="fas {{ $treatment->tipo === 'vacuna' ? 'fa-syringe' : 'fa-capsules' }} mr-2"></i>
      {{ ucfirst($treatment->tipo) }}
    </span>
    <span class="badge badge-info badge-custom px-4 py-2 shadow-sm">
      <i class="fas fa-redo-alt mr-2"></i>
      Cada {{ ucfirst($treatment->frecuencia) }}
    </span>
    <span class="badge badge-{{ $treatment->is_expired ? 'danger' : 'dark' }} badge-custom px-4 py-2 shadow-sm">
      <i class="far fa-calendar-alt mr-2"></i>
      {{ $treatment->is_expired ? '⚠️ Caducado' : 'Vigente' }} · {{ $treatment->formatted_expiration }}
    </span>
  </div>

  <!-- Tarjetas de métricas -->
  <div class="row mb-4">
    <div class="col-lg-4 col-md-6 mb-3">
      <div class="card shadow-sm h-100 metric-card" style="border-left: 4px solid #4e73df !important;">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col">
              <div class="text-xs font-weight-bold text-primary text-uppercase mb-2" style="letter-spacing: 0.8px;">
                💊 Dosis prescrita
              </div>
              <div class="h3 mb-0 font-weight-bold text-dark">
                {{ $treatment->dosis }}
                <span class="h6 text-muted font-weight-normal">ml/mg</span>
              </div>
            </div>
            <div class="col-auto">
              <div class="metric-icon-wrapper d-flex align-items-center justify-content-center" style="background-color: rgba(78, 115, 223, 0.1);">
                <i class="fas fa-prescription-bottle-alt fa-lg text-primary"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-3">
      <div class="card shadow-sm h-100 metric-card" style="border-left: 4px solid #36b9cc !important;">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col">
              <div class="text-xs font-weight-bold text-info text-uppercase mb-2" style="letter-spacing: 0.8px;">
                🔄 Frecuencia
              </div>
              <div class="h3 mb-0 font-weight-bold text-dark">{{ ucfirst($treatment->frecuencia) }}</div>
            </div>
            <div class="col-auto">
              <div class="metric-icon-wrapper d-flex align-items-center justify-content-center" style="background-color: rgba(54, 185, 204, 0.1);">
                <i class="fas fa-redo fa-lg text-info"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
    
    <div class="col-lg-4 col-md-6 mb-3">
      <div class="card shadow-sm h-100 metric-card" style="border-left: 4px solid {{ $treatment->is_expired ? '#e74a3b' : '#1cc88a' }} !important;">
        <div class="card-body">
          <div class="row no-gutters align-items-center">
            <div class="col">
              <div class="text-xs font-weight-bold text-{{ $treatment->is_expired ? 'danger' : 'success' }} text-uppercase mb-2" style="letter-spacing: 0.8px;">
                📅 {{ $treatment->is_expired ? 'Caducado' : 'Fecha límite' }}
              </div>
              <div class="h3 mb-0 font-weight-bold text-dark">
                {{ $treatment->formatted_expiration }}
              </div>
              @if(!$treatment->is_expired)
                <small class="text-muted">{{ \Carbon\Carbon::parse($treatment->fecha_caducidad)->diffForHumans() }}</small>
              @endif
            </div>
            <div class="col-auto">
              <div class="metric-icon-wrapper d-flex align-items-center justify-content-center" style="background-color: {{ $treatment->is_expired ? 'rgba(231, 74, 59, 0.1)' : 'rgba(28, 200, 138, 0.1)' }};">
                <i class="far fa-calendar-check fa-lg text-{{ $treatment->is_expired ? 'danger' : 'success' }}"></i>
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Contenido principal -->
  <div class="row">
    <!-- Detalles -->
    <div class="col-lg-7 mb-4">
      <div class="card shadow-sm card-elegant h-100">
        <div class="card-header py-3 card-header-elegant">
          <div class="d-flex align-items-center">
            <i class="fas fa-info-circle text-primary mr-2"></i>
            <h6 class="m-0 font-weight-bold text-primary">Información completa del tratamiento</h6>
          </div>
        </div>
        <div class="card-body p-0">
          <div class="table-responsive">
            <table class="table table-borderless mb-0 info-table">
              <tbody>
                <tr>
                  <td class="pl-4" style="width: 42%;">
                    <i class="fas fa-tag info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Nombre</span>
                  </td>
                  <td class="pr-4">
                    <span class="text-dark font-weight-600">{{ $treatment->nombre }}</span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="fas fa-prescription-bottle info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Dosis</span>
                  </td>
                  <td class="pr-4">
                    <span class="badge badge-light border px-3 py-2 font-weight-600">{{ $treatment->dosis }} ml/mg</span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="fas fa-flask info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Tipo</span>
                  </td>
                  <td class="pr-4">
                    <span class="text-dark font-weight-600">{{ ucfirst($treatment->tipo) }}</span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="fas fa-clock info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Frecuencia</span>
                  </td>
                  <td class="pr-4">
                    <span class="text-dark font-weight-600">{{ ucfirst($treatment->frecuencia) }}</span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="fas fa-toggle-on info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Estado</span>
                  </td>
                  <td class="pr-4">
                    <span class="badge badge-{{ $treatment->estado === 'activo' ? 'success' : ($treatment->estado === 'suspendido' ? 'warning' : 'secondary') }} px-3 py-2 font-weight-600">
                      {{ ucfirst($treatment->estado) }}
                    </span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="far fa-calendar-plus info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Fecha de registro</span>
                  </td>
                  <td class="pr-4">
                    <span class="text-dark">{{ $treatment->created_at->format('d/m/Y H:i') }}</span>
                  </td>
                </tr>
                <tr>
                  <td class="pl-4">
                    <i class="far fa-calendar-check info-icon mr-2"></i>
                    <span class="text-muted font-weight-bold">Última actualización</span>
                  </td>
                  <td class="pr-4">
                    <span class="text-dark">{{ $treatment->updated_at->format('d/m/Y H:i') }}</span>
                    <small class="text-muted ml-2">({{ $treatment->updated_at->diffForHumans() }})</small>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </div>
    </div>

    <!-- Descripción -->
    <div class="col-lg-5 mb-4">
      <div class="card shadow-sm card-elegant h-100">
        <div class="card-header py-3 card-header-elegant">
          <div class="d-flex align-items-center">
            <i class="fas fa-file-medical-alt text-primary mr-2"></i>
            <h6 class="m-0 font-weight-bold text-primary">Descripción e instrucciones</h6>
          </div>
        </div>
        <div class="card-body">
          @if($treatment->descripcion)
            <div class="description-box">
              <div class="d-flex align-items-start mb-2">
                <i class="fas fa-notes-medical text-primary mr-2 mt-1"></i>
                <span class="font-weight-bold text-dark">Instrucciones:</span>
              </div>
              <p class="text-gray-800 mb-0 pl-4" style="line-height: 1.8;">
                {{ $treatment->descripcion }}
              </p>
            </div>
          @else
            <div class="text-center py-5 empty-state">
              <div class="mb-3">
                <i class="fas fa-clipboard-list fa-4x text-gray-300"></i>
              </div>
              <h6 class="text-muted font-weight-bold mb-2">Sin instrucciones</h6>
              <p class="text-muted small mb-0">No se han registrado instrucciones<br>para este tratamiento.</p>
            </div>
          @endif
        </div>
      </div>
    </div>
  </div>

  <!-- Footer con acciones -->
  <div class="d-flex justify-content-between align-items-center mb-4 pt-3 flex-wrap">
    <a class="btn btn-secondary btn-custom px-4 mb-2 mb-sm-0" href="{{ route('treatment.index') }}">
      <i class="fas fa-arrow-left mr-2"></i>Volver a tratamientos
    </a>
    <div class="text-muted d-flex align-items-center">
      <i class="far fa-clock mr-2"></i>
      <small>Actualizado {{ $treatment->updated_at->diffForHumans() }}</small>
    </div>
  </div>

</div>
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/treatments/treatment-show.css') }}">
@endpush