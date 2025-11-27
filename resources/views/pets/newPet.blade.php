@extends('layouts.sbadmin')
@section('page-title', 'Registrar mascota y dueño')
@include('pets.ownerForm')
@include('pets.petForm', ['owners' => $owners, 'species' => $species])

@section('content')

<div class="pet-page-header">
  <div class="pet-page-header-main">
    <div class="pet-page-header-icons">
      <span class="pet-page-header-icon">
        <img src="{{ asset('icons/pets/fa-paw.png') }}" alt="Mascota" style="width: 2.0em; height: 2.0em;" />
      </span>
      <span class="pet-page-header-icon">
        <img src="{{ asset('icons/owner/fa-user-shield.png') }}" alt="Dueño" style="width: 1.5em; height: 1.5em;" />
      </span>
    </div>
    <div class="pet-page-header-titles">
      <div class="pet-page-header-title">
        Registrar mascota
        <span class="slash">/</span>
        dueño
      </div>
      <div class="pet-page-header-subtitle">
        Completa los datos de dueño y mascota para seguimiento veterinario óptimo y personalizado.
      </div>
    </div>
  </div>
</div>
<hr class="soft-divider" />

@if(session('message'))
  <x-alert type="success">{{ session('message') }}</x-alert>
@endif

@unless(auth()->user()->hasRole('client'))
  @yield('owner-form')
  <hr class="soft-divider">
@endunless

@yield('pet-form')

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets/new-pet.css') }}">
@endpush
