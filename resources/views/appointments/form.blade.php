@extends('layouts.sbadmin')
@section('title', 'Formulario de Cita | Petcare')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/appointments/form.css') }}">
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
    <div class="alert alert-danger alert-dismissible fade show my-2" role="alert">
        <strong>Revisa los campos marcados:</strong>
        <ul class="mb-0 mt-1">
            @foreach ($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
        <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
            <span aria-hidden="true">&times;</span>
        </button>
    </div>
@endif

@php
    $isAdmin   = auth()->user()->hasRole('admin');
    $isVet     = auth()->user()->hasRole('vet');
    $isClient  = auth()->user()->hasRole('client');
@endphp

<div class="container-fluid px-0">
    <div class="card shadow border-0 mt-4 appointment-card">
        {{-- Encabezado con descripción y acciones --}}
        <div class="card-header appointment-header d-flex flex-column flex-md-row align-items-md-center justify-content-between">
            <div class="d-flex align-items-center">
                <div class="icon-wrap mr-3">
                    <i class="fas fa-calendar-plus"></i>
                </div>
                <div>
                    <h4 class="mb-1">{{ isset($appointment) ? 'Editar cita' : 'Registrar nueva cita' }}</h4>
                    <p class="mb-0 small text-white-75">Ingresa los datos de la atención. Podrás ver horarios disponibles por veterinario y día.</p>
                </div>
            </div>
            <a href="{{ route('appointments.index') }}" class="btn btn-outline-light mt-3 mt-md-0">
                <i class="fas fa-arrow-left mr-1"></i> Volver al listado
            </a>
        </div>

        <div class="card-body bg-light p-0">
            <form
                method="POST"
                action="{{ isset($appointment) ? route('appointments.update', $appointment) : route('appointments.store') }}"
                class="needs-validation"
                novalidate
            >
                @csrf
                @if(isset($appointment))
                    @method('PATCH')
                @endif

                <div class="row no-gutters">
                    {{-- Columna principal --}}
                    <div class="col-lg-8 p-3 p-md-4">
                        {{-- Sección: Datos del vínculo --}}
                        <div class="section-block">
                            <div class="section-title">
                                <span class="badge badge-primary mr-2">1</span> Datos del vínculo
                            </div>

                            @if($isAdmin || $isVet)
                                <div class="form-group">
                                    <label for="owner_id" class="form-label">Dueño</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user"></i></span>
                                        </div>
                                        <select name="owner_id" id="owner_id" class="form-control" required>
                                            <option value="">Seleccione un dueño...</option>
                                            @foreach($owners as $owner)
                                                <option value="{{ $owner->id }}" {{ old('owner_id', $appointment->owner_id ?? '') == $owner->id ? 'selected' : '' }}>
                                                    {{ $owner->nombre_completo }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('owner_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            @elseif($isClient && auth()->user()->owner)
                                <input type="hidden" name="owner_id" value="{{ auth()->user()->owner->id }}">
                                <div class="form-group">
                                    <label class="form-label mb-1">Dueño</label>
                                    <div class="readonly-chip">
                                        <i class="fas fa-user mr-2"></i>{{ auth()->user()->owner->nombre }}
                                    </div>
                                </div>
                            @endif

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="pet_id" class="form-label">Mascota</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-paw"></i></span>
                                        </div>
                                        <select name="pet_id" id="pet_id" class="form-control" required>
                                            <option value="">Seleccione una mascota...</option>
                                            @foreach($pets as $pet)
                                                <option value="{{ $pet->id }}" 
                                                    data-owner-id="{{ $pet->owner_id ?? '' }}"
                                                    {{ old('pet_id', $appointment->pet_id ?? '') == $pet->id ? 'selected' : '' }}>
                                                    {{ $pet->nombre }}
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('pet_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="vet_id" class="form-label">Veterinario</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text"><i class="fas fa-user-md"></i></span>
                                        </div>
                                        <select name="vet_id" id="vet_id" class="form-control" required>
                                            <option value="">Seleccione veterinario...</option>
                                            @foreach($vets as $vet)
                                                <option value="{{ $vet->id }}" 
                                                    {{ old('vet_id', $appointment->vet_id ?? ($isVet ? auth()->id() : '')) == $vet->id ? 'selected' : '' }}>
                                                    {{ $vet->name }}
                                                    @if($isVet && $vet->id == auth()->id()) (Tú) @endif
                                                </option>
                                            @endforeach
                                        </select>
                                    </div>
                                    @error('vet_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        </div>

                        {{-- Sección: Fecha y tipo --}}
                        <div class="section-block">
                            <div class="section-title">
                                <span class="badge badge-primary mr-2">2</span> Fecha, hora y tipo
                            </div>

                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="inicio" class="form-label">Inicio</label>
                                    <input
                                        type="datetime-local"
                                        class="form-control @error('inicio') is-invalid @enderror"
                                        name="inicio" id="inicio"
                                        value="{{ old('inicio', isset($appointment) ? $appointment->inicio->format('Y-m-d\TH:i') : '') }}"
                                        required
                                        aria-describedby="inicioHelp"
                                    >
                                    <small id="inicioHelp" class="form-text text-muted">Fecha y hora de inicio.</small>
                                    @error('inicio') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="fin" class="form-label">Fin</label>
                                    <input
                                        type="datetime-local"
                                        class="form-control @error('fin') is-invalid @enderror"
                                        name="fin" id="fin"
                                        value="{{ old('fin', isset($appointment) ? $appointment->fin->format('Y-m-d\TH:i') : '') }}"
                                        required
                                        aria-describedby="finHelp"
                                    >
                                    <small id="finHelp" class="form-text text-muted">Fecha y hora de término.</small>
                                    @error('fin') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>

                            <div class="form-row align-items-end">
                                <div class="form-group col-md-4">
                                    <label for="tipo" class="form-label">Tipo de cita</label>
                                    <select name="tipo" id="tipo" class="form-control" required>
                                        <option value="">Seleccione el tipo...</option>
                                        @foreach($tipos as $tipo)
                                            <option value="{{ $tipo }}" {{ old('tipo', $appointment->tipo ?? '') == $tipo ? 'selected' : '' }}>
                                                {{ ucfirst($tipo) }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('tipo') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>

                                <div class="form-group col-md-4">
                                    <label for="dia_slots" class="form-label">Día (ver horarios)</label>
                                    <input
                                        type="date" id="dia_slots" class="form-control"
                                        value="{{ old('dia_slots') }}"
                                        min="{{ now()->toDateString() }}"
                                    >
                                    <small class="form-text text-muted">No se guarda en BD.</small>
                                </div>

                                <div class="form-group col-md-4">
                                    <button
                                        type="button"
                                        id="btnVerSlots"
                                        class="btn btn-outline-primary btn-block"
                                        data-base-url="{{ url('/vets') }}"
                                        aria-label="Ver horarios disponibles"
                                        disabled
                                    >
                                        <i class="fas fa-clock mr-1"></i> Ver horarios disponibles
                                    </button>
                                    <small class="text-muted d-block mt-1">Elige veterinario y día; al seleccionar un slot se completará Inicio/Fin.</small>
                                </div>
                            </div>
                        </div>

                        {{-- Sección: Motivo y notas --}}
                        <div class="section-block">
                            <div class="section-title">
                                <span class="badge badge-primary mr-2">3</span> Detalles clínicos
                            </div>
                            <div class="form-group">
                                <label for="motivo" class="form-label">Motivo de la cita</label>
                                <input
                                    type="text"
                                    class="form-control @error('motivo') is-invalid @enderror"
                                    name="motivo" id="motivo" maxlength="255"
                                    value="{{ old('motivo', $appointment->motivo ?? '') }}"
                                    placeholder="Ej: Vacunación anual, revisión, desparasitación..."
                                >
                                @error('motivo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>
                            <div class="form-group">
                                <label for="notas" class="form-label">Notas (opcional)</label>
                                <textarea
                                    class="form-control @error('notas') is-invalid @enderror"
                                    id="notas" name="notas" rows="3"
                                    placeholder="Notas clínicas, alergias conocidas, indicaciones del propietario..."
                                >{{ old('notas', $appointment->notas ?? '') }}</textarea>
                                @error('notas') <div class="invalid-feedback">{{ $message }}</div> @enderror
                            </div>

                            {{-- ML FIELDS: Solo mostrar AL EDITAR cita existente y solo para admin/vet --}}
                            @if(isset($appointment) && ($isAdmin || $isVet))
                                <hr class="my-3">
                                <div class="alert alert-info alert-sm">
                                    <i class="fas fa-robot mr-2"></i>
                                    <strong>Datos post-consulta:</strong> Completa estos campos después de la consulta para mejorar nuestras predicciones.
                                </div>
                                
                                <div class="form-row">
                                    <div class="form-group col-md-8">
                                        <label for="diagnostico_principal" class="form-label">
                                            <i class="fas fa-stethoscope text-info"></i> Diagnóstico Principal
                                        </label>
                                        <input
                                            type="text"
                                            class="form-control @error('diagnostico_principal') is-invalid @enderror"
                                            name="diagnostico_principal" id="diagnostico_principal" maxlength="255"
                                            value="{{ old('diagnostico_principal', $appointment->diagnostico_principal ?? '') }}"
                                            placeholder="Ej: Gastroenteritis aguda, Otitis externa..."
                                        >
                                        <small class="text-muted">Diagnóstico principal de la consulta</small>
                                        @error('diagnostico_principal') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>

                                    <div class="form-group col-md-4">
                                        <label for="peso_registrado" class="form-label">
                                            <i class="fas fa-weight text-success"></i> Peso Registrado (kg)
                                        </label>
                                        <input
                                            type="number" step="0.01" min="0"
                                            class="form-control @error('peso_registrado') is-invalid @enderror"
                                            name="peso_registrado" id="peso_registrado"
                                            value="{{ old('peso_registrado', $appointment->peso_registrado ?? '') }}"
                                            placeholder="0.00"
                                        >
                                        <small class="text-muted">Peso en esta cita</small>
                                        @error('peso_registrado') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                    </div>
                                </div>
                            @endif

                            {{-- ML FIELDS: Satisfacción y Duración (solo si la cita ya existe y está completada) --}}
                            @if(isset($appointment) && in_array($appointment->estado, ['COMPLETADA', 'NO_SHOW']) && ($isAdmin || $isVet))
                            <hr class="my-3">
                            <div class="form-row">
                                <div class="form-group col-md-6">
                                    <label for="satisfaccion" class="form-label">
                                        <i class="fas fa-star text-warning"></i> Satisfacción del Cliente (1-5)
                                    </label>
                                    <select name="satisfaccion" id="satisfaccion" class="form-control">
                                        <option value="">Sin calificar</option>
                                        <option value="1" {{ old('satisfaccion', $appointment->satisfaccion ?? '') == 1 ? 'selected' : '' }}>⭐ 1 - Muy insatisfecho</option>
                                        <option value="2" {{ old('satisfaccion', $appointment->satisfaccion ?? '') == 2 ? 'selected' : '' }}>⭐⭐ 2 - Insatisfecho</option>
                                        <option value="3" {{ old('satisfaccion', $appointment->satisfaccion ?? '') == 3 ? 'selected' : '' }}>⭐⭐⭐ 3 - Neutral</option>
                                        <option value="4" {{ old('satisfaccion', $appointment->satisfaccion ?? '') == 4 ? 'selected' : '' }}>⭐⭐⭐⭐ 4 - Satisfecho</option>
                                        <option value="5" {{ old('satisfaccion', $appointment->satisfaccion ?? '') == 5 ? 'selected' : '' }}>⭐⭐⭐⭐⭐ 5 - Muy satisfecho</option>
                                    </select>
                                    <small class="text-muted">Calificación post-consulta</small>
                                </div>

                                <div class="form-group col-md-6">
                                    <label for="duracion_real" class="form-label">
                                        <i class="fas fa-clock text-primary"></i> Duración Real (minutos)
                                    </label>
                                    <input
                                        type="number" min="0"
                                        class="form-control @error('duracion_real') is-invalid @enderror"
                                        name="duracion_real" id="duracion_real"
                                        value="{{ old('duracion_real', $appointment->duracion_real ?? '') }}"
                                        placeholder="Ej: 30"
                                    >
                                    <small class="text-muted">Minutos reales de consulta</small>
                                    @error('duracion_real') <div class="invalid-feedback">{{ $message }}</div> @enderror
                                </div>
                            </div>
                            @endif
                        </div>

                        {{-- Sección: Precio (roles permitidos) --}}
                        @if ($isAdmin || $isVet)
                            <div class="section-block">
                                <div class="section-title">
                                    <span class="badge badge-primary mr-2">4</span> Facturación
                                </div>
                                <div class="form-group">
                                    <label for="precio" class="form-label">Precio (opcional)</label>
                                    <div class="input-group">
                                        <div class="input-group-prepend">
                                            <span class="input-group-text">S/</span>
                                        </div>
                                        <input
                                            type="number" step="0.01" min="0"
                                            class="form-control @error('precio') is-invalid @enderror"
                                            id="precio" name="precio"
                                            value="{{ old('precio', $appointment->precio ?? '') }}"
                                            placeholder="0.00"
                                        >
                                    </div>
                                    @error('precio') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                                </div>
                            </div>
                        @endif
                    </div>

                    {{-- Columna lateral: Tips / Estado --}}
                    <aside class="col-lg-4 border-left bg-white p-3 p-md-4 sidebar-hints">
                        <div class="hint-card">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-info-circle mr-2"></i>
                                <strong>Consejos rápidos</strong>
                            </div>
                            <ul class="pl-3 mb-0 small">
                                <li>Selecciona primero <em>Veterinario</em> y <em>Día</em> para habilitar los slots.</li>
                                <li>Los horarios evitan traslapes y consideran buffer.</li>
                                <li>Usa un motivo claro para acelerar la atención.</li>
                            </ul>
                        </div>

                        <div class="hint-card mt-3">
                            <div class="d-flex align-items-center mb-2">
                                <i class="fas fa-mobile-alt mr-2"></i>
                                <strong>Atajos</strong>
                            </div>
                            <p class="small mb-2">En móvil, el botón de <em>Ver horarios</em> aparecerá fijo cuando completes los campos necesarios.</p>
                            <span class="badge badge-light">Responsivo</span>
                            <span class="badge badge-light">Accesible</span>
                            <span class="badge badge-light">UX Mejorada</span>
                        </div>
                    </aside>
                </div>

                {{-- Barra de acciones sticky --}}
                <div class="actions-bar">
                    <div class="container-fluid d-flex align-items-center justify-content-end">
                        <button type="submit" class="btn btn-success px-4">
                            <i class="fas fa-save mr-2"></i>{{ isset($appointment) ? 'Actualizar' : 'Agendar' }}
                        </button>
                        <a href="{{ route('appointments.index') }}" class="btn btn-outline-secondary ml-2">Cancelar</a>
                    </div>
                </div>
            </form>
        </div>
    </div>
</div>

{{-- Modal: Slots disponibles --}}
<div class="modal fade" id="slotsModal" tabindex="-1" role="dialog" aria-labelledby="slotsModalLabel" aria-hidden="true">
  <div class="modal-dialog modal-dialog-centered modal-lg" role="document">
    <div class="modal-content slots-modal">
      <div class="modal-header">
        <h5 class="modal-title" id="slotsModalLabel"><i class="fas fa-clock mr-2"></i> Horarios disponibles</h5>
        <button type="button" class="close" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">&times;</span>
        </button>
      </div>
      <div class="modal-body">
        <div id="slotsContainer" class="slots-grid" aria-live="polite" aria-busy="false">
          <div class="empty-placeholder" id="slotsPlaceholder">
            <i class="far fa-calendar-alt mb-2"></i>
            <p class="mb-0">Selecciona veterinario y día, luego presiona <strong>“Ver horarios disponibles”</strong>.</p>
          </div>
        </div>
        <small class="text-muted d-block mt-3">Los horarios consideran buffer y evitan traslapes automáticamente.</small>
      </div>
      <div class="modal-footer">
        <button type="button" class="btn btn-light" data-dismiss="modal">Cerrar</button>
      </div>
    </div>
  </div>
</div>
@endsection

@push('scripts')
<script src="{{ asset('js/appointments/form.js') }}"></script>
@endpush
