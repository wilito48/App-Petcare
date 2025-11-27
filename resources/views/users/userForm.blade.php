@section('user-form')

<script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
<script src="{{ asset('js/users/user-form.js') }}"></script>
<script>
  // Si hubo errores en password, abrimos el bloque automáticamente
  $(function () {
    @if($errors->has('password') || $errors->has('password_confirmation'))
      $('#passwordFields').show();
      $('#togglePasswordBlockBtn').html('<i class="fas fa-times mr-1"></i> No cambiar contraseña');
    @endif
  });
</script>

<div class="card shadow-sm">
  <div class="card-header d-flex align-items-center">
    <h3 class="m-0 text-primary">
      <i class="fas fa-user-cog mr-2"></i> Datos del usuario
    </h3>
  </div>

  <div class="card-body">
    @if (isset($user))
      <form method="POST" action="{{ route('user.update', $user) }}" autocomplete="off" novalidate>
        @method('PATCH')
    @else
      <form method="POST" action="{{ route('user.store') }}" autocomplete="off" novalidate>
    @endif
      @csrf

      <div class="form-row">
        {{-- Nombre --}}
        <div class="form-group col-md-6">
          <label for="name"><strong>Nombre</strong></label>
          <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-user"></i></span></div>
            <input
              class="form-control @error('name') is-invalid @enderror"
              type="text"
              id="name"
              name="name"
              value="{{ isset($user) ? $user->name : old('name') }}"
              required
              maxlength="255"
              placeholder="Nombre y apellido"
            >
            @error('name') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>

        {{-- Correo --}}
        <div class="form-group col-md-6">
          <label for="email"><strong>Correo</strong></label>
          <div class="input-group">
            <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-envelope"></i></span></div>
            <input
              class="form-control @error('email') is-invalid @enderror"
              type="email"
              id="email"
              name="email"
              value="{{ isset($user) ? $user->email : old('email') }}"
              required
              maxlength="255"
              placeholder="usuario@correo.com"
            >
            @error('email') <div class="invalid-feedback">{{ $message }}</div> @enderror
          </div>
        </div>
      </div>

      {{-- Rol (Spatie) --}}
      <div class="form-group">
        <label for="role"><strong>Rol</strong></label>
        @php
          $currentRole = null;
          if (isset($user) && method_exists($user, 'getRoleNames')) {
            $currentRole = $user->getRoleNames()->first();
          } elseif (isset($user)) {
            $currentRole = $user->admin ? 'admin' : null;
          } else {
            $currentRole = old('role');
          }
        @endphp
        <select id="role" name="role" class="form-control @error('role') is-invalid @enderror" required>
          <option value="" disabled {{ $currentRole ? '' : 'selected' }}>Seleccione un rol…</option>
          <option value="admin"  {{ $currentRole === 'admin'  ? 'selected' : '' }}>Admin</option>
          <option value="vet"    {{ $currentRole === 'vet'    ? 'selected' : '' }}>Vet</option>
          <option value="client" {{ $currentRole === 'client' ? 'selected' : '' }}>Client</option>
        </select>
        @error('role') <div class="invalid-feedback">{{ $message }}</div> @enderror
      </div>

      {{-- Botón mostrar/ocultar bloque de contraseña (solo en edición) --}}
      @if (isset($user))
        <hr>
        <button
          type="button"
          class="btn btn-outline-info"
          id="togglePasswordBlockBtn"
          onclick="togglePasswordBlock()"
          data-toggle="tooltip"
          title="Actualice la contraseña del usuario"
        >
          <i class="fas fa-key mr-1"></i> Cambiar contraseña
        </button>
        <hr>
      @endif

      {{-- Contraseñas --}}
      <div id="passwordFields" @if(isset($user)) style="display:none;" @endif>
        <div class="form-row">
          <div class="form-group col-md-6">
            <label for="password"><strong>Contraseña</strong></label>
            <div class="input-group">
              <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
              <input
                class="form-control @error('password') is-invalid @enderror"
                type="password"
                id="password"
                name="password"
                @if(!isset($user)) required @endif
                minlength="8"
                autocomplete="new-password"
                placeholder="{{ isset($user) ? 'Nueva contraseña (opcional)' : 'Contraseña' }}"
              >
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="togglePassBtn" onclick="reveal('password','togglePassBtn')" title="Mostrar">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              @error('password') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
            <small class="form-text text-muted">
              Mínimo 8 caracteres, combina mayúsculas, minúsculas, números y símbolos.
            </small>
          </div>

          <div class="form-group col-md-6">
            <label for="password_confirmation"><strong>Confirmar contraseña</strong></label>
            <div class="input-group">
              <div class="input-group-prepend"><span class="input-group-text"><i class="fas fa-lock"></i></span></div>
              <input
                class="form-control @error('password_confirmation') is-invalid @enderror"
                type="password"
                id="password_confirmation"
                name="password_confirmation"
                @if(!isset($user)) required @endif
                autocomplete="new-password"
                placeholder="Repita la contraseña"
              >
              <div class="input-group-append">
                <button class="btn btn-outline-secondary" type="button" id="togglePassConfBtn" onclick="reveal('password_confirmation','togglePassConfBtn')" title="Mostrar">
                  <i class="fas fa-eye"></i>
                </button>
              </div>
              @error('password_confirmation') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
            </div>
          </div>
        </div>
      </div>

      <div class="d-flex justify-content-end">
        <button type="submit" class="btn btn-success">
          <i class="fas fa-save mr-1"></i> Guardar
        </button>
      </div>
    </form>
  </div>
</div>
@endsection
