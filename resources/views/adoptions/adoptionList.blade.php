@extends('layouts.sbadmin')
@section('page-title', 'Gestión de Adopciones')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/adoptions/adoptionsList.css') }}">
@endpush

@section('content')

<div class="container-fluid px-0">
  <!-- Header -->
  <div class="adoptions-header">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
      <div class="d-flex align-items-center mb-2 mb-md-0">
        <div class="rounded-circle icon-container-white rounded-icon-50 mr-3">
          <i class="fas fa-paw fa-lg text-primary"></i>
        </div>
        <div>
          <h3 class="text-white font-weight-bold mb-1">Gestión de Adopciones</h3>
          <p class="text-white mb-0 subtitle-dim">Administra las solicitudes de adopción de mascotas</p>
        </div>
      </div>
      <div class="text-white header-count">
        <i class="fas fa-clipboard-list"></i>
        <strong>{{ $adoptions->count() }}</strong> solicitudes
      </div>
    </div>
  </div>

  <!-- Alertas -->
  @if(session('message'))
    <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
      <i class="fas fa-check-circle mr-2"></i>
      {{ session('message') }}
      <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
      <i class="fas fa-exclamation-triangle mr-2"></i>
      <strong>Hay errores:</strong>
      <ul class="mb-0 mt-2 small">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
      <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
        <span aria-hidden="true">&times;</span>
      </button>
    </div>
  @endif

  <!-- Tabla -->
  <div class="card card-elegant">
    <div class="card-body p-0">
      <div class="table-responsive">
        <table class="table table-modern mb-0">
          <thead>
            <tr>
              <th class="col-id-80">ID</th>
              <th class="col-photo-104">Foto</th>
              <th>Mascota</th>
              <th>Especie</th>
              <th>Edad</th>
              <th>Sexo</th>
              <th>Solicitante</th>
              <th class="col-status-140">Estado</th>
              <th class="col-date-140">Fecha Solicitud</th>
              <th class="col-actions-280 text-center">Acciones</th>
            </tr>
          </thead>
<tbody>
  @forelse($adoptions as $adoption)
    @php
      $isPending = ($adoption->estado === 'pendiente');
      $approveModalId = "approveModal{$adoption->id}";
      $rejectModalId  = "rejectModal{$adoption->id}";
      $petPhoto = $adoption->pet && $adoption->pet->foto
        ? asset('storage/'.$adoption->pet->foto)
        : 'https://ui-avatars.com/api/?name=' . urlencode($adoption->pet->nombre ?? 'Mascota') . '&background=ded7be&color=5a5a5a&size=96';
    @endphp

    <tr>
      <td class="col-id-80">
        <span class="font-weight-bold text-primary">#{{ str_pad($adoption->id, 4, '0', STR_PAD_LEFT) }}</span>
      </td>

      <td class="col-photo-104">
        <img src="{{ $petPhoto }}" alt="Foto mascota" class="photo-88">
      </td>

      <td>
        <div class="pet-info">
          <div class="pet-icon">
            <i class="fas fa-dog text-white"></i>
          </div>
          <span class="font-weight-600">{{ $adoption->pet->nombre ?? '—' }}</span>
        </div>
      </td>

      <!-- NUEVA COLUMNA DE ESPECIE -->
      <td>
        <span class="badge badge-info text-uppercase">
          {{ $adoption->pet->specie->nombre ?? '—' }}
        </span>
      </td>
      <!-- FIN NUEVA COLUMNA DE ESPECIE -->

      <td>
  <span class="badge badge-primary">
    {{ $adoption->pet->edad ?? '—' }}
  </span>
</td>
<td class="text-center">
  @if($adoption->pet && $adoption->pet->sexo === 'H')
    <span class="badge badge-female">
      <i class="fas fa-venus"></i> Hembra
    </span>
  @elseif($adoption->pet && $adoption->pet->sexo === 'M')
    <span class="badge badge-male">
      <i class="fas fa-mars"></i> Macho
    </span>
  @else
    <span class="badge badge-light text-muted">
      {{ ucfirst($adoption->pet->sexo ?? '—') }}
    </span>
  @endif
