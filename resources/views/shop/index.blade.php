@extends('layouts.sbadmin')

@section('page-title', 'Tienda')

@push('styles')
<style>
    /* Estilos base para la tarjeta de producto */
    .product-card {
        transition: transform 0.3s ease, box-shadow 0.3s ease;
        overflow: hidden;
        border: none;
    }
    .product-card:hover {
        transform: translateY(-5px);
        box-shadow: 0 10px 20px rgba(0,0,0,0.15) !important;
    }

    /* Imagen del producto */
    .product-card-img {
        height: 250px; /* Móvil por defecto */
        object-fit: cover;
        width: 100%;
        transition: transform 0.5s ease;
    }
    .product-card:hover .product-card-img {
        transform: scale(1.05); /* Zoom suave */
    }

    /* Ajustes para Desktop */
    @media (min-width: 992px) {
        .product-card-img {
            height: 300px; /* Más alta en desktop */
        }
    }

    /* Estilos de paginación tipo tienda */
    .pagination-summary {
        font-size: 0.875rem;
        color: #6c757d;
    }

    .pagination {
        margin-bottom: 0;
    }

    .pagination .page-link {
        border-radius: 999px !important; /* pastilla */
        margin: 0 2px;
        border: 1px solid #dee2e6;
        font-size: 0.875rem;
        padding: 0.35rem 0.75rem;
        color: #495057;
        background-color: #ffffff;
    }

    .pagination .page-link:hover {
        text-decoration: none;
        background-color: #f1f3f5;
        border-color: #ced4da;
        color: #0d6efd;
    }

    .pagination .page-item.active .page-link {
        background-color: #007bff;
        border-color: #007bff;
        color: #ffffff;
        box-shadow: 0 0 0 0.15rem rgba(0,123,255,.25);
    }

    .pagination .page-item.disabled .page-link {
        color: #adb5bd;
        background-color: #ffffff;
        border-color: #dee2e6;
    }
</style>
@endpush

@section('content')

{{-- Encabezado --}}
<div class="d-flex flex-column flex-md-row align-items-md-center justify-content-between mb-3">
  <div class="d-flex align-items-center">
    <div class="bg-gradient-success rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
      <i class="fas fa-shopping-bag fa-lg text-white"></i>
    </div>
    <h1 class="h4 text-dark mb-0 font-weight-bold">Tienda de Productos</h1>
  </div>

  @auth
    <a href="{{ route('cart.index') }}" class="btn btn-primary shadow-sm btn-lg font-weight-bold d-none d-md-block">
      <i class="fas fa-shopping-cart fa-lg mr-1"></i> Ver Carrito
      <span id="cart-badge" class="badge badge-light ml-2">0</span>
    </a>
  @endauth
</div>

{{-- Filtros --}}
<form method="GET" class="card shadow-sm border-0 mb-3">
  <div class="card-body">
    <div class="form-row">
      <div class="form-group col-md-5">
        <label class="small font-weight-bold">Buscar producto</label>
        <input type="text" name="search" class="form-control form-control-sm" value="{{ request('search') }}" placeholder="Nombre del producto...">
      </div>
      <div class="form-group col-md-3">
        <label class="small font-weight-bold">Ordenar por</label>
        <select name="sort" class="form-control form-control-sm">
          <option value="nombre" {{ request('sort')=='nombre'?'selected':'' }}>Nombre</option>
          <option value="precio_asc" {{ request('sort')=='precio_asc'?'selected':'' }}>Precio: Menor a Mayor</option>
          <option value="precio_desc" {{ request('sort')=='precio_desc'?'selected':'' }}>Precio: Mayor a Menor</option>
        </select>
      </div>
      <div class="form-group col-md-2">
        <label class="small font-weight-bold d-block">Filtros</label>
        <div class="custom-control custom-checkbox mt-1">
          <input type="checkbox" class="custom-control-input" id="con_descuento" name="con_descuento" value="1" {{ request('con_descuento')?'checked':'' }}>
          <label class="custom-control-label small" for="con_descuento">
            <i class="fas fa-tag text-danger"></i> Solo con descuento
          </label>
        </div>
      </div>
      <div class="form-group col-md-2 d-flex align-items-end">
        <button class="btn btn-primary btn-sm mr-2"><i class="fas fa-search"></i> Filtrar</button>
        <a href="{{ route('shop.index') }}" class="btn btn-light btn-sm">Limpiar</a>
      </div>
    </div>
  </div>
