@extends('layouts.sbadmin')
@section('page-title', 'Editar Adopción')
@section('content')

<div class="card shadow mb-4">
  <div class="card-header py-3">
    <h4 class="m-0 font-weight-bold text-primary">Editar solicitud de adopción</h4>
  </div>
  <div class="card-body">
    <form method="POST" action="{{ route('adoption.update', $adoption->id) }}">
      @csrf
      @method('PUT')
      @include('adoptions.partials.adoptionForm', ['adoption' => $adoption])
      <button type="submit" class="btn btn-primary">Guardar cambios</button>
      <a href="{{ route('adoption.index') }}" class="btn btn-secondary">Cancelar</a>
    </form>
  </div>
</div>
@endsection
