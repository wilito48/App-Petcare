<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="utf-8">
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no">
    <meta name="description" content="">
    <meta name="author" content="">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    {{-- Configuración para JavaScript --}}
    <meta name="pusher-key" content="{{ config('broadcasting.connections.pusher.key') }}">
    <meta name="pusher-cluster" content="{{ config('broadcasting.connections.pusher.options.cluster') }}">
    @auth
        <meta name="user-role" content="{{ auth()->user()->getRoleNames()->first() }}">
        <meta name="user-id" content="{{ auth()->id() }}">
    @endauth
    
    <title>@yield('title', 'Petcare')</title>
    <link rel="icon" href="{{ $companyLogo ?? asset('img/logo-default/logo-default.jpg') }}" type="image/png">

    <!-- Custom fonts for this template-->
    <link href="{{ asset('libs/fontawesome/css/all.min.css') }}" rel="stylesheet" type="text/css">
    <link
        href="https://fonts.googleapis.com/css?family=Nunito:200,200i,300,300i,400,400i,600,600i,700,700i,800,800i,900,900i"
        rel="stylesheet">
    <!-- Custom styles for this template-->
    <link href="{{ asset('vendor/sbadmin/css/sb-admin-2.min.css') }}" rel="stylesheet">
    <link rel="stylesheet" type="text/css" href="{{ asset('libs/datatables/dataTables.bootstrap4.min.css') }}">
    <link rel="stylesheet" href="{{ asset('css/custom-sidebar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/layout-extras.css') }}">


    {{-- Slot para estilos por-vista --}}
    @stack('styles')

</head>

<body id="page-top" data-page-title="@yield('page-title', 'Dashboard')">
    <!-- Page Wrapper -->
    <div id="wrapper">

        <!-- Sidebar -->
<ul class="navbar-nav sidebar sidebar-dark accordion" id="accordionSidebar">

    {{-- Foto de perfil --}}
    @auth
        <div class="sidebar-profile d-flex flex-column align-items-center mt-4 mb-1">
            @if(Auth::user()->profile_photo_path)
                <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                     class="rounded-circle shadow"
                     width="64" height="64">
            @else
                <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=7F9CF5&background=EBF4FF"
                     class="rounded-circle shadow"
                     width="64" height="64">
            @endif
            <span class="mt-2 text-white font-weight-bold small">{{ Auth::user()->name }}</span>
        </div>
    @endauth


    <!-- Sidebar - Brand -->
    <a class="sidebar-brand d-flex align-items-center justify-content-center my-2" href="{{ url('/') }}">
        <div class="sidebar-brand-icon rotate-n-15">
            <i class="fas fa-paw"></i>
        </div>
        <div class="sidebar-brand-text mx-3">Petcare</div>
    </a>

    <hr class="sidebar-divider my-2">

    {{-- DASHBOARD por rol --}}
    @role('admin')
        <div class="sidebar-heading mt-2 mb-2">Panel</div>
        <li class="nav-item mb-2">
<a class="nav-link" href="{{ route('admin.dashboard') }}">
    <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
</a>

        </li>
        <hr class="sidebar-divider my-1">
    @endrole
    @role('vet')
        <div class="sidebar-heading mt-2 mb-2">Panel</div>
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('vet.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> <span>Dashboard</span>
            </a>
        </li>
        <hr class="sidebar-divider my-1">
    @endrole
    @role('client')
        <div class="sidebar-heading mt-3 mb-2">Mi cuenta</div>
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('client.dashboard') }}">
                <i class="fas fa-tachometer-alt"></i> <span>Inicio</span>
            </a>
        </li>
        
        {{-- Tienda y Pedidos --}}
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('shop.index') }}">
                <i class="fas fa-shopping-bag"></i> <span>Tienda</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('cart.index') }}">
                <i class="fas fa-shopping-cart"></i> <span>Carrito</span>
            </a>
        </li>
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('orders.index') }}">
                <i class="fas fa-receipt"></i> <span>Mis Pedidos</span>
            </a>
        </li>
        
        <hr class="sidebar-divider my-1">
    @endrole