</form>

{{-- Grid de Productos --}}
<div class="row">
  @forelse($products as $product)
    <div class="col-md-4 col-lg-3 mb-4">
      <div class="card shadow-sm border-0 h-100 product-card">
        <a href="{{ route('shop.show', $product) }}" class="text-decoration-none text-dark">
          @if($product->tiene_descuento)
            <div class="position-absolute bg-danger text-white px-2 py-1 rounded-right font-weight-bold shadow-sm" style="top: 10px; left: 0; z-index: 10;">
              -{{ floatval($product->descuento_porcentaje) }}%
            </div>
          @endif
          @if($product->foto)
            <img src="{{ asset('storage/'.$product->foto) }}" class="card-img-top product-card-img" alt="{{ $product->nombre }}">
          @else
            <div class="bg-light d-flex align-items-center justify-content-center product-card-img">
              <i class="fas fa-box fa-3x text-muted"></i>
            </div>
          @endif
        </a>
        
        <div class="card-body d-flex flex-column">
          <h5 class="card-title font-weight-bold">{{ $product->nombre }}</h5>
          <p class="card-text text-muted small">{{ Str::limit($product->descripcion, 80) }}</p>
          
          <div class="mt-auto">
            <div class="d-flex justify-content-between align-items-center mb-2">
              <div>
                @if($product->tiene_descuento)
                  <div class="text-muted small" style="text-decoration: line-through;">S/ {{ number_format($product->precio_venta, 2) }}</div>
                  <div class="h5 text-danger font-weight-bold mb-0">
                    S/ {{ number_format($product->precio_final, 2) }}
                  </div>
                @else
                  <span class="h5 text-success font-weight-bold mb-0">S/ {{ number_format($product->precio_venta, 2) }}</span>
                @endif
              </div>
              <span class="badge badge-light border">Stock: {{ $product->existencias }}</span>
            </div>
            
            <a href="{{ route('shop.show', $product) }}" class="btn btn-sm btn-outline-secondary btn-block mb-2">
              <i class="fas fa-info-circle"></i> Ver detalles
            </a>
            
            @auth
              @if($product->existencias > 0)
                <button class="btn btn-primary btn-block btn-add-to-cart" 
                        data-product-id="{{ $product->id }}"
                        data-product-name="{{ $product->nombre }}"
                        data-product-price="{{ $product->precio_final }}">
                  <i class="fas fa-cart-plus"></i> Agregar al Carrito
                </button>
              @else
                <button class="btn btn-secondary btn-block" disabled>Sin Stock</button>
              @endif
            @else
              <a href="{{ route('login') }}" class="btn btn-outline-primary btn-block">
                Inicia sesión para comprar
              </a>
            @endauth
          </div>
        </div>
      </div>
    </div>
  @empty
    <div class="col-12">
      <div class="card shadow-sm border-0">
        <div class="card-body text-center py-5">
          <i class="fas fa-box-open fa-3x text-muted mb-3"></i>
          <h5 class="text-muted">No hay productos disponibles</h5>
        </div>
      </div>
    </div>
  @endforelse
</div>

{{-- Paginación estilo tienda --}}
@if($products->hasPages())
  <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
    <div class="pagination-summary mb-2 mb-md-0">
      Mostrando 
      <strong>{{ $products->firstItem() }}</strong>
      al
      <strong>{{ $products->lastItem() }}</strong>
      de
      <strong>{{ $products->total() }}</strong>
      resultados
    </div>
    <nav aria-label="Navegación de página de productos">
      {{ $products->onEachSide(1)->links('pagination::bootstrap-4') }}
    </nav>
  </div>
@endif

@endsection

@push('scripts')
<script src="{{ asset('js/shop/cart.js') }}"></script>
@endpush
