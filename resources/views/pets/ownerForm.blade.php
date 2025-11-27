@section('owner-form')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets/ownerForm.css') }}">
@endpush

<section class="of-container" aria-labelledby="ownerFormTitle">
  
  <!-- Tarjeta principal del formulario -->
  <div class="of-card" id="ownerForm" role="region" aria-label="Formulario de datos del dueño">
    
    <!-- Encabezado con gradiente sutil -->
    <div class="of-card-header">
      <div class="of-header-content">
        <div class="of-icon-badge">
          <img src="{{ asset('icons/owner/fa-user-shield.png') }}" alt="Usuario protegido" class="of-icon-badge-img">
        </div>
        <div>
          <h2 class="of-title" id="ownerFormTitle">Información del Propietario</h2>
          <p class="of-subtitle">Los campos marcados con <span class="of-required">*</span> son obligatorios</p>
        </div>
      </div>
      
      <!-- Indicador de progreso visual (opcional) -->
      <div class="of-progress-dots" aria-hidden="true">
        <span class="of-dot active"></span>
        <span class="of-dot"></span>
        <span class="of-dot"></span>
      </div>
    </div>

    <!-- Cuerpo del formulario -->
    <div class="of-card-body">
      @if (isset($owner))
        <form class="of-form" method="POST" action="{{ url('/owner/'.$owner->id.'/'.$pet->id) }}" novalidate>
          @method('PATCH')
      @else
        <form class="of-form" method="POST" action="{{ url('/owner') }}" novalidate>
      @endif
        @csrf

        @if (isset($pet))
          <input type="hidden" name="pet_id" value="{{ $pet->id }}">
        @else
          <input type="hidden" name="pet_id" value="0">
        @endif

        <!-- Sección 1: Identificación -->
        <div class="of-section">
          <div class="of-section-header">
            <h3 class="of-section-title">
              <img src="{{ asset('icons/owner/fa-id-card.png') }}" alt="Identificación" class="of-section-title-img">
              Identificación
            </h3>
          </div>

          <!-- DNI con búsqueda -->
          <div class="of-field-group">
            <label for="dni" class="of-label">
              DNI <span class="of-required">*</span>
            </label>
            <div class="of-input-with-action">
              <input
                type="text"
                class="of-input @error('dni') of-input--error @enderror"
                id="dni"
                name="dni"
                placeholder="12345678"
                maxlength="8"
                inputmode="numeric"
                value="{{ old('dni', $owner->dni ?? '') }}"
                aria-describedby="dniHelp dniError"
                required>
              <button
                class="of-btn-action"
                type="button"
                id="buscarDni"
                aria-label="Buscar datos del propietario en RENIEC">
                <img src="{{ asset('icons/owner/boton-buscar.png') }}" alt="Buscar" class="of-btn-action-img">
                <span>Buscar</span>
              </button>
            </div>
            <small id="dniHelp" class="of-help-text">Ingresa 8 dígitos para buscar automáticamente</small>
            @error('dni')
              <div class="of-error-message" id="dniError" role="alert">
                <i class="fas fa-exclamation-circle"></i>
                {{ $message }}
              </div>
            @enderror
          </div>
        </div>

        <!-- Sección 2: Datos Personales -->
        <div class="of-section">
          <div class="of-section-header">
            <h3 class="of-section-title">
              <img src="{{ asset('icons/owner/fa-user.png') }}" alt="Datos personales" class="of-section-title-img">
              Datos Personales
            </h3>
          </div>

          <div class="of-grid of-grid--3">
            <!-- Apellido Paterno -->
            <div class="of-field-group">
              <label for="apellido_paterno" class="of-label">
                Apellido Paterno <span class="of-required">*</span>
              </label>
              <input
                type="text"
                class="of-input @error('apellido_paterno') of-input--error @enderror"
                id="apellido_paterno"
                name="apellido_paterno"
                placeholder="Ingrese apellido"
                value="{{ old('apellido_paterno', $owner->apellido_paterno ?? '') }}"
                required>
              @error('apellido_paterno')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Apellido Materno -->
            <div class="of-field-group">
              <label for="apellido_materno" class="of-label">
                Apellido Materno <span class="of-required">*</span>
              </label>
              <input
                type="text"
                class="of-input @error('apellido_materno') of-input--error @enderror"
                id="apellido_materno"
                name="apellido_materno"
                placeholder="Ingrese apellido"
                value="{{ old('apellido_materno', $owner->apellido_materno ?? '') }}"
                required>
              @error('apellido_materno')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Nombres -->
            <div class="of-field-group of-field--full">
              <label for="nombre" class="of-label">
                Nombres <span class="of-required">*</span>
              </label>
              <input
                type="text"
                class="of-input @error('nombre') of-input--error @enderror"
                id="nombre"
                name="nombre"
                placeholder="Ej: Juan Carlos"
                value="{{ old('nombre', $owner->nombre ?? '') }}"
                required>
              @error('nombre')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>
          </div>

          <div class="of-grid of-grid--3">
            <!-- Fecha de Nacimiento -->
            <div class="of-field-group">
              <label for="fecha_nacimiento" class="of-label">
                Fecha de Nacimiento
              </label>
              <div class="of-input-icon">
                <img src="{{ asset('icons/owner/fa-calendar-alt.png') }}" alt="Fecha de Nacimiento" class="of-input-icon-img">
                <input
                  type="date"
                  class="of-input of-input--icon @error('fecha_nacimiento') of-input--error @enderror"
                  id="fecha_nacimiento"
                  name="fecha_nacimiento"
                  value="{{ old('fecha_nacimiento', $owner->fecha_nacimiento ?? '') }}">
              </div>
              @error('fecha_nacimiento')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Sexo -->
            <div class="of-field-group">
              <label for="sexo" class="of-label">Sexo</label>
              <div class="of-select-wrapper">
                <select
                  class="of-select @error('sexo') of-input--error @enderror"
                  name="sexo"
                  id="sexo">
                  <option value="">Seleccione</option>
                  <option value="M" @if(old('sexo', $owner->sexo ?? '')=='M') selected @endif>Masculino</option>
                  <option value="F" @if(old('sexo', $owner->sexo ?? '')=='F') selected @endif>Femenino</option>
                  <option value="Otro" @if(old('sexo', $owner->sexo ?? '')=='Otro') selected @endif>Otro</option>
                </select>
                <i class="fas fa-chevron-down"></i>
              </div>
              @error('sexo')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Estado Civil -->
            <div class="of-field-group">
              <label for="estado_civil" class="of-label">Estado Civil</label>
              <div class="of-select-wrapper">
                <select
                  id="estado_civil"
                  name="estado_civil"
                  class="of-select @error('estado_civil') of-input--error @enderror">
                  <option value="">Seleccione</option>
                  <option value="SO" @if(old('estado_civil', $owner->estado_civil ?? '')=='SO') selected @endif>Soltero(a)</option>
                  <option value="CA" @if(old('estado_civil', $owner->estado_civil ?? '')=='CA') selected @endif>Casado(a)</option>
                  <option value="VI" @if(old('estado_civil', $owner->estado_civil ?? '')=='VI') selected @endif>Viudo(a)</option>
                  <option value="DI" @if(old('estado_civil', $owner->estado_civil ?? '')=='DI') selected @endif>Divorciado(a)</option>
                  <option value="CO" @if(old('estado_civil', $owner->estado_civil ?? '')=='CO') selected @endif>Conviviente</option>
                </select>
                <i class="fas fa-chevron-down"></i>
              </div>
              @error('estado_civil')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>
          </div>
        </div>

        <!-- Sección 3: Contacto -->
        <div class="of-section">
          <div class="of-section-header">
            <h3 class="of-section-title">
              <img src="{{ asset('icons/owner/fa-address-book.png') }}" alt="Info Contacto" class="of-section-title-img">
              Información de Contacto
            </h3>
          </div>

          <div class="of-grid of-grid--2">
            <!-- Teléfono -->
            <div class="of-field-group">
              <label for="telefono" class="of-label">
                Teléfono <span class="of-required">*</span>
              </label>
              <div class="of-input-icon">
                <img src="{{ asset('icons/owner/fa-phone.png') }}" alt="Teléfono" class="of-input-icon-img">
                <input
                  type="text"
                  class="of-input of-input--icon @error('telefono') of-input--error @enderror"
                  id="telefono"
                  name="telefono"
                  placeholder="999 999 999"
                  value="{{ old('telefono', $owner->telefono ?? '') }}"
                  inputmode="numeric"
                  autocomplete="tel"
                  data-mask="phone"
                  required>
              </div>

              @error('telefono')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Correo -->
            <div class="of-field-group">
              <label for="correo" class="of-label">
                Correo Electrónico <span class="of-required">*</span>
              </label>
              <div class="of-input-icon">
                <img src="{{ asset('icons/owner/fa-envelope.png') }}" alt="Correo" class="of-input-icon-img">
                <input
                  type="email"
                  class="of-input of-input--icon @error('correo') of-input--error @enderror"
                  id="correo"
                  name="correo"
                  placeholder="correo@ejemplo.com"
                  value="{{ old('correo', $owner->correo ?? '') }}"
                  autocomplete="email"
                  required>
              </div>

              @error('correo')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>
          </div>

          <div class="of-grid of-grid--2">
            <!-- Dirección -->
            <div class="of-field-group">
              <label for="direccion" class="of-label">
                Dirección <span class="of-required">*</span>
              </label>
              <div class="of-input-icon">
                <img src="{{ asset('icons/owner/fa-map-marker-alt.png') }}" alt="Dirección" class="of-input-icon-img">
                <input
                  type="text"
                  class="of-input of-input--icon @error('direccion') of-input--error @enderror"
                  id="direccion"
                  name="direccion"
                  placeholder="Av. Principal 123, Lima"
                  value="{{ old('direccion', $owner->direccion ?? '') }}"
                  required>
              </div>

              @error('direccion')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Ubigeo -->
            <div class="of-field-group">
              <label for="ubigeo_direccion" class="of-label">
                Ubigeo
              </label>
              <div class="of-input-icon">
                <img src="{{ asset('icons/owner/fa-globe-americas.png') }}" alt="Ubigeo" class="of-input-icon-img">
                <input
                  type="text"
                  class="of-input of-input--icon @error('ubigeo_direccion') of-input--error @enderror"
                  id="ubigeo_direccion"
                  name="ubigeo_direccion"
                  placeholder="Código de ubigeo (opcional)"
                  value="{{ old('ubigeo_direccion', $owner->ubigeo_direccion ?? '') }}">
              </div>

              @error('ubigeo_direccion')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>
          </div>
          
          {{-- ML FIELDS: Preferencias de Contacto y Marketing --}}
          <div class="of-grid of-grid--2">
            <!-- Preferencia de Contacto -->
            <div class="of-field-group">
              <label for="preferencia_contacto" class="of-label">
                <i class="fas fa-comment-dots mr-1"></i> Preferencia de Contacto
              </label>
              <div class="of-select-wrapper">
                <select
                  id="preferencia_contacto"
                  name="preferencia_contacto"
                  class="of-select @error('preferencia_contacto') of-input--error @enderror">
                  <option value="">Seleccione</option>
                  <option value="email" @if(old('preferencia_contacto', $owner->preferencia_contacto ?? '')=='email') selected @endif>📧 Email</option>
                  <option value="telefono" @if(old('preferencia_contacto', $owner->preferencia_contacto ?? '')=='telefono') selected @endif>📞 Teléfono</option>
                  <option value="whatsapp" @if(old('preferencia_contacto', $owner->preferencia_contacto ?? '')=='whatsapp') selected @endif>💬 WhatsApp</option>
                  <option value="sms" @if(old('preferencia_contacto', $owner->preferencia_contacto ?? '')=='sms') selected @endif>📱 SMS</option>
                </select>
                <i class="fas fa-chevron-down"></i>
              </div>
              <small class="of-help-text">¿Cómo prefieres que te contactemos?</small>
              @error('preferencia_contacto')
                <div class="of-error-message" role="alert">
                  <i class="fas fa-exclamation-circle"></i>
                  {{ $message }}
                </div>
              @enderror
            </div>

            <!-- Acepta Marketing -->
            <div class="of-field-group">
              <label class="of-label"><i class="fas fa-bullhorn mr-1"></i> Comunicaciones de Marketing</label>
              <div class="of-checkbox-wrapper" style="margin-top: 0.5rem;">
                <input
                  type="checkbox"
                  class="of-checkbox"
                  id="acepta_marketing"
                  name="acepta_marketing"
                  value="1"
                  {{ old('acepta_marketing', $owner->acepta_marketing ?? false) ? 'checked' : '' }}>
                <label for="acepta_marketing" class="of-checkbox-label">
                  <span class="of-checkbox-box">
                    <i class="fas fa-check"></i>
                  </span>
                  <span>Acepto recibir promociones y ofertas especiales</span>
                </label>
              </div>
              <small class="of-help-text">Puedes cambiar esta preferencia en cualquier momento</small>
            </div>
          </div>
        </div>

        <!-- Botón de envío -->
        <div class="of-form-footer">
          <button type="submit" class="of-btn of-btn--primary">
            <img src="{{ asset('icons/owner/boton-guardar.png') }}" alt="Guardar" class="of-btn-icon-img">
            <span>Guardar Información</span>
            <div class="of-btn-shine"></div>
          </button>
        </div>
      </form>
    </div>
  </div>

  <!-- Botón para alternar visibilidad del formulario -->
<!-- Botón para alternar visibilidad del formulario -->
<div class="of-toggle-wrapper">
  <button
    type="button"
    class="of-btn of-btn--secondary"
    id="buttonForm"
    data-target="#ownerForm"
    aria-controls="ownerForm"
    aria-expanded="true">
    <img id="eyeIcon" src="{{ asset('icons/owner/ojito-abierto.png') }}" alt="Mostrar/Ocultar" style="width:22px;height:22px;margin-right:0.5em;">
    <span id="btnTextOwner">Omitir registro del propietario</span>
  </button>
  <p class="of-toggle-hint">Si el propietario ya está registrado, puedes omitir este paso</p>
</div>


</section>

@push('scripts')
<script src="{{ asset('js/pets/ownerForm.js') }}"></script>
@endpush

@endsection