<li class="nav-item mb-2">
    <a class="nav-link" href="{{ route('adoption.public') }}">
        <i class="fas fa-paw fa-fw fa-sm"></i>
        <span>Catálogo de</span><br>
        <span class="menu-indent">Adopciones</span>
    </a>
</li>
<hr class="sidebar-divider my-2">


    {{-- ADMIN --}}
    @role('admin')
        <div class="sidebar-heading mt-3 mb-2">Administración</div>
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('user.index') }}">
                <i class="fas fa-users"></i> <span>Usuarios</span>
            </a>
        </li>


        <li class="nav-item mb-2">
    <a class="nav-link" href="{{ route('admin.company.settings') }}">
        <i class="fas fa-building fa-fw fa-sm"></i>
        <span>Empresa</span>
    </a>
</li>

        {{-- Gestión de Pedidos --}}
        <li class="nav-item mb-2">
            <a class="nav-link" href="{{ route('admin.orders.index') }}">
                <i class="fas fa-box"></i> <span>Pedidos Online</span>
            </a>
        </li>

        <hr class="sidebar-divider my-2">
        <div class="sidebar-heading mt-3 mb-2">Inventario</div>
        <li class="nav-item mb-2">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseProducts">
                <i class="fas fa-cart-plus"></i> <span>Productos</span>
            </a>
            <div id="collapseProducts" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('product.create') }}">Registrar producto</a>
                    <a class="collapse-item" href="{{ route('product.index') }}">Listar productos</a>
                </div>
            </div>
        </li>
        <hr class="sidebar-divider my-2">
        <div class="sidebar-heading mt-3 mb-2">Ventas</div>
        <li class="nav-item mb-3">
            <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseSales">
                <i class="fas fa-cash-register"></i> <span>Ventas</span>
            </a>
            <div id="collapseSales" class="collapse" data-parent="#accordionSidebar">
                <div class="bg-white py-2 collapse-inner rounded">
                    <a class="collapse-item" href="{{ route('sale.create') }}">Nueva venta</a>
                    <a class="collapse-item" href="{{ route('sale.index') }}">Historial</a>
                </div>
            </div>
        </li>
        <hr class="sidebar-divider my-2">
    @endrole

{{-- PROVEEDORES (Solo Admin y Vet) --}}
@role('admin|vet')
<li class="nav-item mb-2 {{ Request::is('proveedor*') ? 'active' : '' }}">
    <a class="nav-link collapsed"
       href="#"
       data-toggle="collapse"
       data-target="#collapseProveedores"
       aria-expanded="{{ Request::is('proveedor*') ? 'true' : 'false' }}"
       aria-controls="collapseProveedores">
        <i class="fas fa-truck"></i> <span>Proveedores</span>
    </a>

    <div id="collapseProveedores"
         class="collapse {{ Request::is('proveedor*') ? 'show' : '' }}"
         data-parent="#accordionSidebar">
        <div class="bg-white py-2 collapse-inner rounded">

            {{-- Ver listado: admin + vet --}}
            <a class="collapse-item {{ Request::is('proveedor') ? 'active' : '' }}"
               href="{{ route('proveedor.index') }}">
                Listar proveedores
            </a>

            {{-- Crear: solo admin (controlado por policy) --}}
            @can('create', \App\Models\Proveedor::class)
                <a class="collapse-item {{ Request::is('proveedor/create') ? 'active' : '' }}"
                   href="{{ route('proveedor.create') }}">
                    Registrar proveedor
                </a>
            @endcan

        </div>
    </div>
</li>
@endrole


