@extends('layouts.sbadmin')
@section('page-title', 'Usuarios')
@section('content')



<link rel="stylesheet" type="text/css" href="{{ asset('libs/datatables/dataTables.bootstrap4.min.css') }}">

@if(session('message'))
  <x-alert type="success">{{ session('message') }}</x-alert>
@endif

<div class="d-flex justify-content-between align-items-center mb-3">
  <h3 class="m-0 font-weight-bold text-primary">
    <i class="fas fa-users mr-2"></i> Usuarios
  </h3>

  @can('create', \App\Models\User::class)
    <a class="btn btn-primary btn-icon-split" href="{{ route('user.create') }}">
      <span class="icon"><i class="fas fa-user-plus"></i></span>
      <span class="text">Registrar nuevo usuario</span>
    </a>
  @endcan
</div>

<div class="card shadow-sm mb-4">
  <div class="card-body">
    <div class="table-responsive">
      <table id="table" class="table table-hover align-middle" style="width:100%">
        <thead class="thead-light">
          <tr>
            <th style="width:64px">#</th>
            <th>Usuario</th>
            <th>Correo</th>
            <th>Rol(es)</th>
            <th class="text-center" style="width:100px">Acciones</th>
          </tr>
        </thead>
        <tbody>
          @foreach ($users as $user)
            @auth
              @if ($user->id !== Auth::id())
                @php
                  // Avatar y verificación
                  $avatar = method_exists($user, 'getProfilePhotoUrlAttribute')
                    ? $user->profile_photo_url
                    : ( $user->profile_photo_path ? asset('storage/'.$user->profile_photo_path) : 'https://ui-avatars.com/api/?name='.urlencode($user->name) );

                  $verified = !is_null($user->email_verified_at);

                  // Roles (Spatie) o fallback
                  $roleNames = method_exists($user, 'getRoleNames') ? $user->getRoleNames() : collect();
                  $rolesText = $roleNames->count()
                      ? $roleNames->join(', ')
                      : ($user->admin ? 'admin' : 'empleado');
                @endphp
                <tr>
                  <!-- ID como chip -->
                  <td>
                    <span class="badge badge-pill badge-secondary px-3 py-2">{{ $user->id }}</span>
                  </td>

                  <!-- Usuario: avatar + nombre + estado -->
                  <td>
                    <div class="d-flex align-items-center">
                      <img src="{{ $avatar }}" alt="avatar"
                           class="rounded-circle mr-3 border"
                           width="42" height="42" style="object-fit:cover;">
                      <div>
                        <div class="font-weight-bold text-dark mb-0">
                          {{ $user->name }}
                          @if($verified)
                            <span class="ml-1 text-success" title="Correo verificado">
                              <i class="fas fa-check-circle"></i>
                            </span>
                          @else
                            <span class="ml-1 text-danger" title="Correo no verificado">
                              <i class="fas fa-exclamation-circle"></i>
                            </span>
                          @endif
                        </div>
                        <small class="text-muted">
                          Registrado: {{ optional($user->created_at)->format('Y-m-d') ?? '—' }}
                        </small>
                      </div>
                    </div>
                  </td>

                  <!-- Correo -->
                  <td>
                    <a href="mailto:{{ $user->email }}">{{ $user->email }}</a>
                    @if(!$verified)
                      <span class="badge badge-light border text-muted ml-1">No verificado</span>
                    @endif
                  </td>

                  <!-- Roles como badges -->
                  <td>
                    @if($roleNames->count())
                      @foreach($roleNames as $role)
                        <span class="badge badge-info mr-1 mb-1">
                          <i class="fas fa-id-badge mr-1"></i>{{ $role }}
                        </span>
                      @endforeach
                    @else
                      <span class="badge badge-secondary">
                        <i class="fas fa-user mr-1"></i>{{ $user->admin ? 'admin' : 'empleado' }}
                      </span>
                    @endif
                  </td>

                  <!-- Acciones en dropdown -->
                  <td class="text-center">
                    <div class="dropdown">
                      <button class="btn btn-sm btn-outline-secondary dropdown-toggle" type="button" id="actions{{ $user->id }}" data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                        <i class="fas fa-ellipsis-v"></i>
                      </button>
                      <div class="dropdown-menu dropdown-menu-right" aria-labelledby="actions{{ $user->id }}">
                        @can('update', $user)
                          <a class="dropdown-item" href="{{ route('user.edit', $user) }}">
                            <i class="fas fa-edit text-warning mr-2"></i> Editar
                          </a>
                        @endcan

                        @can('delete', $user)
                          <button class="dropdown-item text-danger" data-toggle="modal" data-target="#deleteUserModal{{ $user->id }}">
                            <i class="fas fa-trash mr-2"></i> Eliminar
                          </button>
                        @endcan
                      </div>
                    </div>

                    @can('delete', $user)
                      <!-- Modal Eliminar -->
                      <div class="modal fade" id="deleteUserModal{{ $user->id }}" tabindex="-1" role="dialog" aria-hidden="true">
                        <div class="modal-dialog modal-dialog-centered" role="document">
                          <div class="modal-content">
                            <div class="modal-header border-0">
                              <h5 class="modal-title">
                                <i class="fas fa-exclamation-triangle text-danger mr-2"></i>
                                Confirmar eliminación
                              </h5>
                              <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                                <span aria-hidden="true">&times;</span>
                              </button>
                            </div>
                            <div class="modal-body">
                              ¿Seguro que deseas eliminar a <strong>{{ $user->name }}</strong>? Esta acción no se puede deshacer.
                            </div>
                            <div class="modal-footer">
                              <button class="btn btn-light" type="button" data-dismiss="modal">Cancelar</button>
                              <form method="POST" action="{{ route('user.destroy', $user) }}" class="m-0 p-0">
                                @csrf
                                @method('DELETE')
                                <button class="btn btn-danger" type="submit">
                                  <i class="fas fa-trash mr-1"></i> Eliminar
                                </button>
                              </form>
                            </div>
                          </div>
                        </div>
                      </div>
                    @endcan
                  </td>
                </tr>
              @endif
            @endauth
          @endforeach
        </tbody>
        <tfoot class="thead-light">
          <tr>
            <th>#</th>
            <th>Usuario</th>
            <th>Correo</th>
            <th>Rol(es)</th>
            <th class="text-center">Acciones</th>
          </tr>
        </tfoot>
      </table>
    </div>
  </div>
</div>

@endsection
