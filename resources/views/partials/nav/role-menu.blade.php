
@auth
  {{-- VETERINARIO --}}
  @role('vet')
    <li class="nav-item">
      <a class="nav-link" href="{{ route('vet.dashboard') }}">Panel Veterinario</a>
    </li>
  @endrole

  {{-- CLIENTE --}}
  @role('client')
    <li class="nav-item">
      <a class="nav-link" href="{{ route('client.dashboard') }}">Mi Panel</a>
    </li>
  @endrole

  {{-- ADMIN --}}
  @role('admin')
    <li class="nav-item">
      <a class="nav-link" href="{{ route('user.index') }}">Usuarios</a>
    </li>
    <li class="nav-item">
      <a class="nav-link" href="{{ route('product.index') }}">Productos</a>
    </li>
  @endrole

  {{-- COMÚN A TODOS (si aplica) --}}
  <li class="nav-item">
    <a class="nav-link" href="{{ route('pet.index') }}">Mascotas</a>
  </li>
@endauth
