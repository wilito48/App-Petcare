@extends('layouts.sbadmin')

@section('page-title', 'Editar usuario')

@include('users.userForm', ['user' => $user])

@section('content')

@can('update', $user)
  <div class="card border-0 shadow-sm mb-4">
    <div class="card-body d-flex justify-content-between align-items-center flex-wrap bg-gradient-warning text-white rounded-top p-4">
      <div>
        <h2 class="h4 font-weight-bold mb-1">
          <i class="fas fa-user-edit mr-2"></i> Editar usuario
        </h2>
        <p class="mb-0 small text-light">Modifique los datos del usuario {{ $user->name }}.</p>
      </div>
      <a href="{{ route('user.index') }}" class="btn btn-light btn-sm shadow-sm mt-3 mt-md-0">
        <i class="fas fa-arrow-left mr-1"></i> Volver a la lista
      </a>
    </div>
  </div>

  <div class="card border-0 shadow-sm">
    <div class="card-header bg-white">
      <h6 class="m-0 font-weight-bold text-warning">
        <i class="fas fa-id-card mr-1"></i> Información del usuario
      </h6>
    </div>
    <div class="card-body">
      @yield('user-form')
    </div>
  </div>
@else
  <div class="alert alert-danger">No autorizado.</div>
@endcan
@endsection
