@extends('layouts.sbadmin')
@section('page-title', 'Nuevo Producto')
@include('products.productForm')

@section('content')

{{-- Header Section --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <div>
    <div class="d-flex align-items-center mb-2">
      <div class="bg-primary rounded-circle p-3 mr-3 shadow-sm">
        <i class="fas fa-plus-circle text-white fa-lg"></i>
      </div>
      <div>
        <h1 class="h3 mb-0 font-weight-bold text-gray-800">Nuevo Producto</h1>
        <p class="text-muted mb-0 mt-1">
          <i class="fas fa-info-circle mr-1"></i> Completa los datos para agregar un producto al inventario
        </p>
      </div>
    </div>
  </div>
  <div class="mt-3 mt-sm-0">
    <a href="{{ route('product.index') }}" class="btn btn-outline-secondary shadow-sm">
      <i class="fas fa-arrow-left mr-1"></i> Volver al Listado
    </a>
  </div>
</div>

{{-- Alert informativo --}}
<div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
  <div class="d-flex align-items-center">
    <i class="fas fa-plus-circle fa-lg mr-3"></i>
    <div>
      <strong>Registrando nuevo producto:</strong> Completa todos los campos requeridos para agregar el producto al sistema.
    </div>
  </div>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>

{{-- Formulario (incluido) --}}
@yield('product-form')

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products/product-form-common.css') }}">
@endpush
