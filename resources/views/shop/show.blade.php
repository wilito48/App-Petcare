@extends('layouts.sbadmin')
@section('page-title', 'Producto')
@section('content')

{{-- Breadcrumb --}}
<nav aria-label="breadcrumb" class="mb-3">
  <ol class="breadcrumb bg-light">
    <li class="breadcrumb-item"><a href="{{ route('shop.index') }}">Tienda</a></li>
    <li class="breadcrumb-item active">{{ $product->nombre }}</li>
  </ol>
</nav>

<div class="row">
  {{-- Columna Izquierda: Imagen --}}
  <div class="col-md-5 mb-4">
    <div class="card shadow-sm border-0">
      @if($product->foto)
        <img src="{{ asset('storage/'.$product->foto) }}" class="card-img-top" alt="{{ $product->nombre }}" style="max-height: 400px; object-fit: contain;">
      @else
        <div class="bg-light d-flex align-items-center justify-content-center" style="height: 400px;">
          <i class="fas fa-box fa-5x text-muted"></i>
        </div>
      @endif
    </div>
  </div>

  {{-- Columna Derecha: Información --}}
  <div class="col-md-7">
    <div class="card shadow-sm border-0 mb-3">
      <div class="card-body">
        <h2 class="font-weight-bold text-dark mb-3">{{ $product->nombre }}</h2>
        
        {{-- Precio y Stock --}}
        <div class="d-flex justify-content-between align-items-center mb-4 pb-3 border-bottom">
          <div>
            <span class="text-muted small d-block">Precio</span>
            @if($product->descuento_porcentaje > 0 && ($product->fecha_fin_descuento === null || $product->fecha_fin_descuento >= now()))
              <span class="h4 text-muted mr-2" style="text-decoration: line-through;">S/ {{ number_format($product->precio_venta, 2) }}</span>
              <span class="h2 text-danger font-weight-bold">S/ {{ number_format($product->precio_venta * (1 - $product->descuento_porcentaje / 100), 2) }}</span>
              <span class="badge badge-danger ml-2 align-top">-{{ floatval($product->descuento_porcentaje) }}% OFF</span>
              @if($product->fecha_fin_descuento)
                <div class="small text-danger mt-1">
                  <i class="fas fa-clock"></i> Oferta válida hasta el {{ \Carbon\Carbon::parse($product->fecha_fin_descuento)->format('d/m/Y') }}
                </div>
              @endif
            @else
              <h3 class="text-success font-weight-bold mb-0">S/ {{ number_format($product->precio_venta, 2) }}</h3>
            @endif
          </div>
          <div class="text-right">
            <span class="text-muted small d-block">Disponibilidad</span>
            @if($product->existencias > 0)
              <span class="badge badge-success px-3 py-2" style="font-size: 1rem;">
                <i class="fas fa-check-circle"></i> En Stock ({{ $product->existencias }})
              </span>
            @else
              <span class="badge badge-danger px-3 py-2" style="font-size: 1rem;">
                <i class="fas fa-times-circle"></i> Agotado
              </span>
            @endif
          </div>
        </div>

        {{-- Descripción --}}
        <div class="mb-4">
          <h5 class="font-weight-bold text-dark mb-2">Descripción</h5>
          <p class="text-muted" style="white-space: pre-line;">{{ $product->descripcion ?: 'Sin descripción disponible' }}</p>
        </div>

        {{-- Información Adicional --}}
        <div class="mb-4">
          <h5 class="font-weight-bold text-dark mb-3">Información del Producto</h5>
          <table class="table table-sm table-borderless">
            <tbody>
              <tr>
                <td class="text-muted" style="width: 40%;"><i class="fas fa-tag mr-2"></i>SKU:</td>
                <td class="font-weight-bold">{{ $product->sku ?: '—' }}</td>
              </tr>
              <tr>
                <td class="text-muted"><i class="fas fa-box mr-2"></i>Unidad:</td>
                <td class="font-weight-bold">{{ ucfirst($product->unidad) }}</td>
              </tr>
              <tr>
                <td class="text-muted"><i class="fas fa-percentage mr-2"></i>Impuesto:</td>
                <td class="font-weight-bold">{{ $product->impuesto }}% (IGV)</td>
              </tr>
            </tbody>
          </table>
        </div>

        {{-- Botones de Acción --}}
        <div class="mt-4">
          @auth
            @if($product->existencias > 0)
              <button class="btn btn-success btn-lg btn-block shadow-sm btn-add-to-cart" 
                      data-product-id="{{ $product->id }}"
                      data-product-name="{{ $product->nombre }}"
                      data-product-price="{{ $product->precio_venta }}">
                <i class="fas fa-cart-plus fa-lg"></i> Agregar al Carrito
              </button>
            @else
              <button class="btn btn-secondary btn-lg btn-block" disabled>
                <i class="fas fa-times-circle"></i> Producto Agotado
              </button>
            @endif
          @else
            <a href="{{ route('login') }}" class="btn btn-primary btn-lg btn-block shadow-sm">
              <i class="fas fa-sign-in-alt"></i> Inicia sesión para comprar
            </a>
          @endauth
          
          <a href="{{ route('shop.index') }}" class="btn btn-outline-secondary btn-block mt-2">
            <i class="fas fa-arrow-left"></i> Volver a la tienda
          </a>
        </div>
      </div>
    </div>
  </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('js/shop/cart.js') }}"></script>
@endpush
