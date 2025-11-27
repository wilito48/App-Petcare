@extends('layouts.sbadmin')
@section('page-title', 'Mis solicitudes de adopción')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/adoptions/myAdoptions.css') }}">
@endpush

@section('content')

<div class="my-adoptions container-fluid px-3">
  <div class="row mb-4 align-items-end">
    <div class="col">
      <h3 class="page-title">
        <i class="fas fa-heart"></i> Mis solicitudes de adopción
      </h3>
    </div>

    {{-- Toolbar de búsqueda/filtros --}}
    <div class="col-12 col-lg-7 mt-3 mt-lg-0">
      <div class="card shadow-sm border-0">
        <div class="card-body py-2">
          <div class="d-flex flex-wrap gap-2">
            <div class="flex-grow-1">
              <input id="searchInput" type="search" class="form-control form-control-sm"
                     placeholder="Buscar por nombre, raza o especie…" aria-label="Buscar por nombre, raza o especie">
            </div>

            <div>
              <select id="statusFilter" class="form-control form-control-sm" aria-label="Filtrar por estado">
                <option value="">Todos los estados</option>
                <option value="pendiente">Pendiente</option>
                <option value="aprobada">Aprobada</option>
                <option value="rechazada">Rechazada</option>
              </select>
            </div>

            <div>
              <select id="sortSelect" class="form-control form-control-sm" aria-label="Ordenar resultados">
                <option value="fecha_desc">Más recientes</option>
                <option value="fecha_asc">Más antiguas</option>
                <option value="nombre_asc">Nombre (A–Z)</option>
                <option value="nombre_desc">Nombre (Z–A)</option>
              </select>
            </div>

            {{-- Exportar CSV --}}
            <div>
              <button id="btnExportCSV" type="button" class="btn btn-outline-secondary btn-sm"
                      title="Exportar CSV" aria-label="Exportar resultados visibles a CSV">
                <i class="fas fa-file-export"></i> Exportar CSV
              </button>
            </div>

            {{-- Contador a la derecha --}}
            <div class="ms-auto small text-muted d-flex align-items-center" aria-live="polite">
              <span id="matchCount">0</span>&nbsp;coincidencias
            </div>
          </div>
        </div>
      </div>
    </div>
  </div>

  @if(session('message'))
    <div class="alert alert-success">{{ session('message') }}</div>
  @endif

  @if($errors->any())
    <div class="alert alert-danger">
      <ul class="mb-0">
        @foreach($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @if($adoptions->isEmpty())
    <div class="alert alert-info">
      No tienes solicitudes aún. ¡Visita el
      <a href="{{ route('adoption.public') }}">catálogo de adopciones</a>
      y encuentra tu próxima mascota!
    </div>
  @else
    <div id="cardsGrid" class="row">
      @foreach ($adoptions as $adoption)
        @php
          $pet = $adoption->pet;
          $foto = $pet ? $pet->foto : null;
          $rutaFoto = ($foto && $foto !== 'img/PetAvatarDefault.png')
            ? asset('storage/'.$foto)
            : asset('img/PetAvatarDefault.png');

          $nombre   = optional($pet)->nombre ?? '';
          $raza     = optional($pet)->raza ?? '';
          $especie  = optional($pet->specie)->nombre ?? '';
          $estado   = $adoption->estado ?? '';

          // Fecha en ISO para ordenar (YYYY-MM-DD)
          $fechaSolicitudISO = $adoption->fecha_solicitud
            ? \Illuminate\Support\Carbon::parse($adoption->fecha_solicitud)->toDateString()
            : '';
        @endphp

        <div class="col-lg-4 col-md-6 col-sm-12 mb-4 adoption-col"
             data-estado="{{ $estado }}"
             data-nombre="{{ \Illuminate\Support\Str::lower($nombre) }}"
             data-raza="{{ \Illuminate\Support\Str::lower($raza) }}"
             data-especie="{{ \Illuminate\Support\Str::lower($especie) }}"
             data-fecha="{{ $fechaSolicitudISO }}">
          <div class="adoption-card card shadow h-100 text-center">
            <div class="media-frame">
              <img
                src="{{ $rutaFoto }}"
                alt="Foto de {{ $nombre ?: 'Mascota' }}"
                class="pet-cover"
                loading="lazy"
                onerror="this.onerror=null;this.src='{{ asset('img/PetAvatarDefault.png') }}'">
            </div>

            <div class="card-body py-2 d-flex flex-column">
              <h5 class="card-title mb-1">{{ $nombre ?: '—' }}</h5>
              <p class="mb-1 text-secondary small">{{ $raza ?: '—' }}</p>
              <span class="badge badge-info mb-2">{{ $especie ?: 'Especie' }}</span>

              @if($pet && $pet->edad)
                <span class="badge badge-primary mb-2" title="Edad aproximada">
                  <i class="fas fa-birthday-cake" aria-hidden="true"></i> {{ $pet->edad }}
                </span>
              @endif

              <div class="mb-2">
                @if($estado === 'pendiente')
                  <span class="badge badge-warning text-dark" title="Estado: Pendiente">Pendiente</span>
                @elseif($estado === 'aprobada')
                  <span class="badge badge-success" title="Estado: Aprobada">Aprobada</span>
                @else
                  <span class="badge badge-danger" title="Estado: Rechazada">Rechazada</span>
                @endif
              </div>

              <div class="small text-muted">
                <p class="mb-0">
                  <b>Solicitada:</b>
                  <span class="fecha-solicitud">{{ $adoption->fecha_solicitud }}</span>
                </p>
                <p class="mb-0">
                  <b>Resuelta:</b> {{ $adoption->fecha_resolucion ?? '—' }}
                </p>
              </div>

              @if($estado === 'rechazada' && !empty($adoption->motivo_rechazo))
                <div class="alert alert-warning mt-2 px-2 py-1 small text-left" role="note">
                  <i class="fas fa-info-circle" aria-hidden="true"></i>
                  <b>Motivo del rechazo:</b> {{ e($adoption->motivo_rechazo) }}
                </div>
              @endif

              <div class="mt-auto d-flex gap-2 justify-content-center flex-wrap">
                <a href="{{ route('adoption.show.client', $adoption->id) }}"
                   class="btn btn-info btn-sm mt-2"
                   title="Ver detalle de la solicitud"
                   aria-label="Ver detalle de la solicitud">
                  <i class="fas fa-eye" aria-hidden="true"></i> Ver detalle
                </a>

                {{-- Mostrar "Cancelar" solo si está PENDIENTE --}}
                @if($estado === 'pendiente')
                  <button type="button"
                          class="btn btn-outline-danger btn-sm mt-2 btn-cancel-adoption"
                          title="Cancelar solicitud"
                          aria-label="Cancelar solicitud"
                          data-id="{{ $adoption->id }}"
                          data-nombre="la solicitud de {{ $nombre ?: 'mascota' }}"
                          data-endpoint="{{ route('adoption.cancel', $adoption->id) }}">
                    <i class="fas fa-times" aria-hidden="true"></i> Cancelar
                  </button>
                @endif

                {{-- Copiar enlace --}}
                <button type="button"
                        class="btn btn-outline-secondary btn-sm mt-2 btn-copy-link"
                        title="Copiar enlace de detalle"
                        aria-label="Copiar enlace de detalle"
                        data-link="{{ route('adoption.show.client', $adoption->id) }}">
                  <i class="fas fa-link" aria-hidden="true"></i>
                </button>
              </div>
            </div>
          </div>
        </div>
      @endforeach
    </div>

    {{-- Estado vacío cuando filtros no encuentran nada --}}
    <div id="emptyState" class="alert alert-info d-none mt-3" role="status" aria-live="polite">
      No hay resultados para los filtros actuales. Prueba quitando algún filtro o cambia tu búsqueda.
    </div>
  @endif
</div>

{{-- Modal de confirmación de cancelación (Bootstrap 4) --}}
<div class="modal fade" id="confirmCancelModal" tabindex="-1" role="dialog" aria-labelledby="confirmCancelLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered" role="document">
    <div class="modal-content border-0 shadow">
      <div class="modal-header">
        <h5 class="modal-title" id="confirmCancelLabel">
          <i class="fas fa-exclamation-triangle text-danger"></i>
          Confirmar cancelación
        </h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>

      <div class="modal-body">
        <p class="mb-0" id="confirmCancelText">
          ¿Cancelar definitivamente esta solicitud? Esta acción no se puede deshacer.
        </p>
      </div>

      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
        <button type="button" id="confirmCancelBtn" class="btn btn-danger">
          <span class="btn-text">Sí, cancelar</span>
          <span class="spinner-border spinner-border-sm d-none" role="status" aria-hidden="true"></span>
        </button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/adoptions/myAdoptions.js') }}" defer></script>
@endpush
