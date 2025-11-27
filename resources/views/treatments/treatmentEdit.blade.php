@extends('layouts.sbadmin')
@section('page-title', 'Editar Tratamiento')
@include('treatments.treatmentForm', ['treatment' => $treatment])

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">
    <i class="fas fa-syringe text-primary me-2"></i>
    Actualizando el tratamiento 
    <span class="text-primary fw-semibold">{{ $treatment->nombre }}</span>
  </h1>
</div>

<p class="text-muted mb-3">
  Revisa cuidadosamente los datos antes de guardar los cambios. 
  Asegúrate de que la dosis, la frecuencia y las observaciones sean precisas.
</p>

<hr>

@can('update', $treatment)
  @yield('treatment-form')
@else
  <div class="alert alert-danger">
    <i class="fas fa-lock me-1"></i>
    No tienes permisos para editar este tratamiento.
    Si consideras que se trata de un error, contacta al administrador del sistema.
  </div>
@endcan

@endsection
