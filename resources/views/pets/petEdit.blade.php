@extends('layouts.sbadmin')

{{-- Partials con sus variables --}}
@include('pets.ownerForm', ['owner' => $owner, 'pet' => $pet])
@include('pets.petForm', ['owners' => $owners, 'species' => $species, 'pet' => $pet])

@push('styles')
  <link rel="stylesheet" href="{{ asset('css/pets/petEdit.css') }}">
@endpush

@section('content')
  <div class="pet-edit">
    <div class="d-sm-flex align-items-center justify-content-between mb-3 page-header">
      <h1 class="h3 page-title">
        <span class="icon"><i class="fas fa-edit"></i></span>
        Editando el registro de {{ $pet->nombre }}
      </h1>
    </div>

    <hr class="soft-divider">

    @if(session('message'))
      <x-alert type="success">{{ session('message') }}</x-alert>
    @endif

    {{-- Admin/Vet pueden editar al dueño; cliente no. --}}
    @unless(auth()->user()->hasRole('client'))
      @yield('owner-form')
      <hr class="soft-divider">
    @endunless

    @yield('pet-form')
  </div>
@endsection

@push('scripts')
  <script src="{{ asset('js/pets/petEdit.js') }}"></script>
@endpush
