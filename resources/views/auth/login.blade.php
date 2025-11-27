@extends('layouts.guest')

@section('page-title', 'Login')

@push('styles')
<!-- CDNs para estilos -->
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
<link href="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/css/sb-admin-2.min.css" rel="stylesheet">
<link rel="stylesheet" href="{{ asset('css/auth.css') }}?v={{ filemtime(public_path('css/auth.css')) }}">
@endpush

@section('content')
<div class="auth-bg">
  <div class="auth-card">
    <img src="{{ asset('img/Petcare1.png') }}" alt="Petcare" class="auth-logo">
    <h1 class="auth-title">¡Bienvenido!</h1>

    @if (session('status'))
      <div class="alert alert-success auth-alert" role="status">{{ session('status') }}</div>
    @endif

    @if ($errors->any())
      <div class="alert alert-danger auth-alert" role="alert">
        <ul class="mb-0">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <form method="POST" action="{{ route('login') }}" class="auth-form" novalidate>
      @csrf

      <label for="email" class="auth-label">Correo electrónico</label>
      <div class="input-icon">
        <span class="icon mail" aria-hidden="true"></span>
        <input id="email" name="email" type="email" class="auth-control"
               placeholder="admin@petcare.com" value="{{ old('email') }}" required autocomplete="username">
      </div>

      <div class="auth-row">
        <label for="password" class="auth-label mb-0">Contraseña</label>
        @if (Route::has('password.request'))
          <a href="{{ route('password.request') }}" class="auth-link">¿Olvidaste tu contraseña?</a>
        @endif
      </div>

      <div class="input-icon">
        <span class="icon lock" aria-hidden="true"></span>
        <input id="password" name="password" type="password" class="auth-control"
               placeholder="••••••••" required autocomplete="current-password" aria-describedby="pwd-hint">
        <button type="button" class="toggle-eye" id="togglePassword" aria-label="Mostrar u ocultar contraseña"></button>
        <small id="pwd-hint" class="field-hint" aria-live="polite"></small>
      </div>

      <label class="remember">
        <input type="checkbox" name="remember" id="remember_me">
        <span>Recordarme</span>
      </label>

      <button type="submit" class="btn-auth" id="loginBtn">
        <span class="paw" aria-hidden="true"></span>
        Iniciar Sesión
      </button>
    </form>
  </div>
</div>
@endsection

@push('scripts')
<!-- CDNs para scripts -->
<script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/jquery.easing@1.4.1/jquery.easing.min.js"></script>
<script src="https://cdn.jsdelivr.net/npm/startbootstrap-sb-admin-2@4.1.4/js/sb-admin-2.min.js"></script>

<!-- Tu JS personalizado -->
<script defer src="{{ asset('js/auth.js') }}?v={{ filemtime(public_path('js/auth.js')) }}"></script>
@endpush