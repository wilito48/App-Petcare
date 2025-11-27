@extends('layouts.sbadmin')
@section('page-title', '{{ $pet->nombre }}')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets/showPet.css') }}">
@endpush

@section('content')
<link rel="icon" href="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}" type="image/png">

@if(session()->has('message'))
  <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
    <i class="fas fa-check-circle mr-2"></i>{{ session()->get('message') }}
    <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
      <span aria-hidden="true">&times;</span>
    </button>
  </div>
@endif

<div class="container-fluid px-0" id="show-pet-root" data-pet-id="{{ $pet->id }}">
  <!-- Header -->
  <div class="pet-header-wrapper">
    <div class="d-flex align-items-center justify-content-between flex-wrap">
      <div class="d-flex align-items-center mb-3 mb-md-0">
        <i class="fas fa-paw fa-2x text-white mr-3"></i>
        <div>
          <h2 class="text-white font-weight-bold mb-1">{{ $pet->nombre }}</h2>
          <div class="chip-row d-flex flex-wrap align-items-center">
            <span class="chip-modern chip-species"><i class="fas fa-dna"></i> {{ $pet->specie->nombre ?? 'No especificada' }}</span>
            @if($pet->sexo === 'M')
              <span class="chip-modern chip-male"><i class="fas fa-mars"></i> Macho</span>
            @elseif($pet->sexo === 'H')
              <span class="chip-modern chip-female"><i class="fas fa-venus"></i> Hembra</span>
            @endif
            <span class="chip-modern chip-estado {{ $pet->activo ? 'chip-activo' : 'chip-inactivo' }}">
              @if($pet->activo)
                <i class="fas fa-check-circle"></i> Activo
              @else
                <i class="fas fa-times-circle"></i> Inactivo
              @endif
            </span>
          </div>
        </div>
      </div>
      <a class="btn btn-light btn-elegant" href="{{ route('pet.index') }}">
        <i class="fas fa-arrow-left mr-2"></i>Volver
      </a>
    </div>
  </div>

  <!-- Información principal -->
  <div class="row">
    <!-- Info mascota -->
    <div class="col-12 col-lg-6 mb-4">
      <div class="card card-modern h-100">
        <div class="card-header-elegant">
          <div class="d-flex align-items-center">
            <div class="icon-wrapper iw-primary mr-3">
              <i class="fas fa-paw fa-lg text-primary-600"></i>
            </div>
            <h5 class="m-0 font-weight-bold title-primary">Información de la mascota</h5>
          </div>
        </div>
        <div class="card-body">
          <div class="row">
            <div class="col-lg-8">
              <div class="info-row"><div class="info-label"><i class="fas fa-tag text-primary-600"></i> Nombre</div>
                <div class="info-value mt-1">{{ $pet->nombre }}</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-dog text-primary-600"></i> Raza</div>
                <div class="info-value mt-1">{{ $pet->raza }}</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-paw text-primary-600"></i> Especie</div>
                <div class="info-value mt-1"><span class="badge badge-primary">{{ $pet->specie->nombre ?? 'No especificada' }}</span></div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-birthday-cake text-primary-600"></i> Edad</div>
                <div class="info-value mt-1">{{ $pet->edad ?? '—' }}</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-balance-scale-right text-primary-600"></i> Peso actual</div>
                <div class="info-value mt-1">{{ $pet->peso_actual ? number_format($pet->peso_actual, 2) . ' kg' : '—' }}</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-birthday-cake text-primary-600"></i> Fecha de nacimiento</div>
                <div class="info-value mt-1">{{ $pet->nacimiento ? \Carbon\Carbon::parse($pet->nacimiento)->format('d/m/Y') : '—' }}</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-prescription-bottle-alt text-primary-600"></i> Vacunas al día</div>
                <div class="info-value mt-1">@if($pet->vacunas_al_dia)<span class="badge badge-success">Sí</span>@else<span class="badge badge-warning">Pendiente</span>@endif</div></div>
              <div class="info-row"><div class="info-label"><i class="fas fa-exclamation-circle text-primary-600"></i> Alergias</div>
                <div class="info-value mt-1">{{ $pet->alergias ?? '—' }}</div></div>
              
              {{-- ML FIELDS --}}
              @if($pet->microchip)
              <div class="info-row"><div class="info-label"><i class="fas fa-microchip text-primary-600"></i> Microchip</div>
                <div class="info-value mt-1"><span class="badge badge-info">{{ $pet->microchip }}</span></div></div>
              @endif
              
              <div class="info-row"><div class="info-label"><i class="fas fa-cut text-primary-600"></i> Esterilizado/Castrado</div>
                <div class="info-value mt-1">
                  @if($pet->esterilizado)
                    <span class="badge badge-success">Sí</span>
                    @if($pet->fecha_esterilizacion)
                      <small class="text-muted d-block mt-1">Fecha: {{ \Carbon\Carbon::parse($pet->fecha_esterilizacion)->format('d/m/Y') }}</small>
                    @endif
                  @else
                    <span class="badge badge-secondary">No</span>
                  @endif
                </div>
              </div>
              
              @if($pet->condiciones_cronicas)
                @php
                  $condiciones = json_decode($pet->condiciones_cronicas, true);
                @endphp
                @if(is_array($condiciones) && count($condiciones) > 0)
                <div class="info-row"><div class="info-label mb-2"><i class="fas fa-heartbeat text-danger"></i> Condiciones Crónicas</div>
                  <div class="info-value mt-1">
                    @foreach($condiciones as $condicion)
                      <span class="badge badge-warning mr-1 mb-1">{{ $condicion }}</span>
                    @endforeach
                  </div>
                </div>
                @endif
              @endif
              
              <div class="info-row"><div class="info-label"><i class="fas fa-palette text-primary-600"></i> Color</div>
                <div class="info-value mt-1">{{ $pet->color }}</div></div>
              <div class="info-row"><div class="info-label"><i class="far fa-calendar-alt text-primary-600"></i> Última consulta</div>
                <div class="info-value mt-1">{{ $pet->fecha_consulta }}</div></div>
              @if($pet->observaciones)
                <div class="info-row"><div class="info-label mb-2"><i class="fas fa-notes-medical text-primary-600"></i> Observaciones</div>
                  <div class="note-box alert alert-light border mb-0"><p class="mb-0">{{ $pet->observaciones }}</p></div>
                </div>
              @endif
            </div>
            <div class="col-lg-4 text-center">
              <div class="mb-3">