</td>




      <td>
        <div>
          <div class="font-weight-600 text-dark">{{ $adoption->owner->nombre ?? 'No asignado' }}</div>
          @if($adoption->owner)
            <small class="text-muted">{{ $adoption->owner->correo ?? '' }}</small>
          @endif
        </div>
      </td>

      <td class="col-status-140">
        @if($adoption->estado === 'pendiente')
          <span class="badge badge-warning badge-modern">
            <i class="fas fa-clock mr-1"></i>Pendiente
          </span>
        @elseif($adoption->estado === 'aprobada')
          <span class="badge badge-success badge-modern">
            <i class="fas fa-check mr-1"></i>Aprobada
          </span>
        @elseif($adoption->estado === 'rechazada')
          <span class="badge badge-danger badge-modern">
            <i class="fas fa-times mr-1"></i>Rechazada
          </span>
        @else
          <span class="badge badge-secondary badge-modern">{{ ucfirst($adoption->estado) }}</span>
        @endif
      </td>

      <td class="col-date-140">
        <span class="date-muted">
          <i class="far fa-calendar"></i>
          {{ \Carbon\Carbon::parse($adoption->fecha_solicitud)->format('d/m/Y') }}
        </span>
      </td>

      <td class="text-center col-actions-280">
        <div class="d-flex justify-content-center flex-wrap actions-gap">
          <a href="{{ route('panel.adoption.show', $adoption->id) }}" class="btn btn-outline-primary btn-action">
            <i class="fas fa-eye mr-1"></i>Ver
          </a>
          @can('update', $adoption)
            @if($isPending)
              <button type="button"
                      class="btn btn-outline-success btn-action"
                      data-toggle="modal"
                      data-target="#{{ $approveModalId }}">
                <i class="fas fa-check mr-1"></i>Aprobar
              </button>
              <button type="button"
                      class="btn btn-outline-danger btn-action"
                      data-toggle="modal"
                      data-target="#{{ $rejectModalId }}">
                <i class="fas fa-times mr-1"></i>Rechazar
              </button>
            @endif
          @endcan
        </div>
      </td>
    </tr>

              {{-- MODAL APROBAR --}}
              @can('update', $adoption)
              <div class="modal fade modal-modern" id="{{ $approveModalId }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header modal-header-success">
                      <h5 class="modal-title text-white font-weight-bold">
                        <i class="fas fa-check-circle mr-2"></i>
                        Aprobar Adopción #{{ $adoption->id }}
                      </h5>
                      <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                      </button>
                    </div>
                    <div class="modal-body">
                      <div class="text-center mb-3">
                        <i class="fas fa-heart icon-3x text-success mb-3"></i>
                      </div>
                      <p class="text-center mb-3">
                        ¿Confirmas aprobar la adopción de
                        <strong class="text-primary">{{ $adoption->pet->nombre ?? '—' }}</strong>
                        para <strong class="text-dark">{{ $adoption->owner->nombre ?? 'No asignado' }}</strong>?
                      </p>
                      <div class="alert alert-info alert-modern">
                        <i class="fas fa-info-circle mr-2"></i>
                        <small>Al aprobar, se asignará el dueño a la mascota y se marcará como no adoptable.</small>
                      </div>
                    </div>
                    <div class="modal-footer">
                      <button type="button" class="btn btn-light btn-action" data-dismiss="modal">
                        <i class="fas fa-times mr-1"></i>Cancelar
                      </button>
                      <form action="{{ route('panel.adoption.approve', $adoption->id) }}" method="POST" class="d-inline">
                        @csrf
                        <button type="submit" class="btn btn-success btn-action">
                          <i class="fas fa-check mr-1"></i>Confirmar Aprobación
                        </button>
                      </form>
                    </div>
                  </div>
                </div>
              </div>
              @endcan

              {{-- MODAL RECHAZAR --}}
              @can('update', $adoption)
              <div class="modal fade modal-modern" id="{{ $rejectModalId }}" tabindex="-1" role="dialog" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered" role="document">
                  <div class="modal-content">
                    <div class="modal-header modal-header-danger">
                      <h5 class="modal-title text-white font-weight-bold">
                        <i class="fas fa-times-circle mr-2"></i>
                        Rechazar Adopción #{{ $adoption->id }}
                      </h5>
                      <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                      </button>
                    </div>
                    <form action="{{ route('panel.adoption.reject', $adoption->id) }}" method="POST">
                      @csrf
                      <div class="modal-body">
                        <div class="text-center mb-3">
                          <i class="fas fa-exclamation-triangle icon-3x text-danger mb-3"></i>
                        </div>
                        <p class="text-center mb-3">
                          ¿Seguro que deseas <strong class="text-danger">rechazar</strong> la solicitud de adopción de
                          <strong class="text-primary">{{ $adoption->pet->nombre ?? '—' }}</strong>?
                        </p>

                        <div class="form-group">
                          <label for="motivo_rechazo{{ $adoption->id }}" class="font-weight-bold text-dark">
                            <i class="fas fa-comment-alt mr-2 text-danger"></i>
                            Motivo del rechazo (opcional)
                          </label>
                          <textarea name="motivo_rechazo"
                                    id="motivo_rechazo{{ $adoption->id }}"
                                    class="form-control form-control-modern"
                                    rows="3"
                                    maxlength="500"
                                    placeholder="Explica brevemente el motivo del rechazo..."></textarea>
                          <small class="text-muted">
                            <i class="fas fa-info-circle mr-1"></i>
                            Este mensaje será visible para el solicitante.
                          </small>
                        </div>

                        <div class="alert alert-warning alert-modern">
                          <i class="fas fa-info-circle mr-2"></i>
                          <small>Podrás gestionar nuevas solicitudes en el futuro.</small>
                        </div>
                      </div>
                      <div class="modal-footer">
                        <button type="button" class="btn btn-light btn-action" data-dismiss="modal">
                          <i class="fas fa-times mr-1"></i>Cancelar
                        </button>
                        <button type="submit" class="btn btn-danger btn-action">
                          <i class="fas fa-ban mr-1"></i>Confirmar Rechazo
                        </button>
                      </div>
                    </form>
                  </div>
                </div>
              </div>
              @endcan

            @empty
              <tr>
                <td colspan="7" class="empty-state">
                  <i class="fas fa-inbox"></i>
                  <p class="text-muted font-weight-bold mb-1">No hay solicitudes registradas</p>
                  <small class="text-muted">Las solicitudes de adopción aparecerán aquí</small>
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </div>
  </div>
</div>
@endsection
