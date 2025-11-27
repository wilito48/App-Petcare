@extends('layouts.sbadmin')
@section('page-title', 'Mascotas en adopción')
@push('styles')
<style>
    /* Estilos base para la tarjeta */
    .pet-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden; /* Para contener el zoom de la imagen */
        border: none;
    }
    .pet-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }

    /* Imagen de la tarjeta */
    .pet-card-img {
        height: 250px; /* Móvil por defecto */
        object-fit: cover;
        width: 100%;
        transition: transform 0.5s ease;
    }
    .pet-card:hover .pet-card-img {
        transform: scale(1.05); /* Zoom suave al pasar el mouse */
    }

    /* Imagen del modal */
    .modal-pet-img {
        max-height: 400px;
        object-fit: contain;
        width: auto;
        max-width: 100%;
    }

    /* Ajustes para Desktop (lg y superior) */
    @media (min-width: 992px) {
        .pet-card-img {
            height: 350px; /* Más alta en desktop */
        }
        .modal-pet-img {
            max-height: 450px; /* Ajustado para no ser tan invasivo */
        }
        .modal-lg {
            max-width: 900px; /* Modal más ancho */
        }
    }
</style>
@endpush

@section('content')

<div class="container-fluid px-3">
    <div class="row mb-4">
        <div class="col">
            <div class="d-flex align-items-center">
    <i class="fas fa-paw fa-2x text-primary mr-3"></i>
    <div>
        <h2 class="font-weight-bold text-dark mb-0">Encuentra a tu compañero ideal</h2>
        <p class="text-muted mb-0">Descubre a nuestras adorables mascotas que buscan un hogar lleno de amor</p>
    </div>
</div>
        </div>
    </div>

    {{-- Mensajes de éxito o error --}}
    @if(session('message'))
        <div class="alert alert-success">{{ session('message') }}</div>
    @endif
    @if($errors->any())
        <div class="alert alert-danger">
            <ul class="mb-0">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <form method="GET" action="{{ route('adoption.public') }}" class="row align-items-end mb-4">
    <div class="col-md-4 mb-2">
        <label>Buscar por nombre</label>
        <input type="text" name="search" value="{{ request('search') }}" class="form-control" placeholder="Nombre de mascota">
    </div>
    <div class="col-md-4 mb-2">
        <label>Filtrar por especie</label>
        <select name="specie_id" class="form-control">
            <option value="">-- Todas --</option>
            @foreach($species as $specie)
                <option value="{{ $specie->id }}" @if(request('specie_id') == $specie->id) selected @endif>
                    {{ $specie->nombre }}
                </option>
            @endforeach
        </select>
    </div>
    <div class="col-md-3 mb-2">
        <label>Filtrar por raza</label>
        <input type="text" name="raza" value="{{ request('raza') }}" class="form-control" placeholder="Raza">
    </div>
    <div class="col-md-1 mb-2">
        <button class="btn btn-primary w-100">Filtrar</button>
    </div>
</form>


    <div class="row">
        @forelse ($pets as $pet)
            <div class="col-lg-4 col-md-6 col-sm-12 mb-4">
                <div class="card shadow h-100 text-center pet-card">
                    <div style="overflow: hidden;"> {{-- Contenedor extra para el zoom --}}
                        <img src="{{ $pet->foto === 'img/PetAvatarDefault.png'
                            ? asset('img/PetAvatarDefault.png')
                            : asset('storage/' . $pet->foto) }}"
                            alt="Foto de {{ $pet->nombre }}"
                            class="card-img-top border-bottom pet-card-img">
                    </div>

                    <div class="card-body pb-1">
                        <h4 class="card-title mb-1">{{ $pet->nombre }}</h4>
                        <div class="mb-1 text-secondary small">
                            <span>{{ $pet->raza ?? 'Sin raza' }}</span> |
                            <span>{{ $pet->color ?? '—' }}</span>
                        </div>
