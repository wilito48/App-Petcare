@extends('layouts.sbadmin')
@section('page-title', 'Tratamientos')
@section('content')

@if(session('message'))
  <div class="alert alert-success shadow">{{ session('message') }}</div>
@endif

<div class="card shadow-lg mb-4">
  <div class="card-header bg-primary text-white py-3 d-flex justify-content-between align-items-center">
    <h3 class="m-0">
      <i class="fas fa-clipboard-list mr-2"></i>
      Lista de tratamientos
    </h3>
    @can('create', App\Models\Treatment::class)
      <a class="btn btn-success btn-icon-split shadow" href="{{ route('treatment.create') }}">
        <span class="icon"><i class="fas fa-plus"></i></span>
        <span class="text">Registrar tratamiento</span>
      </a>
    @endcan
  </div>
  <div class="card-body bg-light">
    <div class="table-responsive">
      <table id="table" class="table table-hover table-bordered" style="width:100%; border-radius:12px; overflow:hidden;">
        <thead class="thead-dark">
          <tr>
            <th>ID</th>
            <th>Nombre</th>
            <th>Dosis</th>
            <th>Caducidad</th>
            <th>Tipo</th>
            <th>Frecuencia</th>
            <th>Estado</th>
            <th>Descripción</th>
            <th>Responsable</th>
            <th>Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($treatments as $treatment)
          <tr>
            <td class="align-middle text-center">{{ $treatment->id }}</td>
            <td class="align-middle">
              <a class="btn btn-light btn-sm shadow-sm" href="{{ route('treatment.show',$treatment) }}">
                <i class="fas fa-eye"></i> {{ $treatment->nombre }}
              </a>
            </td>
            <td class="align-middle">{{ $treatment->dosis }} <small class="text-muted">ml/mg</small></td>
            <td class="align-middle"><i class="far fa-calendar"></i> {{ $treatment->fecha_caducidad }}</td>
            <td class="align-middle">
              <span class="badge badge-info px-2 py-1">{{ ucfirst($treatment->tipo) }}</span>
            </td>
            <td class="align-middle">{{ ucfirst($treatment->frecuencia) }}</td>
            <td class="align-middle">
              <span class="badge badge-pill badge-{{ $treatment->estado === 'activo' ? 'success' : ($treatment->estado === 'suspendido' ? 'warning' : 'secondary') }}">
                {{ ucfirst($treatment->estado) }}
              </span>
            </td>
            <td class="align-middle">
              <span class="text-muted" style="font-size: 0.97em;">
                {{ \Illuminate\Support\Str::limit($treatment->descripcion, 30) }}
              </span>
            </td>
            <td class="align-middle">
              @if($treatment->user)
                <i class="fas fa-user-md text-primary"></i> {{ $treatment->user->name }}
              @else
                <span class="text-muted">No registrado</span>
              @endif
            </td>
            <td class="align-middle text-center">
              @can('update', $treatment)
              <a title="Editar" class="btn btn-warning btn-circle shadow mx-1" href="{{ route('treatment.edit', $treatment) }}">
                <i class="fas fa-edit"></i>
              </a>
              @endcan

              @can('delete', $treatment)
              <a title="Eliminar" class="btn btn-danger btn-circle shadow mx-1 delete-treatment-btn" href="#"
                 data-treatment-id="{{$treatment->id}}"
                 data-treatment-name="{{$treatment->nombre}}"
                 data-treatment-route="{{ route('treatment.destroy',$treatment) }}">
                <i class="fas fa-trash"></i>
              </a>
              @endcan
            </td>
          </tr>
          @endforeach
        </tbody>
      </table>
    </div>
  </div>
</div>

{{-- Modal Genérico de Eliminación --}}
<div class="modal fade" id="deleteTreatmentModal" tabindex="-1" role="dialog" aria-hidden="true">
  <div class="modal-dialog" role="document">
    <div class="modal-content">
      <div class="modal-header">
        <h5 class="modal-title">¿Eliminar <span id="treatmentName"></span>?</h5>
        <button class="close" type="button" data-dismiss="modal" aria-label="Close">
          <span aria-hidden="true">×</span>
        </button>
      </div>
      <div class="modal-body">
        Ingrese su contraseña para confirmar:
        <form id="deleteTreatmentForm" method="POST" action="">
          @csrf
          @method('DELETE')
          <input id="password" class="form-control mb-2" type="password" name="password" required>
          <div class="modal-footer">
            <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
            <button class="btn btn-danger" type="submit">Confirmar</button>
          </div>
        </form>
      </div>
    </div>
  </div>
</div>

<script>
  $(document).on('click', '.delete-treatment-btn', function(e) {
    e.preventDefault();
    var name = $(this).data('treatment-name');
    var route = $(this).data('treatment-route');
    
    $('#treatmentName').text(name);
    $('#deleteTreatmentForm').attr('action', route);
    $('#deleteTreatmentModal').modal('show');
  });
</script>

@endsection