{{-- VETERINARIO + ADMIN --}}
@role('admin|vet')
    <div class="sidebar-heading mt-3 mb-2">Gestión Médica</div>

    <li class="nav-item mb-2">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapsePets">
            <i class="fas fa-dog"></i> <span>Mascotas</span>
        </a>
        <div id="collapsePets" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                @can('create', App\Models\Pet::class)
                    <a class="collapse-item" href="{{ route('pet.create') }}">Agregar mascota</a>
                @endcan
                <a class="collapse-item" href="{{ route('pet.index') }}">Listar mascotas</a>
            </div>
        </div>
    </li>

    <li class="nav-item mb-3">
        <a class="nav-link collapsed" href="#" data-toggle="collapse" data-target="#collapseTreatments">
            <i class="fas fa-stethoscope"></i> <span>Tratamientos</span>
        </a>
        <div id="collapseTreatments" class="collapse" data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item" href="{{ route('treatment.create') }}">Registrar tratamiento</a>
                <a class="collapse-item" href="{{ route('treatment.index') }}">Listar tratamientos</a>
            </div>
        </div>
    </li>

    {{-- Citas (Admin y Vet) --}}
    <li class="nav-item mb-2 {{ Request::is('appointments*') ? 'active' : '' }}">
        <a class="nav-link collapsed"
           href="#"
           data-toggle="collapse"
           data-target="#collapseAppointments"
           aria-expanded="{{ Request::is('appointments*') ? 'true' : 'false' }}"
           aria-controls="collapseAppointments">
            <i class="fas fa-calendar-check"></i> <span>Citas</span>
        </a>
        <div id="collapseAppointments"
             class="collapse {{ Request::is('appointments*') ? 'show' : '' }}"
             data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ Request::is('appointments') ? 'active' : '' }}"
                   href="{{ route('appointments.index') }}">Listado</a>
                <a class="collapse-item {{ Request::is('appointments/calendar') ? 'active' : '' }}"
                   href="{{ route('appointments.calendar') }}">Agenda</a>
                <a class="collapse-item"
                   href="{{ route('appointments.create') }}">
                   Nueva cita
                </a>
            </div>
        </div>
    </li>

    <div class="sidebar-heading mt-3 mb-2">Reportes</div>
    <li class="nav-item mb-2">
        <a class="nav-link" href="{{ route('reports.index') }}">
            <i class="fas fa-chart-line"></i>
            <span>Reportes</span>
        </a>
    </li>
    <hr class="sidebar-divider my-2">

    <div class="sidebar-heading mt-3 mb-2">Adopciones</div>
    <li class="nav-item mb-3">
        <a class="nav-link" href="{{ route('adoption.index') }}">
            <i class="fas fa-hand-holding-heart fa-fw fa-sm"></i>
            <span>Solicitudes de</span><br>
            <span class="menu-indent">Adopción</span>
        </a>
    </li>
    <hr class="sidebar-divider my-2">
@endrole


{{-- CLIENTE --}}
@role('client')
    <div class="sidebar-heading">Salud</div>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('pet.index') }}">
            <i class="fas fa-dog fa-fw"></i>
            <span>Mis Mascotas</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('client.treatments') }}">
            <i class="fas fa-stethoscope fa-fw"></i>
            <span>Tratamientos</span>
        </a>
    </li>

    <li class="nav-item">
        <a class="nav-link" href="{{ route('client.vaccinations') }}">
            <i class="fas fa-syringe fa-fw"></i>
            <span>Vacunación</span>
        </a>
    </li>

    {{-- Mis Citas (Cliente) --}}
    <li class="nav-item {{ Request::is('appointments*') ? 'active' : '' }}">
        <a class="nav-link collapsed"
           href="#"
           data-toggle="collapse"
           data-target="#collapseMyAppointments"
           aria-expanded="{{ Request::is('appointments*') ? 'true' : 'false' }}"
           aria-controls="collapseMyAppointments">
            <i class="fas fa-calendar-check fa-fw"></i> <span>Mis Citas</span>
        </a>
        <div id="collapseMyAppointments"
             class="collapse {{ Request::is('appointments*') ? 'show' : '' }}"
             data-parent="#accordionSidebar">
            <div class="bg-white py-2 collapse-inner rounded">
                <a class="collapse-item {{ Request::is('appointments') ? 'active' : '' }}"
                   href="{{ route('appointments.index') }}">Historial</a>
                <a class="collapse-item {{ Request::is('appointments/calendar') ? 'active' : '' }}"
                   href="{{ route('appointments.calendar') }}">Agenda</a>
                <a class="collapse-item"
                   href="{{ route('appointments.create') }}">
                   Reservar
                </a>
            </div>
        </div>
    </li>

    <hr class="sidebar-divider">

    <div class="sidebar-heading">Adopciones</div>
    <li class="nav-item">
        <a class="nav-link" href="{{ route('adoption.index') }}">
            <i class="fas fa-heart fa-fw"></i>
            <span>Mis Solicitudes</span>
        </a>
    </li>
    <hr class="sidebar-divider">
