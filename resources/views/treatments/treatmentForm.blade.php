@section('treatment-form')

<div class="card shadow-lg mx-auto my-4" style="max-width: 630px; border-radius:18px;">
    <div class="card-header text-white bg-gradient-primary py-3" style="border-radius: 18px 18px 0 0;">
        <h4 class="mb-0"><i class="fas fa-notes-medical mr-2"></i>{{ isset($treatment) ? 'Editar tratamiento' : 'Registrar tratamiento' }}</h4>
    </div>
    <div class="card-body p-4 bg-light">
        @if (isset($treatment))
        <form class="form" method="POST" action="{{ route('treatment.update',$treatment) }}">
            @method('PATCH')
        @else
        <form class="form" method="POST" action="{{ route('treatment.store') }}">
        @endif
            @csrf

            <!-- Nombre -->
            <div class="form-group mb-4">
                <label for="nombre" class="font-weight-bold"><i class="fas fa-capsules"></i> Nombre</label>
                <input
                    type="text"
                    class="form-control shadow-sm @error('nombre') is-invalid @enderror"
                    name="nombre"
                    id="nombre"
                    placeholder="Ej: Antiparasitario canino"
                    value="{{ old('nombre', $treatment->nombre ?? '') }}"
                    required>
                @error('nombre')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <!-- Dosis y Caducidad -->
            <div class="form-row mb-4">
                <div class="form-group col-md-6">
                    <label for="dosis" class="font-weight-bold"><i class="fas fa-vial"></i> Dosis</label>
                    <div class="input-group">
                        <input
                            type="number"
                            step=".01"
                            class="form-control shadow-sm @error('dosis') is-invalid @enderror"
                            name="dosis"
                            id="dosis"
                            placeholder="0.00"
                            value="{{ old('dosis', $treatment->dosis ?? '') }}"
                            required>
                        <div class="input-group-append">
                            <span class="input-group-text">ml/mg</span>
                        </div>
                        @error('dosis')
                        <div class="invalid-feedback d-block">{{$message}}</div>
                        @enderror
                    </div>
                </div>
                <div class="form-group col-md-6">
                    <label for="fecha_caducidad" class="font-weight-bold"><i class="far fa-calendar-alt"></i> Caducidad</label>
                    <input
                        type="date"
                        class="form-control shadow-sm @error('fecha_caducidad') is-invalid @enderror"
                        name="fecha_caducidad"
                        id="fecha_caducidad"
                        value="{{ old('fecha_caducidad', $treatment->fecha_caducidad ?? '') }}"
                        required>
                    @error('fecha_caducidad')
                    <div class="invalid-feedback">{{$message}}</div>
                    @enderror
                </div>
            </div>

            <!-- Tipo -->
            <div class="form-group mb-4">
                <label for="tipo" class="font-weight-bold"><i class="fas fa-syringe"></i> Tipo</label>
                <select id="tipo" name="tipo" class="form-control shadow-sm" required>
                    <option value="">Seleccione tipo...</option>
                    <option value="medicina" {{ old('tipo', $treatment->tipo ?? '') == 'medicina' ? 'selected' : '' }}>Medicina</option>
                    <option value="vacuna" {{ old('tipo', $treatment->tipo ?? '') == 'vacuna' ? 'selected' : '' }}>Vacuna</option>
                </select>
                @error('tipo')
                <div class="invalid-feedback d-block">{{$message}}</div>
                @enderror
            </div>

            <!-- Descripción -->
            <div class="form-group mb-4">
                <label for="descripcion" class="font-weight-bold"><i class="fas fa-align-left"></i> Descripción / Instrucciones</label>
                <textarea
                    class="form-control shadow-sm @error('descripcion') is-invalid @enderror"
                    name="descripcion"
                    id="descripcion"
                    placeholder="Notas, advertencias, instrucciones..."
                    rows="2">{{ old('descripcion', $treatment->descripcion ?? '') }}</textarea>
                @error('descripcion')
                <div class="invalid-feedback">{{$message}}</div>
                @enderror
            </div>

            <div class="form-row mb-2">
                <!-- Frecuencia -->
                <div class="form-group col-md-6">
                    <label for="frecuencia" class="font-weight-bold"><i class="fas fa-redo"></i> Frecuencia</label>
                    <select id="frecuencia" name="frecuencia" class="form-control shadow-sm" required>
                        <option value="">Seleccione...</option>
                        <option value="diaria" {{ old('frecuencia', $treatment->frecuencia ?? '') == 'diaria' ? 'selected' : '' }}>Diaria</option>
                        <option value="semanal" {{ old('frecuencia', $treatment->frecuencia ?? '') == 'semanal' ? 'selected' : '' }}>Semanal</option>
                        <option value="mensual" {{ old('frecuencia', $treatment->frecuencia ?? '') == 'mensual' ? 'selected' : '' }}>Mensual</option>
                        <option value="única_vez" {{ old('frecuencia', $treatment->frecuencia ?? '') == 'única_vez' ? 'selected' : '' }}>Única vez</option>
                    </select>
                    @error('frecuencia')
                    <div class="invalid-feedback d-block">{{$message}}</div>
                    @enderror
                </div>
                <!-- Estado -->
                <div class="form-group col-md-6">
                    <label for="estado" class="font-weight-bold"><i class="fas fa-traffic-light"></i> Estado</label>
                    <select id="estado" name="estado" class="form-control shadow-sm" required>
                        <option value="">Seleccione...</option>
                        <option value="activo" {{ old('estado', $treatment->estado ?? '') == 'activo' ? 'selected' : '' }}>Activo</option>
                        <option value="suspendido" {{ old('estado', $treatment->estado ?? '') == 'suspendido' ? 'selected' : '' }}>Suspendido</option>
                        <option value="finalizado" {{ old('estado', $treatment->estado ?? '') == 'finalizado' ? 'selected' : '' }}>Finalizado</option>
                    </select>
                    @error('estado')
                    <div class="invalid-feedback d-block">{{$message}}</div>
                    @enderror
                </div>
            </div>

            <button type="submit" class="btn btn-success btn-block mt-4 shadow-sm">
                <i class="fas fa-save"></i> Guardar tratamiento
            </button>
        </form>
    </div>
</div>
@endsection
