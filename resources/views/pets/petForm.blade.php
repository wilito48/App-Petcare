@section('pet-form')
@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets/petForm.css') }}">
@endpush

@php
  $authUser = auth()->user();
  $isClient = $authUser->hasRole('client');
  $clientOwnerId = $authUser->owner?->id;
  $clientOwnerName = $authUser->owner?->nombre ?? 'Mi cuenta';
@endphp

<div class="pet-form card shadow border-0 mt-3">
    <!-- Encabezado visual -->
<div class="of-card-header" style="background: linear-gradient(133deg,#e0edfa 0%, #fbeff4 100%); padding: 2.3rem 2rem 1.4rem 2rem;">
  <div style="display: flex; align-items: flex-start; gap: 1.0em;">
    <img src="{{ asset('icons/pets/fa-paw.png') }}" alt="Mascota" style="width: 2.8em; height: 2.8em; margin-right: 0.7em;" />
    <div>
      <h2 style="font-size: 2rem; font-weight: 700; margin-bottom: .18em;">Datos de la mascota</h2>
      <p style="font-size: 1.1em; color: #059669; margin:0;">
        Ingresa o edita la información principal de tu mascota.
      </p>
    </div>
  </div>
</div>


  <div class="card-body bg-light">
    @if (isset($pet))
      <form class="form needs-validation" method="POST" action="{{ route('pet.update',$pet) }}" enctype="multipart/form-data">
        @method('PATCH')
    @else
      <form class="form needs-validation" method="POST" action="{{ route('pet.store') }}" enctype="multipart/form-data">
    @endif
      @csrf

    <!-- FOTO -->
    <div class="media-uploader mb-4">
      <div class="media-preview">
        @if (isset($pet) && $pet->foto !== "img/PetAvatarDefault.png" && Storage::disk('public')->exists($pet->foto))
          <img src="{{ Storage::url($pet->foto) }}" 
            id="fotoPreview" 
            class="pet-photo-preview img-thumbnail rounded shadow-sm"
            onerror="this.onerror=null; this.src='{{ asset('img/PetAvatarDefault.png') }}'" />
        @else
          <img src="{{ asset('img/PetAvatarDefault.png') }}" id="fotoPreview" class="pet-photo-preview img-thumbnail rounded shadow-sm" />
        @endif
      </div>
      <div class="media-controls">
        <label for="foto" class="form-label fw-semibold">
          <img src="{{ asset('icons/pets/fa-camera.png') }}" class="input-label-icon" />
          Fotografía
        </label>
        <input class="form-control @error('foto') is-invalid @enderror" type="file" name="foto" id="foto" accept="image/*">
        <small class="form-text text-muted">Formatos: JPG/PNG/WEBP. Sugerido 1:1 (cuadrado).</small>
        @error('foto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
      </div>
    </div>

      <!-- DATOS PRINCIPALES -->
      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <label for="nombre" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-pet.png') }}" class="input-label-icon" />
            Nombre
          </label>
          <input type="text" class="form-control form-control-lg @error('nombre') is-invalid @enderror" name="nombre" id="nombre"
            placeholder="Ej.: Kira" value="{{ isset($pet) ? $pet->nombre : old('nombre') }}" required>
          @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="raza" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/titulo-raza.jpg') }}" class="input-label-icon" />
            Raza
          </label>
          <input type="text" class="form-control form-control-lg @error('raza') is-invalid @enderror" name="raza" id="raza"
            placeholder="Ej.: Labrador" value="{{ isset($pet) ? $pet->raza : old('raza') }}" required>
          @error('raza') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="color" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-palette.png') }}" class="input-label-icon" />
            Color
          </label>
          <input type="text" class="form-control form-control-lg @error('color') is-invalid @enderror" name="color" id="color"
            placeholder="Ej.: Dorado" value="{{ isset($pet) ? $pet->color : old('color') }}" required>
          @error('color') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <!-- ESPECIAL -->
      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <label for="nacimiento" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-calendar-alt.png') }}" class="input-label-icon" />
            Fecha de nacimiento
          </label>
          <input type="date" class="form-control form-control-lg @error('nacimiento') is-invalid @enderror"
            name="nacimiento" id="nacimiento"
            value="{{ isset($pet) ? $pet->nacimiento : old('nacimiento') }}">
          @error('nacimiento') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="peso_actual" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-weight.png') }}" class="input-label-icon" />
            Peso actual (kg)
          </label>
          <input type="number" step="0.01" min="0" class="form-control form-control-lg @error('peso_actual') is-invalid @enderror"
            name="peso_actual" id="peso_actual" placeholder="Ej.: 5.60"
            value="{{ isset($pet) ? $pet->peso_actual : old('peso_actual') }}">
          @error('peso_actual') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <label for="vacunas_al_dia" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-check-circle.png') }}" class="input-label-icon" />
            Vacunas al día
          </label>
          <div class="toggle-switch">
            <input type="checkbox"
              class="toggle-checkbox @error('vacunas_al_dia') is-invalid @enderror"
              name="vacunas_al_dia" id="vacunas_al_dia" value="1"
              {{ (isset($pet) && $pet->vacunas_al_dia) || old('vacunas_al_dia') ? 'checked' : '' }}>
            <label class="toggle-slider" for="vacunas_al_dia"></label>
          </div>
          @error('vacunas_al_dia') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="alergias" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-warning.png') }}" class="input-label-icon" />
            Alergias/sensibilidades
          </label>
          <input type="text" class="form-control @error('alergias') is-invalid @enderror" name="alergias" id="alergias"
            placeholder="Ej.: Antibiótico, polen, etc." value="{{ isset($pet) ? $pet->alergias : old('alergias') }}">
          @error('alergias') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      {{-- NUEVOS CAMPOS ML --}}
      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <label for="microchip" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-microchip.png') }}" class="input-label-icon" onerror="this.src='{{ asset('icons/pets/fa-pet.png') }}'"/>
            Microchip
          </label>
          <input type="text" class="form-control @error('microchip') is-invalid @enderror" name="microchip" id="microchip"
            placeholder="Número de microchip" value="{{ isset($pet) ? $pet->microchip : old('microchip') }}">
          @error('microchip') <div class="invalid-feedback">{{ $message }}</div> @enderror
          <small class="text-muted">Número único de identificación</small>
        </div>
        <div class="field">
          <label for="esterilizado" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-check-circle.png') }}" class="input-label-icon" />
            Esterilizado/Castrado
          </label>
          <div class="toggle-switch">
            <input type="checkbox"
              class="toggle-checkbox @error('esterilizado') is-invalid @enderror"
              name="esterilizado" id="esterilizado" value="1"
              {{ (isset($pet) && $pet->esterilizado) || old('esterilizado') ? 'checked' : '' }}>
            <label class="toggle-slider" for="esterilizado"></label>
          </div>
          @error('esterilizado') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
      </div>

      <div class="form-grid cols-2 mb-4" id="fecha_esterilizacion_field" style="display: {{ (isset($pet) && $pet->esterilizado) || old('esterilizado') ? 'block' : 'none' }};">
        <div class="field">
          <label for="fecha_esterilizacion" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-calendar-alt.png') }}" class="input-label-icon" />
            Fecha de Esterilización
          </label>
          <input type="date" class="form-control @error('fecha_esterilizacion') is-invalid @enderror"
            name="fecha_esterilizacion" id="fecha_esterilizacion"
            value="{{ isset($pet) ? $pet->fecha_esterilizacion : old('fecha_esterilizacion') }}">
          @error('fecha_esterilizacion') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
        <div class="field"></div>
      </div>

      <div class="mb-4">
        <label for="condiciones_cronicas" class="form-label fw-semibold">
          <img src="{{ asset('icons/pets/fa-heartbeat.png') }}" class="input-label-icon" onerror="this.src='{{ asset('icons/pets/fa-warning.png') }}'"/>
          Condiciones Crónicas
        </label>
        <textarea class="form-control @error('condiciones_cronicas') is-invalid @enderror" 
          name="condiciones_cronicas" id="condiciones_cronicas" rows="3"
          placeholder="Ej: Diabetes, Artritis, Insuficiencia renal (una por línea)">{{ isset($pet) && $pet->condiciones_cronicas ? (is_array(json_decode($pet->condiciones_cronicas, true)) ? implode("\n", json_decode($pet->condiciones_cronicas, true)) : '') : old('condiciones_cronicas') }}</textarea>
        @error('condiciones_cronicas') <div class="invalid-feedback">{{ $message }}</div> @enderror
        <small class="text-muted">Ingrese una condición por línea. Estas se usarán para recomendaciones de tratamiento.</small>
      </div>

      <!-- ESPECIE / FECHA CONSULTA -->
      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <label for="specie_id" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-leaf.png') }}" class="input-label-icon" />
            Especie
          </label>
          <select id="specie_id" name="specie_id" class="form-select form-select-lg @error('specie_id') is-invalid @enderror" required>
            <option value="0" selected>Seleccione la especie...</option>
            @foreach ($species as $specie)
              @php
                $selected = isset($pet)
                  ? ($errors->any() ? ($specie->id == old('specie_id')) : ($specie->id == $pet->specie_id))
                  : ($specie->id == old('specie_id'));
              @endphp
              <option value="{{ $specie->id }}" {{ $selected ? 'selected' : '' }}>
                {{ $specie->nombre }}
              </option>
            @endforeach
          </select>
          @error('specie_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
        </div>
        <div class="field">
          <label for="fecha_consulta" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-calendar-alt.png') }}" class="input-label-icon" />
            Fecha de consulta
          </label>
          <input type="date" class="form-control form-control-lg @error('fecha_consulta') is-invalid @enderror"
            name="fecha_consulta" id="fecha_consulta"
            value="{{ isset($pet) ? $pet->fecha_consulta : old('fecha_consulta') }}"
            required>
          @error('fecha_consulta') <div class="invalid-feedback">{{ $message }}</div> @enderror
        </div>
      </div>

      <!-- SEXO + DUEÑO -->
      <div class="form-grid cols-2 mb-4">
        <div class="field">
          <fieldset class="sex-fieldset bg-white shadow-sm">
            <legend class="legend">
              <img src="{{ asset('icons/pets/titulo-sexo.png') }}" class="input-label-icon" />
              Sexo
            </legend>
            <div class="sex-toggle">
              <input class="btn-check" type="radio" name="sexo" id="sexoM" value="M"
                     {{ (isset($pet) && $pet->sexo === 'M') || (!isset($pet)) ? 'checked' : '' }}>
              <label class="btn btn-sm btn-macho" for="sexoM"><img src="{{ asset('icons/pets/fa-mars.png') }}" class="input-label-icon-sm" /> Macho</label>
              <input class="btn-check" type="radio" name="sexo" id="sexoH" value="H"
                     {{ (isset($pet) && $pet->sexo === 'H') ? 'checked' : '' }}>
              <label class="btn btn-sm btn-hembra" for="sexoH"><img src="{{ asset('icons/pets/fa-venus.png') }}" class="input-label-icon-sm" /> Hembra</label>
            </div>
          </fieldset>
        </div>
        <div class="field">
          <label for="owner_id" class="form-label fw-semibold">
            <img src="{{ asset('icons/pets/fa-user-shield.png') }}" class="input-label-icon" />
            Dueño
          </label>
          @if ($isClient)
            <input type="hidden" name="owner_id" value="{{ $clientOwnerId }}">
            <input type="text" class="form-control form-control-lg" value="{{ $clientOwnerName }}" disabled>
          @else
            <select id="owner_id" name="owner_id" class="form-select form-select-lg @error('owner_id') is-invalid @enderror" required>
              <option value="">Seleccione un dueño...</option>
              <option value="0" {{ (old('owner_id') == '0' || (isset($pet) && $pet->owner_id === null)) ? 'selected' : '' }}>
                Sin dueño (adoptable)
              </option>
              @if($owners->isNotEmpty())
                <optgroup label="Dueños existentes">
                  @foreach ($owners as $owner)
                    @php
                      $selected = false;
                      if (isset($pet)) {
                          $selected = (old('owner_id') == $owner->id) || ($pet->owner_id == $owner->id);
                      } else {
                          $selected = (old('owner_id') == $owner->id);
                      }
                    @endphp
                    <option value="{{ $owner->id }}" {{ $selected ? 'selected' : '' }}>
                      {{ $owner->nombre }} ({{ $owner->correo ?? 'Sin correo' }})
                    </option>
                  @endforeach
                </optgroup>
              @endif
              @if(isset($clients) && $clients->isNotEmpty())
                <optgroup label="Clientes sin dueño">
                  @foreach ($clients as $client)
                    @php
                      $selected = false;
                      if (isset($pet)) {
                          $selected = (old('owner_id') == 'client_' . $client->id);
                      } else {
                          $selected = (old('owner_id') == 'client_' . $client->id);
                      }
                    @endphp
                    <option value="client_{{ $client->id }}" {{ $selected ? 'selected' : '' }}>
                      {{ $client->name }} ({{ $client->email }}) - Crear nuevo dueño
                    </option>
                  @endforeach
                </optgroup>
              @endif
            </select>
            @error('owner_id') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
          @endif
        </div>
      </div>

      <!-- OBSERVACIONES -->
      <div class="mb-4">
        <label for="observaciones" class="form-label fw-semibold">
          <img src="{{ asset('icons/pets/fa-sticky-note.png') }}" class="input-label-icon" />
          Observaciones
        </label>
        <textarea class="form-control @error('observaciones') is-invalid @enderror" name="observaciones" id="observaciones" rows="4"
          placeholder="Antecedentes, conductas, alergias, notas clínicas..." required>
          @if (isset($pet)){{ $pet->observaciones }}@else{{ old('observaciones') }}@endif
        </textarea>
        @error('observaciones') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      <!-- ACTIVO (oculto por defecto) -->
      <input type="hidden" name="activo" value="1">

      <!-- GUARDAR -->
      <div class="text-end">
        <button type="submit" class="btn btn-success btn-lg px-4 shadow-sm">
          <img src="{{ asset('icons/pets/boton-guardar.png') }}" alt="Guardar" class="btn-icon-img">
          Guardar
        </button>
      </div>
    </form>
  </div>
</div>

@push('scripts')
<script src="{{ asset('js/pets/petForm.js') }}"></script>
@endpush
@endsection