@endrole




    <div class="text-center d-none d-md-inline mt-2">
        <button class="rounded-circle border-0" id="sidebarToggle"></button>
    </div>
</ul>



        <!-- End of Sidebar -->

        <!-- Content Wrapper -->
        <div id="content-wrapper" class="d-flex flex-column">

            <!-- Main Content -->
            <div id="content">

                <!-- Topbar -->
                <nav class="navbar navbar-expand navbar-light bg-white topbar mb-4 static-top shadow">

                    <!-- Sidebar Toggle (Topbar) -->
                    <button id="sidebarToggleTop" class="btn btn-link d-md-none rounded-circle mr-3">
                        <i class="fa fa-bars"></i>
                    </button>

                    @auth
                        @if (Auth::user()->email_verified_at !== null)
                        <div class="text-success">
                            <i class="fas fa-check-circle"></i>
                            Verificado
                        </div>
                        @else
                        <div class="text-danger">
                            <i class="fas fa-exclamation-circle danger"></i>
                            No verificado
                        </div>
                        @endif
                    @endauth

                    <!-- Topbar Navbar -->
                    <ul class="navbar-nav ml-auto">

                        {{-- 🔹 Botonera contextual por vista (opción flexible) --}}
                        @yield('topbar-actions')

                        <div class="topbar-divider d-none d-sm-block"></div>
                        
                        @auth
<li class="nav-item dropdown no-arrow mx-2">
    @php
        $unreadCount = Auth::user()->unreadNotifications->count();
        $notifications = Auth::user()->notifications()->latest()->take(10)->get();
    @endphp

    <a class="nav-link dropdown-toggle position-relative" href="#" id="alertsDropdown" role="button"
       data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
        <i class="fas fa-bell fa-fw"></i>
        @if($unreadCount > 0)
           <span class="badge badge-danger badge-counter">{{ $unreadCount }}</span>
        @endif
    </a>

    <!-- Dropdown - Alerts -->
    <div class="dropdown-list dropdown-menu dropdown-menu-right shadow animated--grow-in"
         aria-labelledby="alertsDropdown" style="min-width:320px;">
        <h6 class="dropdown-header text-primary">Notificaciones</h6>
        @forelse($notifications as $notification)
            <a class="dropdown-item d-flex align-items-center py-2"
                href="{{ $notification->data['url'] ?? '#' }}"
                style="background:{{ $notification->read_at ? '#f8f9fc' : '#d4edda' }}">
                <div class="mr-2">
                    <i class="fas {{ $notification->data['icon'] ?? 'fa-info-circle' }} fa-2x text-primary"></i>
                </div>
                <div>
                    <div class="font-weight-bold small text-truncate">{{ $notification->data['title'] ?? 'Alerta' }}</div>
                    <div class="text-truncate">{!! $notification->data['body'] !!}</div>
                    <span class="text-xs text-muted">{{ \Carbon\Carbon::parse($notification->created_at)->diffForHumans() }}</span>
                </div>
            </a>
        @empty
            <div class="dropdown-item text-muted text-center py-2">Sin notificaciones</div>
        @endforelse
        <div class="dropdown-divider"></div>
        <a class="dropdown-item text-center small" href="{{ route('notifications.index') }}">Ver todas</a>
    </div>