<div class="mb-1">
  <span class="badge badge-info">{{ $pet->specie->nombre ?? 'Especie' }}</span>

  @if($pet->sexo === 'H')
    <span class="badge ml-1" style="background: linear-gradient(135deg, #ff6aa2, #ff89b7); color: white;">
      <i class="fas fa-venus"></i> Hembra
    </span>
  @elseif($pet->sexo === 'M')
    <span class="badge ml-1" style="background: linear-gradient(135deg, #0d6efd, #3b8cff); color: white;">
      <i class="fas fa-mars"></i> Macho
    </span>
  @else
    <span class="badge badge-light text-muted">{{ ucfirst($pet->sexo) }}</span>
  @endif
</div>


@if($pet->edad)
  @if($pet->sexo === 'H')
    <span class="badge ml-1" style="background: linear-gradient(135deg, #ff6aa2, #ff89b7); color: white;">
      <i class="fas fa-birthday-cake"></i> {{ $pet->edad }}
    </span>
  @else
    <span class="badge badge-primary ml-1">
      <i class="fas fa-birthday-cake"></i> {{ $pet->edad }}
    </span>
  @endif
@endif



                    </div>
                    <div class="card-footer bg-transparent pb-3 pt-2 border-0">

                        <a href="#" class="btn btn-outline-info btn-block mb-1"
                           data-toggle="modal" data-target="#modalPet{{ $pet->id }}">
                            <i class="fas fa-info-circle"></i> Más información
                        </a>
                        @auth
                            @if(Auth::user()->hasRole('client'))
<form action="{{ route('adoption.store') }}" method="POST" class="d-inline">
    @csrf
    <input type="hidden" name="pet_id" value="{{ $pet->id }}">
    <textarea name="notas" rows="2" class="form-control mb-2" placeholder="¿Quieres aclarar algo? Ej: Tengo niños pequeños, ¿es amigable? (Opcional)"></textarea>
    <button type="submit" class="btn btn-success btn-block"
            onclick="return confirm('¿Desea enviar una solicitud de adopción para {{ $pet->nombre }}?')"
            @if(!$pet->adoptable) disabled @endif>
        <i class="fas fa-heart"></i> Adoptar
    </button>
</form>

                            @else
                                <span class="text-muted small">
                                    <i class="fas fa-info-circle"></i> Solo clientes pueden adoptar.
                                </span>
                            @endif
                        @endauth
                        @guest
                            <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                                <i class="fas fa-sign-in-alt"></i> Iniciar sesión para adoptar
                            </a>
                        @endguest
                    </div>
                </div>

                <!-- Modal Detalles Mascota -->
                <div class="modal fade" id="modalPet{{ $pet->id }}" tabindex="-1" aria-labelledby="modalLabel{{ $pet->id }}" aria-hidden="true">
                    <div class="modal-dialog modal-dialog-centered modal-lg">
                        <div class="modal-content">
                            <div class="modal-header bg-primary text-white">
                                <h5 class="modal-title" id="modalLabel{{ $pet->id }}">
                                    <i class="fas fa-paw"></i> {{ $pet->nombre }} - Detalles
                                </h5>
                                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Cerrar">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <div class="modal-body text-left">
                                <div class="text-center mb-3 bg-light rounded p-2">
                                    <img src="{{ $pet->foto === 'img/PetAvatarDefault.png'
                                        ? asset('img/PetAvatarDefault.png')
                                        : asset('storage/' . $pet->foto) }}"
                                        class="img-fluid rounded shadow-sm modal-pet-img">
                                </div>
                                <p><b>Nombre:</b> {{ $pet->nombre }}</p>
                                <p><b>Raza:</b> {{ $pet->raza ?? '—' }}</p>
                                <p><b>Color:</b> {{ $pet->color ?? '—' }}</p>
                                <p><b>Especie:</b> {{ $pet->specie->nombre ?? '—' }}</p>
                                <p><b>Sexo:</b> {{ ucfirst($pet->sexo) ?? '—' }}</p>
                                <p><b>Edad:</b> {{ $pet->edad ?? '—' }}</p>
                                <p><b>Observaciones:</b> <span class="text-muted">{{ $pet->observaciones ?? 'Ninguna' }}</span></p>
                            </div>
                        </div>
                    </div>
                </div>
                <!-- Fin Modal -->
            </div>
        @empty
            <div class="col-12 text-center text-muted my-5">
                <i class="fas fa-paw fa-2x"></i>
                <p>No hay mascotas disponibles para adopción.</p>
            </div>
        @endforelse
    </div>
</div>
@endsection
