@extends('layouts.sbadmin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/pets/petList.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('libs/datatables/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')

@if(session('message'))
  <x-alert type="success">{{ session('message') }}</x-alert>
@endif

<div class="pet-list card-shadow mb-4">
  <div class="card-header py-3 d-flex align-items-center justify-content-between">
    <h3 class="m-0 font-weight-bold text-primary d-flex align-items-center">
      <i class="fas fa-paw mr-2"></i> Lista de mascotas
    </h3>
  </div>

  <div class="card-body">
    {{-- FILTROS RÁPIDOS --}}
    <div class="row mb-3">
      <div class="col-md-3">
        <label class="small font-weight-bold">Especie</label>
        <select id="filterEspecie" class="form-control form-control-sm">
          <option value="">Todas</option>
          @foreach($species as $specie)
            <option value="{{ $specie->nombre }}">{{ $specie->nombre }}</option>
          @endforeach
        </select>
      </div>
      <div class="col-md-2">
        <label class="small font-weight-bold">Sexo</label>
        <select id="filterSexo" class="form-control form-control-sm">
          <option value="">Todos</option>
          <option value="M">Macho</option>
          <option value="H">Hembra</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="small font-weight-bold">Vacunas</label>
        <select id="filterVacunas" class="form-control form-control-sm">
          <option value="">Todas</option>
          <option value="Al día">Al día</option>
          <option value="Pendiente">Pendiente</option>
        </select>
      </div>
      <div class="col-md-2">
        <label class="small font-weight-bold">Esterilizado</label>
        <select id="filterEsterilizado" class="form-control form-control-sm">
          <option value="">Todos</option>
          <option value="fa-cut">Sí</option>
          <option value="">No</option>
        </select>
      </div>
      <div class="col-md-3">
        <label class="small font-weight-bold">Estado</label>
        <select id="filterEstado" class="form-control form-control-sm">
          <option value="">Todos</option>
          <option value="Activo">Activo</option>
          <option value="Inactivo">Inactivo</option>
          <option value="Adoptado">Adoptado</option>
        </select>
      </div>
    </div>

    <div class="table-responsive">
      <table id="table" class="table table-striped table-bordered" style="width:100%">
        <thead>
          <tr>
            <th>ID</th>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Raza</th>
            <th>Color</th>
            <th>Especie</th>
            <th>Edad</th>
            <th>Peso</th>
            <th>Nacimiento</th>
            <th>Vacunas</th>
            <th>Info ML</th>
            <th>Alergias</th>
            <th>Sexo</th>
            <th>Dueño</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($pets as $pet)
          <tr>
            <td>{{ $pet->id }}</td>
<td class="text-center">
@php
    $defaultImage = asset('img/PetAvatarDefault.png');
    if ($pet->foto) {
        // Si la ruta ya incluye 'storage', la usamos directamente
        if (strpos($pet->foto, 'storage/') !== false) {
            $imagePath = asset($pet->foto);
        } 
        // Si es una ruta relativa a uploads
        else {
            $imagePath = asset('storage/uploads/' . basename($pet->foto));
        }
    } else {
        $imagePath = $defaultImage;
    }
@endphp
<img src="{{ $imagePath }}" 
     class="pet-avatar" 
     alt="{{ $pet->nombre }}"
     onerror="this.onerror=null; this.src='{{ $defaultImage }}'">
</td>
            <td class="text-nowrap">
              <a class="btn btn-light btn-sm" href="{{ route('pet.show',$pet) }}" title="Ver ficha" data-toggle="tooltip">
                <i class="fas fa-file-alt mr-1"></i>{{ $pet->nombre }}
              </a>
            </td>

            <td>{{ $pet->raza }}</td>
            <td>{{ $pet->color }}</td>
            <td>{{ $pet->specie->nombre ?? '—' }}</td>
            <td>{{ $pet->edad ?? '—' }}</td>
            <td>{{ $pet->peso_actual ? number_format($pet->peso_actual, 2) . ' kg' : '—' }}</td>
            <td>{{ $pet->nacimiento ? \Carbon\Carbon::parse($pet->nacimiento)->format('d/m/Y') : '—' }}</td>
            <td>
              @if($pet->vacunas_al_dia)
                <span class="badge badge-success">Al día</span>
              @else
                <span class="badge badge-warning">Pendiente</span>
              @endif
            </td>
            
            {{-- ML FIELDS: Microchip y Esterilizado --}}
            <td class="text-center">
              @if($pet->microchip)
                <i class="fas fa-microchip text-info" title="Microchip: {{ $pet->microchip }}" data-toggle="tooltip"></i>
              @endif
              @if($pet->esterilizado)
                <i class="fas fa-cut text-success ml-1" title="Esterilizado" data-toggle="tooltip"></i>
              @endif
              @if(!$pet->microchip && !$pet->esterilizado)
                <span class="text-muted">—</span>
              @endif
            </td>
            
            <td>{{ $pet->alergias ?? '—' }}</td>

            <td class="text-center">
              @if($pet->sexo === 'M')
                <span class="badge badge-sexo-m px-2 py-1">M</span>
              @elseif($pet->sexo === 'H')
                <span class="badge badge-sexo-h px-2 py-1">H</span>
              @else
                <span class="badge badge-secondary px-2 py-1">{{ $pet->sexo }}</span>
              @endif
            </td>

            @if($pet->owner != null)
              <td class="text-nowrap">
                <i class="fas fa-user mr-1 text-muted"></i>{{ $pet->owner->nombre }}
              </td>
            @else
              <td>
                <span class="badge badge-adopt px-2 py-1">
                  <i class="fas fa-heart mr-1"></i>Disponible para adopción
                </span>
              </td>
            @endif

            <td>
              @if($pet->activo)
                <span class="badge badge-primary">Activo</span>
              @else
                <span class="badge badge-dark">Inactivo</span>
              @endif
            </td>

            <td class="text-center">
              <a class="btn btn-sm btn-info btn-icon-only" href="{{ route('pet.show', $pet) }}" title="Ver" data-toggle="tooltip">
                <i class="fas fa-eye"></i>
              </a>
              @can('update', $pet)
                <a class="btn btn-sm btn-warning btn-icon-only" href="{{ route('pet.edit', $pet) }}" title="Editar" data-toggle="tooltip">
                  <i class="fas fa-edit"></i>
                </a>
              @endcan
              @can('delete', $pet)
                <a class="btn btn-sm btn-danger btn-icon-only delete-pet-btn" href="#"
                   data-pet-id="{{ $pet->id }}"
                   data-pet-name="{{ $pet->nombre }}"
                   data-pet-route="{{ route('pet.destroy',$pet) }}"
                   title="Eliminar" data-tooltip-modal="true">
                  <i class="fas fa-trash"></i>
                </a>
              @endcan
            </td>
          </tr>
          @endforeach
        </tbody>
        <tfoot>
          <tr>
            <th>ID</th>
            <th>Foto</th>
            <th>Nombre</th>
            <th>Raza</th>
            <th>Color</th>
            <th>Especie</th>
            <th>Edad</th>
            <th>Peso</th>
            <th>Nacimiento</th>
            <th>Vacunas</th>
            <th>Info ML</th>
            <th>Alergias</th>
            <th>Sexo</th>
            <th>Dueño</th>
            <th>Estado</th>
            <th>Acciones</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

{{-- Modal Genérico de Eliminación --}}
<div class="modal fade" id="deletePetModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">¿Seguro que quieres eliminar a <span id="petName"></span>?</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Cerrar">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        <form id="deletePetForm" method="POST" action="">
          @csrf
          @method('DELETE')

          <label for="password-delete" class="form-label">Ingrese la contraseña de su usuario para confirmar</label>
          <input id="password-delete" class="form-control mb-2" type="password" name="password" required autocomplete="current-password" />

          @foreach ($errors->all() as $error)
            <p class="text-danger mb-0">{{ $error }}</p>
          @endforeach

          <div class="modal-footer px-0">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button class="btn btn-primary" type="submit">Confirmar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
  <script src="{{ asset('libs/datatables/jquery.dataTables.min.js') }}"></script>
  <script src="{{ asset('libs/datatables/dataTables.bootstrap4.min.js') }}"></script>
  <script src="{{ asset('js/pets/petList.js') }}"></script>
  <script src="{{ asset('js/pets/pet-delete-modal.js') }}"></script>
@endpush