</li>
@endauth

                        <!-- Nav Item - User Information -->
                        <li class="nav-item dropdown no-arrow">
                            <a class="nav-link dropdown-toggle" href="#" id="userDropdown" role="button"
                               data-toggle="dropdown" aria-haspopup="true" aria-expanded="false">
                                <span class="mr-2 d-none d-lg-inline text-gray-600 small">{{ Auth::user()->name }}</span>
                                @if(Auth::user()->profile_photo_path)
                                    <img src="{{ asset('storage/' . Auth::user()->profile_photo_path) }}"
                                         class="img-profile rounded-circle"
                                         width="35" height="35"
                                         style="object-fit: cover;">
                                @else
                                    <img src="https://ui-avatars.com/api/?name={{ urlencode(Auth::user()->name) }}&color=7F9CF5&background=EBF4FF"
                                         class="img-profile rounded-circle"
                                         width="35" height="35"
                                         style="object-fit: cover;">
                                @endif
                            </a>

                            <!-- Dropdown - User Information -->
                            <div class="dropdown-menu dropdown-menu-right shadow animated--grow-in" aria-labelledby="userDropdown">
                                <a class="dropdown-item" href="{{ route('profile.show') }}">
                                    <i class="fas fa-user fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Perfil
                                </a>

                                <div class="dropdown-divider"></div>

                                <a class="dropdown-item" href="#" data-toggle="modal" data-target="#logoutModal">
                                    <i class="fas fa-sign-out-alt fa-sm fa-fw mr-2 text-gray-400"></i>
                                    Cerrar Sesión
                                </a>
                            </div>
                        </li>

                    </ul>
                </nav>
                <!-- End of Topbar -->

                <!-- Begin Page Content -->
                <div class="container-fluid">
                   @yield('content')
                </div>
                <!-- /.container-fluid -->
            </div>
            <!-- End of Main Content -->

            <!-- Footer -->
            <footer class="sticky-footer bg-white">
                <div class="container my-auto">
                    <div class="copyright text-center my-auto">
                        <span><strong>Copyright &copy; Petcare 2025</strong></span>
                    </div>
                </div>
            </footer>
            <!-- End of Footer -->
        </div>
        <!-- End of Content Wrapper -->
    </div>
    <!-- End of Page Wrapper -->

    <!-- Scroll to Top Button-->
    <a class="scroll-to-top rounded" href="#page-top">
        <i class="fas fa-angle-up"></i>
    </a>

    <!-- Logout Modal-->
    <div class="modal fade" id="logoutModal" tabindex="-1" role="dialog" aria-labelledby="exampleModalLabel"
        aria-hidden="true">
        <div class="modal-dialog" role="document">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title" id="exampleModalLabel">¿Seguro que quiere salir?</h5>
                    <button class="close" type="button" data-dismiss="modal" aria-label="Close">
                        <span aria-hidden="true">×</span>
                    </button>
                </div>
                <div class="modal-body">Presione "Salir" para confirma su salida del sistema.</div>
                <div class="modal-footer">
                    <button class="btn btn-secondary" type="button" data-dismiss="modal">Cancelar</button>
                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <a class="btn btn-primary" href="{{ route('logout') }}"
                           onclick="event.preventDefault();this.closest('form').submit();">Salir</a>
                    </form>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap core JavaScript-->
    <script src="{{ asset('libs/jquery/jquery.min.js') }}"></script>
    <script src="{{ asset('libs/bootstrap/js/bootstrap.bundle.min.js') }}"></script>

    <!-- jQuery Easing -->
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery-easing/1.4.1/jquery.easing.min.js"></script>

    <!-- Custom scripts for all pages-->
    <script src="{{ asset('vendor/sbadmin/js/sb-admin-2.min.js') }}"></script>
    <script src="{{ asset('js/custom-sidebar.js') }}"></script>
    <script src="{{ asset('libs/datatables/jquery.dataTables.js') }}"></script>
    <script src="{{ asset('libs/datatables/dataTables.bootstrap4.min.js') }}"></script>
    <script src="{{ asset('libs/datatables/tables.js') }}"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>

    {{-- Notificaciones en tiempo real con Pusher/Echo --}}
    <script src="https://js.pusher.com/7.0/pusher.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/laravel-echo@1.15.3/dist/echo.iife.js"></script>
    
    {{-- Utilidades --}}
    <script src="{{ asset('js/utils/page-title.js') }}?v=3"></script>
    
    {{-- Sistema de notificaciones (extraído de inline) --}}
    <script src="{{ asset('js/notifications.js') }}?v=5"></script>
    
    {{-- Slot para scripts por-vista --}}
    @stack('scripts')


</body>
</html>
