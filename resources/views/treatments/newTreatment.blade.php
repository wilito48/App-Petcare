@extends('layouts.sbadmin')

@section('page-title', 'Registrar tratamiento')

@include('treatments.treatmentForm')

@section('content')

<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">
    <i class="fas fa-syringe text-primary me-2"></i>
    Registrar nuevo tratamiento
  </h1>
</div>

<p class="text-muted mb-3">
  Completa los campos del formulario para registrar un nuevo tratamiento. 
  Verifica que la información sea clara, precisa y actualizada antes de guardar.
</p>

<hr>

@can('create', App\Models\Treatment::class)
  @yield('treatment-form')
@else
  <div class="alert alert-danger">
    <i class="fas fa-lock me-1"></i>
    No tienes permisos para registrar tratamientos.
    Si crees que esto es un error, contacta al administrador del sistema.
  </div>
@endcan

@endsection
