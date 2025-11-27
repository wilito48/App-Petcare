@extends('layouts.sbadmin')
@section('page-title', 'Datos de la Empresa')
@section('content')

<div class="container-fluid px-0">
    <!-- Header -->
    <div class="company-header">
        <div class="d-flex align-items-center">
            <div class="rounded-circle bg-white d-flex align-items-center justify-content-center mr-3" style="width: 50px; height: 50px;">
                <i class="fas fa-building fa-lg text-primary"></i>
            </div>
            <div>
                <h3 class="text-white font-weight-bold mb-1">Configuración de la Empresa</h3>
                <p class="text-white mb-0" style="opacity: 0.9; font-size: 0.9rem;">Gestiona la información y marca de tu negocio</p>
            </div>
        </div>
    </div>

    <!-- Alertas -->
    @if(session('message'))
        <div class="alert alert-success alert-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-check-circle mr-2"></i>
            {{ session('message') }}
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    @if($errors->any())
        <div class="alert alert-danger alert-modern alert-dismissible fade show" role="alert">
            <i class="fas fa-exclamation-triangle mr-2"></i>
            <strong>Hay errores en el formulario:</strong>
            <ul class="mb-0 mt-2">
                @foreach($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
            <button type="button" class="close" data-dismiss="alert" aria-label="Cerrar">
                <span aria-hidden="true">&times;</span>
            </button>
        </div>
    @endif

    <!-- Información -->
    <div class="info-card">
        <div class="d-flex align-items-start">
            <i class="fas fa-info-circle text-primary mr-3 mt-1"></i>
            <div>
                <strong class="text-dark">Información importante</strong>
                <p class="mb-0 text-muted small mt-1">Estos datos aparecerán en documentos, reportes y comunicaciones oficiales de tu sistema.</p>
            </div>
        </div>
    </div>

    <!-- Formulario -->
    <form method="POST" action="{{ route('admin.company.update') }}" enctype="multipart/form-data">
        @csrf
        
        <div class="card card-elegant">
            <div class="card-body p-4">
                <div class="row">
                    <!-- Sección de Logo -->
                    <div class="col-lg-4 mb-4 mb-lg-0">
                        <div class="logo-section">
                            <h6 class="font-weight-bold text-dark mb-3">
                                <i class="fas fa-image text-primary mr-2"></i>Logo de la Empresa
                            </h6>
                            
                            @if($company->logo)
                                <img src="{{ asset('storage/'.$company->logo) }}" alt="Logo empresa" class="logo-preview">
                            @else
                                <img src="https://ui-avatars.com/api/?name=Empresa&color=7F9CF5&background=EBF4FF&size=180" class="logo-preview" alt="Logo por defecto">
                            @endif

                            <div class="file-input-wrapper">
                                <div class="file-input-custom">
                                    <i class="fas fa-cloud-upload-alt text-primary fa-2x mb-2"></i>
                                    <p class="mb-1 font-weight-bold text-dark">Cambiar logo</p>
                                    <small class="text-muted">Arrastra o haz clic para seleccionar</small>
                                    <input type="file" name="logo" accept="image/jpeg,image/png,image/gif" id="logoInput">
                                </div>
                            </div>
                            
                            <small class="text-muted d-block mt-2">
                                <i class="fas fa-check-circle text-success mr-1"></i>
                                JPG, PNG, GIF (máx. 2MB)
                            </small>
                        </div>
                    </div>

                    <!-- Sección de Datos -->
                    <div class="col-lg-8">
                        <h6 class="font-weight-bold text-dark mb-3">
                            <i class="fas fa-file-alt text-primary mr-2"></i>Datos de la Empresa
                        </h6>

                        <div class="form-group-modern mb-3">
                            <label for="nombre">
                                <i class="fas fa-building"></i>
                                Razón Social o Nombre
                                <span class="required-mark">*</span>
                            </label>
                            <input type="text" 
                                   name="nombre" 
                                   id="nombre" 
                                   value="{{ old('nombre', $company->nombre) }}" 
                                   class="form-control form-control-modern" 
                                   required 
                                   maxlength="100"
                                   placeholder="Ej: Veterinaria Petcare S.A.C.">
                        </div>

                        <div class="form-group-modern mb-3">
                            <label for="ruc">
                                <i class="fas fa-id-card"></i>
                                RUC
                                <span class="required-mark">*</span>
                            </label>
                            <input type="text" 
                                   name="ruc" 
                                   id="ruc" 
                                   value="{{ old('ruc', $company->ruc) }}" 
                                   class="form-control form-control-modern" 
                                   required 
                                   maxlength="20"
                                   placeholder="Ej: 20123456789">
                        </div>

                        <div class="divider"></div>

                        <h6 class="font-weight-bold text-dark mb-3">
                            <i class="fas fa-map-marker-alt text-primary mr-2"></i>Información de Contacto
                        </h6>

                        <div class="form-group-modern mb-3">
                            <label for="direccion">
                                <i class="fas fa-map-marked-alt"></i>
                                Dirección
                            </label>
                            <input type="text" 
                                   name="direccion" 
                                   id="direccion" 
                                   value="{{ old('direccion', $company->direccion) }}" 
                                   class="form-control form-control-modern" 
                                   maxlength="255"
                                   placeholder="Ej: Av. Principal 123, Lima">
                        </div>

                        <div class="form-group-modern mb-4">
                            <label for="telefono">
                                <i class="fas fa-phone"></i>
                                Teléfono
                            </label>
                            <input type="text" 
                                   name="telefono" 
                                   id="telefono" 
                                   value="{{ old('telefono', $company->telefono) }}" 
                                   class="form-control form-control-modern" 
                                   maxlength="30"
                                   placeholder="Ej: +51 999 999 999">
                        </div>

                        <div class="d-flex justify-content-between align-items-center">
                            <small class="text-muted">
                                <span class="required-mark">*</span> Campos obligatorios
                            </small>
                            <button type="submit" class="btn btn-primary btn-save">
                                <i class="fas fa-save mr-2"></i>Guardar Cambios
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </form>
</div>

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/admin/company.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/admin/company.js') }}" defer></script>
@endpush