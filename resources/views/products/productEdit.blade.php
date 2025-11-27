@extends('layouts.sbadmin')
@section('page-title', 'Editar Producto')

{{-- Include del formulario ANTES del @section --}}
@include('products.productForm', ['product' => $product])

@section('content')

{{-- Header Section --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <div>
    <div class="d-flex align-items-center mb-2">
      <div class="bg-warning rounded-circle p-3 mr-3 shadow-sm">
        <i class="fas fa-edit text-white fa-lg"></i>
      </div>
      <div>
        <h1 class="h3 mb-0 font-weight-bold text-gray-800">Editar Producto</h1>
        <p class="text-muted mb-0 mt-1">
          <i class="fas fa-tag mr-1"></i> {{ $product->nombre }}
          @if($product->sku)
            <span class="badge badge-light border ml-2">
              <i class="fas fa-barcode"></i> {{ $product->sku }}
            </span>
          @endif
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
<div class="alert alert-info alert-dismissible fade show shadow-sm" role="alert">
  <div class="d-flex align-items-center">
    <i class="fas fa-info-circle fa-lg mr-3"></i>
    <div>
      <strong>Actualizando producto:</strong> Los cambios que realices se aplicarán inmediatamente al inventario.
    </div>
  </div>
  <button type="button" class="close" data-dismiss="alert" aria-label="Close">
    <span aria-hidden="true">&times;</span>
  </button>
</div>

{{-- Formulario (yield) --}}
@yield('product-form')

@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products/product-form-common.css') }}">
@endpush
