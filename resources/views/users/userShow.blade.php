@extends('layouts.sbadmin')

@section('page-title', 'Perfil de Solicitante')

@section('content')
<div class="container-fluid">

    <!-- Page Heading -->
    <div class="d-sm-flex align-items-center justify-content-between mb-4">
        <h1 class="h3 mb-0 text-gray-800">
            <i class="fas fa-user-circle fa-fw"></i> Perfil de Solicitante
        </h1>
        <a href="{{ url()->previous() }}" class="btn btn-secondary btn-sm shadow-sm">
            <i class="fas fa-arrow-left fa-sm text-white-50"></i> Volver
        </a>
    </div>

    <div class="row">

        <!-- Left Column: Profile Card -->
        <div class="col-xl-4 col-lg-5">
            <div class="card shadow mb-4">
                <div class="card-body text-center">
                    <!-- Avatar -->
                    <img class="img-profile rounded-circle mb-3" 
                         src="https://ui-avatars.com/api/?name={{ urlencode($user->name) }}&background=4e73df&color=ffffff&size=128" 
                         style="width: 128px; height: 128px; border: 4px solid #f8f9fc;">
                    
                    <h4 class="font-weight-bold text-dark mb-1">{{ $user->name }}</h4>
                    <div class="mb-3">
                        @if($user->hasRole('admin'))
                            <span class="badge badge-danger px-3 py-2"><i class="fas fa-crown"></i> Administrador</span>
                        @elseif($user->hasRole('vet'))
                            <span class="badge badge-info px-3 py-2"><i class="fas fa-user-md"></i> Veterinario</span>
                        @elseif($user->hasRole('client'))
                            <span class="badge badge-success px-3 py-2"><i class="fas fa-user"></i> Solicitante</span>
                        @else
                            <span class="badge badge-secondary px-3 py-2">Sin Rol</span>
                        @endif
                    </div>
                    
                    <p class="text-muted mb-4">{{ $user->email }}</p>

                    @if($user->hasRole('client') && $user->owner)
                    <div class="row text-center border-top pt-3">
                        <div class="col-6 border-right">
                            <h5 class="font-weight-bold text-primary mb-0">{{ $user->owner->pets->count() }}</h5>
                            <small class="text-uppercase text-muted font-weight-bold">Mascotas</small>
                        </div>
                        <div class="col-6">
                            <h5 class="font-weight-bold text-danger mb-0">{{ $user->owner->adoptions->count() }}</h5>
                            <small class="text-uppercase text-muted font-weight-bold">Solicitudes</small>
                        </div>
                    </div>
                    @endif
                </div>
            </div>

            <!-- Actions -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Acciones Rápidas</h6>
                </div>
                <div class="card-body">
                    <a href="{{ route('user.edit', $user) }}" class="btn btn-primary btn-block">
                        <i class="fas fa-edit"></i> Editar Perfil
                    </a>
                    @if($user->hasRole('client') && $user->owner)
                        <a href="{{ route('pet.index') }}" class="btn btn-info btn-block">
                            <i class="fas fa-paw"></i> Ver Mascotas
                        </a>
                    @endif
                </div>
            </div>
        </div>

        <!-- Right Column: Details -->
        <div class="col-xl-8 col-lg-7">
            
            <!-- Personal Information -->
            <div class="card shadow mb-4">
                <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
                    <h6 class="m-0 font-weight-bold text-primary">Información Personal</h6>
                </div>
                <div class="card-body">
                    @if($user->hasRole('client') && $user->owner)
                        <div class="row mb-4">
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">DNI</label>
                                <div class="h5 font-weight-bold text-gray-800">{{ $user->owner->dni ?: '—' }}</div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">Edad</label>
                                <div class="h5 font-weight-bold text-gray-800">
                                    {{ $user->owner->edad ? $user->owner->edad . ' años' : '—' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">Sexo</label>
                                <div class="h5 font-weight-bold text-gray-800">
                                    @if($user->owner->sexo === 'M') Macho
                                    @elseif($user->owner->sexo === 'H') Hembra
                                    @else {{ $user->owner->sexo ?: '—' }}
                                    @endif
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">Estado Civil</label>
                                <div class="h5 font-weight-bold text-gray-800">{{ $user->owner->estado_civil ?: '—' }}</div>
                            </div>
                        </div>
                        
                        <hr>
                        
                        <div class="row mt-4">
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">Teléfono</label>
                                <div class="h5 font-weight-bold text-gray-800">
                                    <i class="fas fa-phone fa-sm fa-fw text-gray-400 mr-2"></i>
                                    {{ $user->owner->telefono ?: 'No especificado' }}
                                </div>
                            </div>
                            <div class="col-md-6 mb-3">
                                <label class="small text-muted text-uppercase font-weight-bold">Dirección</label>
                                <div class="h5 font-weight-bold text-gray-800">
                                    <i class="fas fa-map-marker-alt fa-sm fa-fw text-gray-400 mr-2"></i>
                                    {{ $user->owner->direccion ?: 'No especificada' }}
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-5">
                            <p class="text-muted">Este usuario no tiene perfil de solicitante asociado.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Adoption History -->
            @if($user->hasRole('client') && $user->owner)
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Historial de Solicitudes</h6>
                </div>
                <div class="card-body p-0">
                    @if($user->owner->adoptions->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover mb-0">
                                <thead class="bg-light">
                                    <tr>
                                        <th class="border-0">Mascota</th>
                                        <th class="border-0">Fecha</th>
                                        <th class="border-0">Estado</th>
                                        <th class="border-0 text-right">Acción</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($user->owner->adoptions as $adoption)
                                    <tr>
                                        <td class="align-middle">
                                            <div class="d-flex align-items-center">
                                                <div class="bg-primary text-white rounded-circle mr-2 d-flex align-items-center justify-content-center" style="width: 30px; height: 30px;">
                                                    <i class="fas fa-paw fa-xs"></i>
                                                </div>
                                                <span class="font-weight-bold">{{ $adoption->pet->nombre ?? 'Eliminada' }}</span>
                                            </div>
                                        </td>
                                        <td class="align-middle">{{ \Carbon\Carbon::parse($adoption->fecha_solicitud)->format('d/m/Y') }}</td>
                                        <td class="align-middle">
                                            @if($adoption->estado == 'pendiente')
                                                <span class="badge badge-warning">Pendiente</span>
                                            @elseif($adoption->estado == 'aprobada')
                                                <span class="badge badge-success">Aprobada</span>
                                            @elseif($adoption->estado == 'rechazada')
                                                <span class="badge badge-danger">Rechazada</span>
                                            @endif
                                        </td>
                                        <td class="align-middle text-right">
                                            <a href="{{ route('panel.adoption.show', $adoption->id) }}" class="btn btn-light btn-sm">
                                                Ver <i class="fas fa-chevron-right fa-xs ml-1"></i>
                                            </a>
                                        </td>
                                    </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No hay solicitudes registradas.</p>
                        </div>
                    @endif
                </div>
            </div>

            <!-- Current Pets -->
            <div class="card shadow mb-4">
                <div class="card-header py-3">
                    <h6 class="m-0 font-weight-bold text-primary">Mascotas Actuales</h6>
                </div>
                <div class="card-body">
                    @if($user->owner->pets->count() > 0)
                        <div class="row">
                            @foreach($user->owner->pets as $pet)
                            <div class="col-lg-6 mb-3">
                                <div class="card border-left-success h-100 py-2">
                                    <div class="card-body">
                                        <div class="row no-gutters align-items-center">
                                            <div class="col mr-2">
                                                <div class="text-xs font-weight-bold text-success text-uppercase mb-1">
                                                    {{ $pet->specie->nombre ?? 'Mascota' }}
                                                </div>
                                                <div class="h5 mb-0 font-weight-bold text-gray-800">{{ $pet->nombre }}</div>
                                                <div class="text-xs text-muted mt-1">{{ $pet->raza }}</div>
                                            </div>
                                            <div class="col-auto">
                                                @php
                                                    $petPhoto = ($pet->foto) 
                                                        ? asset('storage/' . $pet->foto) 
                                                        : 'https://ui-avatars.com/api/?name=' . urlencode($pet->nombre) . '&background=random';
                                                @endphp
                                                <img src="{{ $petPhoto }}" class="rounded-circle" width="50" height="50" style="object-fit: cover;">
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            </div>
                            @endforeach
                        </div>
                    @else
                        <div class="text-center py-4">
                            <p class="text-muted mb-0">No tiene mascotas registradas.</p>
                        </div>
                    @endif
                </div>
            </div>
            @endif

        </div>
    </div>
</div>
@endsection