@if ($pet->foto && $pet->foto !== 'img/PetAvatarDefault.png')
    @php
        $foto = strpos($pet->foto, 'storage/') !== false 
            ? $pet->foto 
            : 'storage/uploads/' . basename($pet->foto);
    @endphp
    <img src="{{ asset($foto) }}" 
         class="pet-avatar-large" 
         alt="Foto de {{ $pet->nombre }}"
         onerror="this.onerror=null; this.src='{{ asset('img/PetAvatarDefault.png') }}'">
@else
    <img src="{{ asset('img/PetAvatarDefault.png') }}" 
         class="pet-avatar-large" 
         alt="Imagen por defecto">
@endif
              </div>
            </div>
          </div>
        </div>
      </div>
    </div>

    <!-- Info dueño -->
    @if ($pet->owner_id)
    <div class="col-12 col-lg-6 mb-4">
      <div class="card card-modern h-100">
        <div class="card-header-elegant">
          <div class="d-flex align-items-center">
            <div class="icon-wrapper iw-success mr-3">
              <i class="fas fa-user fa-lg text-success-600"></i>
            </div>
            <h5 class="m-0 font-weight-bold title-success">Información del dueño</h5>
          </div>
        </div>
        <div class="card-body">
<div class="info-row"><div class="info-label"><i class="fas fa-address-card text-success-600"></i> DNI</div>
  <div class="info-value mt-1">{{ $pet->owner->dni }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-user-circle text-success-600"></i> Nombre completo</div>
  <div class="info-value mt-1">{{ $pet->owner->nombre }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-user text-success-600"></i> Apellido paterno</div>
  <div class="info-value mt-1">{{ $pet->owner->apellido_paterno }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-user text-success-600"></i> Apellido materno</div>
  <div class="info-value mt-1">{{ $pet->owner->apellido_materno }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-birthday-cake text-success-600"></i> Fecha de nacimiento</div>
  <div class="info-value mt-1">{{ $pet->owner->fecha_nacimiento }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-venus-mars text-success-600"></i> Sexo</div>
  <div class="info-value mt-1">{{ $pet->owner->sexo }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-ring text-success-600"></i> Estado civil</div>
  <div class="info-value mt-1">
    @php
      $ec = $pet->owner->estado_civil;
      $map = [
        'SO' => 'Soltero(a)',
        'CA' => 'Casado(a)',
        'DI' => 'Divorciado(a)',
        'VI' => 'Viudo(a)',
        'CO' => 'Conviviente'
      ];
    @endphp
    {{ $map[$ec] ?? 'No registrado' }}
  </div>
</div>
<div class="info-row"><div class="info-label"><i class="fas fa-phone-alt text-success-600"></i> Teléfono</div>
  <div class="info-value mt-1">{{ $pet->owner->telefono }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-envelope text-success-600"></i> Correo electrónico</div>
  <div class="info-value mt-1">{{ $pet->owner->correo }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-map-marker-alt text-success-600"></i> Dirección</div>
  <div class="info-value mt-1">{{ $pet->owner->direccion }}</div></div>
<div class="info-row"><div class="info-label"><i class="fas fa-map-pin text-success-600"></i> Ubigeo dirección</div>
  <div class="info-value mt-1">{{ $pet->owner->ubigeo_direccion }}</div></div>

        </div>
      </div>
    </div>
    @endif
  </div>

  {{-- Cambio de nombre --}}
  @role('client')
    @if(optional(Auth::user()->owner)->id === $pet->owner_id)
      <div class="mb-4">
        <div class="card card-modern">
          <div class="card-body">
            <div class="d-flex align-items-center mb-3">
              <div class="icon-wrapper iw-info mr-3">
                <i class="fas fa-edit fa-lg text-primary"></i>
              </div>
              <h5 class="m-0 font-weight-bold text-primary">Cambiar nombre de mi mascota</h5>
            </div>

            @if(session('rename_ok'))
              <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
                <i class="fas fa-check-circle mr-2"></i>{{ session('rename_ok') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif
            @if($errors->has('nombre'))
              <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
                <i class="fas fa-exclamation-triangle mr-2"></i>{{ $errors->first('nombre') }}
                <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                  <span aria-hidden="true">&times;</span>
                </button>
              </div>
            @endif
            <form action="{{ route('client.pets.rename', $pet) }}" method="POST">
              @csrf
              @method('PATCH')
              <div class="row align-items-end">
                <div class="col-md-8 mb-3 mb-md-0">
                  <label for="nombre" class="font-weight-bold mb-2">Nuevo nombre</label>
                  <input type="text" id="nombre" name="nombre" class="form-control form-control-modern"
                         value="{{ old('nombre', $pet->nombre) }}"
                         placeholder="Ingresa el nuevo nombre" required minlength="2" maxlength="30">
                </div>
                <div class="col-md-4">
                  <button type="submit" class="btn btn-primary btn-elegant btn-block">
                    <i class="fas fa-save mr-2"></i>Guardar cambios
                  </button>
                </div>
              </div>
              <small class="text-muted d-block mt-2"><i class="fas fa-info-circle mr-1"></i> Solo puedes cambiar el nombre de mascotas asociadas a tu cuenta.</small>
            </form>
          </div>
        </div>
      </div>
    @endif
  @endrole

  <!-- Tratamientos -->
  <div class="row">
    @can('update', $pet)
    <div class="col-lg-6 mb-4">
      <div class="card card-modern">
        <div class="card-header-elegant collapse-toggle" data-toggle="collapse" href="#collapseAsignTreatmentForm">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <div class="icon-wrapper iw-success mr-3">
                <i class="fas fa-plus-circle fa-lg text-success-600"></i>
              </div>
              <h5 class="m-0 font-weight-bold text-success">Añadir tratamiento</h5>
            </div>
            <i class="fas fa-chevron-down text-muted"></i>
          </div>
        </div>
        <div class="collapse" id="collapseAsignTreatmentForm">
          <div class="card-body">
            <form method="POST" action="{{ route('pet.add-treatment',$pet) }}">
              @csrf
              <div class="form-group mb-3">
                <label for="treatment_id" class="font-weight-bold mb-2">Seleccione el tratamiento</label>
                <select id="treatment_id" name="treatment_id" class="form-control form-control-modern" required>
                  <option value="0" selected>-- Seleccione una opción --</option>
                  @foreach ($treatments as $treatment)
                    @if (!in_array($treatment->id, $pet->treatments->pluck('id')->toArray()))
                      <option value="{{ $treatment->id }}">{{ $treatment->nombre }} - {{ $treatment->tipo }}</option>
                    @endif
                  @endforeach
                </select>
              </div>
              <div class="form-group mb-3">
                <label for="fecha_aplicacion" class="font-weight-bold mb-2">Fecha de aplicación</label>
                <input type="date" id="fecha_aplicacion" name="fecha_aplicacion" class="form-control form-control-modern" required>
              </div>
              <div class="form-group mb-3">
                <label for="observaciones_aplicacion" class="font-weight-bold mb-2">Observaciones</label>
                <textarea id="observaciones_aplicacion" name="observaciones_aplicacion"
                          class="form-control form-control-modern" rows="2"
                          placeholder="Ejemplo: Aplicado sin complicaciones"></textarea>
              </div>
              <button type="submit" class="btn btn-success btn-elegant">
                <i class="fas fa-plus mr-2"></i>Agregar tratamiento
              </button>
            </form>
          </div>
        </div>
      </div>
      @error('treatment_id')
        <div class="alert alert-danger alert-modern mt-3">{{ $message }}</div>
      @enderror
    </div>
    @endcan

    <!-- Lista de tratamientos -->
    <div class="col-lg-6 mb-4">
      <div class="card card-modern">
        <div class="card-header-elegant collapse-toggle" data-toggle="collapse" href="#collapseTreatmentsCard">
          <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
              <div class="icon-wrapper iw-info mr-3">
                <i class="fas fa-pills fa-lg text-primary"></i>
              </div>
              <h5 class="m-0 font-weight-bold text-primary">Tratamientos aplicados</h5>
            </div>
            <i class="fas fa-chevron-down text-muted"></i>
          </div>
        </div>
        <div class="collapse show" id="collapseTreatmentsCard">
          <div class="card-body">
            @if ($pet->treatments->count())
              @foreach ($pet->treatments as $treatment)
                <div class="treatment-item">
                  <div class="d-flex align-items-center justify-content-between">
                    <div class="flex-grow-1">
                      <div class="font-weight-bold text-dark mb-1">
                        <i class="fas fa-syringe mr-2 text-primary-600"></i>
                        {{ $treatment->nombre }}
                      </div>
                      <div class="text-muted small">
                        <i class="fas fa-prescription-bottle mr-1"></i>
                        Dosis: {{ $treatment->dosis }} mg/ml
                      </div>
                      
                      {{-- ML FIELDS: Efectividad, Efectos Secundarios, Fecha Fin, Razón Suspensión --}}
                      @if($treatment->pivot->efectividad)
                        <div class="mt-2">
                          <span class="small text-muted">Efectividad:</span>
                          @for($i = 1; $i <= 5; $i++)
                            @if($i <= $treatment->pivot->efectividad)
                              <i class="fas fa-star text-warning" style="font-size: 0.75rem;"></i>
                            @else
                              <i class="far fa-star text-muted" style="font-size: 0.75rem;"></i>
                            @endif
                          @endfor
                          <span class="small text-muted">({{ $treatment->pivot->efectividad }}/5)</span>
                        </div>
                      @endif
                      
                      @if($treatment->pivot->efectos_secundarios)
                        <div class="mt-1">
                          <span class="badge badge-warning badge-sm">
                            <i class="fas fa-exclamation-triangle"></i> Efectos: {{ $treatment->pivot->efectos_secundarios }}
                          </span>
                        </div>
                      @endif
                      
                      @if($treatment->pivot->fecha_fin)
                        <div class="mt-1 small text-muted">
                          <i class="fas fa-calendar-check"></i> Finalizado: {{ \Carbon\Carbon::parse($treatment->pivot->fecha_fin)->format('d/m/Y') }}
                        </div>
                      @endif
                      
                      @if($treatment->pivot->razon_suspension)
                        @php
                          $razonMap = [
                            'completado' => ['text' => 'Completado', 'class' => 'success'],
                            'inefectivo' => ['text' => 'Inefectivo', 'class' => 'warning'],
                            'efectos_adversos' => ['text' => 'Efectos Adversos', 'class' => 'danger'],
                            'decision_cliente' => ['text' => 'Decisión del Cliente', 'class' => 'info']
                          ];
                          $razon = $razonMap[$treatment->pivot->razon_suspension] ?? ['text' => ucfirst($treatment->pivot->razon_suspension), 'class' => 'secondary'];
                        @endphp
                        <div class="mt-1">
                          <span class="badge badge-{{ $razon['class'] }} badge-sm">
                            {{ $razon['text'] }}
                          </span>
                        </div>
                      @endif
                    </div>
                    @can('update', $pet)
                      <div class="ml-3">
                        <form method="POST" action="{{ route('pet.delete-treatment',[$pet,$treatment]) }}">
                          @method('DELETE')
                          @csrf
                          <button type="submit" class="btn btn-danger btn-sm btn-circle-36"
                                  onclick="return confirm('¿Eliminar este tratamiento?')"
                                  title="Eliminar tratamiento">
                            <i class="fas fa-trash"></i>
                          </button>
                        </form>
                      </div>
                    @endcan
                  </div>
                </div>
              @endforeach
            @else
              <div class="empty-state">
                <i class="fas fa-prescription-bottle-alt fa-4x text-muted mb-3"></i>
                <p class="text-muted font-weight-bold mb-0">No hay tratamientos aplicados</p>
                <small class="text-muted">Esta mascota aún no tiene tratamientos registrados</small>
              </div>
            @endif
          </div>
        </div>
      </div>
    </div>
  </div>

  <!-- Regreso -->
  <div class="text-center text-md-left mt-4">
    <a class="btn btn-success btn-elegant px-5" href="{{ route('pet.index') }}">
      <i class="fas fa-chevron-left mr-2"></i>Regresar a la lista
    </a>
  </div>
</div>

@endsection

@push('scripts')
  <script src="{{ asset('js/pets/showPet.js') }}"></script>
@endpush
