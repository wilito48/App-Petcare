@extends('layouts.sbadmin')
@section('page-title', 'Detalle del producto')
@section('content')

<div class="container-fluid px-4 py-4">
  {{-- Header Section --}}
  <div class="mb-4">
    <div class="d-flex align-items-start justify-content-between flex-wrap">
      <div class="mb-3">
        <div class="d-flex align-items-center mb-2">
          <div class="bg-primary rounded-circle p-3 mr-3 shadow-sm">
            <i class="fas fa-tag text-white fa-lg"></i>
          </div>
          <div>
            <h1 class="h2 font-weight-bold text-dark mb-1">{{ $product->nombre }}</h1>
            <div>
              @if($product->sku)
                <span class="badge badge-pill badge-light border px-3 py-2">
                  <i class="fas fa-barcode mr-1"></i> SKU: {{ $product->sku }}
                </span>
              @endif
              @if($product->activo)
                <span class="badge badge-pill badge-success px-3 py-2">
                  <i class="fas fa-check-circle mr-1"></i> Activo
                </span>
              @else
                <span class="badge badge-pill badge-secondary px-3 py-2">
                  <i class="fas fa-times-circle mr-1"></i> Inactivo
                </span>
              @endif
            </div>
          </div>
        </div>
      </div>

      <div class="mb-3">
        @can('update', $product)
          <a href="{{ route('product.edit', $product) }}" class="btn btn-warning shadow-sm px-4 mr-2">
            <i class="fas fa-edit mr-1"></i> Editar
          </a>
        @endcan
        <a href="{{ route('product.index') }}" class="btn btn-outline-secondary px-4">
          <i class="fas fa-arrow-left mr-1"></i> Volver
        </a>
      </div>
    </div>
  </div>

  <div class="row">
    {{-- Columna Izquierda: Imagen y Stock --}}
    <div class="col-lg-4 mb-4">
      {{-- Imagen del Producto --}}
      <div class="card border-0 shadow-sm mb-4 hover-lift">
        <div class="card-body p-4">
          <div class="position-relative mb-3">
            <div class="border rounded-lg overflow-hidden shadow-sm">
              <img src="{{ $product->foto_url }}"
                   class="img-fluid img-product-detail mx-auto d-block"
                   style="max-height: 220px; width: 90%; object-fit: contain; border-radius: 16px;"
                   alt="Imagen del producto">
            </div>
          </div>
        </div>
      </div>

      {{-- Tarjeta de Stock --}}
      <div class="card border-0 shadow-sm hover-lift">
        <div class="card-header bg-primary text-white border-0 py-3">
          <h5 class="mb-0 d-flex align-items-center">
            <i class="fas fa-boxes mr-2"></i>
            Control de Inventario
          </h5>
        </div>
        <div class="card-body p-4">
          @php
            $min = max((int)($product->stock_minimo ?? 0), 0);
            $ex  = max((int)$product->existencias, 0);
            $pct = $min > 0 ? min(100, round(($ex / $min) * 100)) : ($ex > 0 ? 100 : 0);
            $barClass = $ex <= $min ? 'bg-danger' : 'bg-success';
            $textClass = $ex <= $min ? 'text-danger' : 'text-success';
            $iconClass = $ex <= $min ? 'fa-exclamation-triangle' : 'fa-check-circle';
          @endphp
          
          <div class="d-flex justify-content-between align-items-center mb-3">
            <div>
              <span class="text-muted d-block mb-1">Existencias Actuales</span>
              <h3 class="mb-0 font-weight-bold {{ $textClass }}">{{ $ex }}</h3>
            </div>
            <div class="text-right">
              <span class="text-muted d-block mb-1">Stock Mínimo</span>
              <h3 class="mb-0 font-weight-bold text-muted">{{ $min }}</h3>
            </div>
          </div>

          <div class="mb-3">
            <div class="d-flex justify-content-between mb-2">
              <small class="text-muted font-weight-bold">Nivel de Stock</small>
              <small class="font-weight-bold {{ $textClass }}">{{ $pct }}%</small>
            </div>
            <div class="progress shadow-sm" style="height: 12px; border-radius: 10px;">
              <div class="progress-bar {{ $barClass }}" role="progressbar"
                   style="width: {{ $pct }}%; border-radius: 10px;" 
                   aria-valuenow="{{ $pct }}" aria-valuemin="0" aria-valuemax="100"></div>
            </div>
          </div>

          <div class="alert {{ $ex <= $min ? 'alert-danger' : 'alert-success' }} mb-0 py-2 px-3" role="alert">
            <i class="fas {{ $iconClass }} mr-2"></i>
            <small class="font-weight-bold">
              {{ $ex <= $min ? '¡Alerta! Stock bajo - Requiere reposición' : 'Stock saludable' }}
            </small>
          </div>
        </div>
      </div>
    </div>

    {{-- Columna Derecha: Información y Precios --}}
    <div class="col-lg-8">
      {{-- Información General --}}
      <div class="card border-0 shadow-sm mb-4 hover-lift">
        <div class="card-header bg-info text-white border-0 py-3">
          <h5 class="mb-0 d-flex align-items-center">
            <i class="fas fa-info-circle mr-2"></i>
            Información General
          </h5>
        </div>
        <div class="card-body p-4">
          <div class="row">
            <div class="col-md-12 mb-4">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-align-left text-primary"></i>
                </div>
                <div class="flex-grow-1">
                  <label class="text-muted mb-1 d-block font-weight-bold">Descripción</label>
                  <p class="mb-0 text-dark">{{ $product->descripcion ?? 'Sin descripción' }}</p>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-cube text-primary"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Unidad de Medida</label>
                  <span class="badge badge-light border px-3 py-2" style="font-size: 0.95rem;">
                    {{ $product->unidad }}
                  </span>
                </div>
              </div>
            </div>

            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-percentage text-primary"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Impuesto (IGV)</label>
                  <span class="badge badge-primary px-3 py-2" style="font-size: 0.95rem;">
                    {{ rtrim(rtrim(number_format($product->impuesto,2), '0'),'.') }}%
                  </span>
                </div>
              </div>
            </div>

            {{-- Proveedor --}}
            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-truck text-primary"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Proveedor</label>
                  @if($product->proveedor)
                    <a class="badge badge-light border px-3 py-2" style="font-size: 0.95rem;"
                       href="{{ route('proveedor.show', $product->proveedor) }}">
                      {{ $product->proveedor->nombre }}
                    </a>
                  @else
                    <span class="badge badge-light border px-3 py-2">—</span>
                  @endif
                </div>
              </div>
            </div>

            {{-- Lead Time --}}
            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-hourglass-half text-primary"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Lead Time</label>
                  <span class="badge badge-light border px-3 py-2" style="font-size: 0.95rem;">
                    {{ $product->lead_time_dias ? $product->lead_time_dias.' días' : '—' }}
                  </span>
                </div>
              </div>
            </div>

          </div>
        </div>
      </div>

      {{-- ML FIELDS: Categorización y Clasificación --}}
      @if($product->categoria || $product->especies_aplicables || $product->estacional)
      <div class="card border-0 shadow-sm mb-4 hover-lift">
        <div class="card-header bg-warning text-white border-0 py-3">
          <h5 class="mb-0 d-flex align-items-center">
            <i class="fas fa-tags mr-2"></i>
            Categorización y Clasificación
          </h5>
        </div>
        <div class="card-body p-4">
          <div class="row">
            {{-- Categoría --}}
            @if($product->categoria)
            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-folder text-warning"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Categoría</label>
                  <span class="badge badge-warning px-3 py-2" style="font-size: 0.95rem;">
                    {{ ucfirst($product->categoria) }}
                  </span>
                </div>
              </div>
            </div>
            @endif

            {{-- Subcategoría --}}
            @if($product->subcategoria)
            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-folder-open text-warning"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Subcategoría</label>
                  <span class="badge badge-light border px-3 py-2" style="font-size: 0.95rem;">
                    {{ $product->subcategoria }}
                  </span>
                </div>
              </div>
            </div>
            @endif

            {{-- Especies Aplicables --}}
            @if($product->especies_aplicables)
              @php
                $especies = json_decode($product->especies_aplicables, true) ?? [];
                $iconMap = [
                  'perro' => ['icon' => 'fa-dog', 'color' => 'primary'],
                  'gato' => ['icon' => 'fa-cat', 'color' => 'info'],
                  'ave' => ['icon' => 'fa-dove', 'color' => 'success'],
                  'roedor' => ['icon' => 'fa-mouse', 'color' => 'secondary'],
                  'otro' => ['icon' => 'fa-paw', 'color' => 'dark']
                ];
              @endphp
              @if(is_array($especies) && count($especies) > 0)
              <div class="col-md-12 mb-3">
                <div class="d-flex align-items-start">
                  <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                    <i class="fas fa-paw text-warning"></i>
                  </div>
                  <div class="flex-grow-1">
                    <label class="text-muted mb-2 d-block font-weight-bold">Especies Aplicables</label>
                    <div class="d-flex flex-wrap">
                      @foreach($especies as $especie)
                        @php
                          $info = $iconMap[$especie] ?? ['icon' => 'fa-paw', 'color' => 'secondary'];
                        @endphp
                        <span class="badge badge-{{ $info['color'] }} px-3 py-2 mr-2 mb-2" style="font-size: 0.95rem;">
                          <i class="fas {{ $info['icon'] }} mr-1"></i>
                          {{ ucfirst($especie) }}
                        </span>
                      @endforeach
                    </div>
                  </div>
                </div>
              </div>
              @endif
            @endif

            {{-- Estacional --}}
            @if($product->estacional)
            <div class="col-md-6 mb-3">
              <div class="d-flex align-items-start">
                <div class="bg-light rounded-circle p-2 mr-3" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-calendar-alt text-warning"></i>
                </div>
                <div>
                  <label class="text-muted mb-1 d-block font-weight-bold">Producto Estacional</label>
                  <span class="badge badge-info px-3 py-2" style="font-size: 0.95rem;">
                    <i class="fas fa-check-circle mr-1"></i> Sí
                  </span>
                  @if($product->temporada)
                    <span class="badge badge-light border px-3 py-2 ml-2" style="font-size: 0.95rem;">
                      {{ ucfirst(str_replace('_', ' ', $product->temporada)) }}
                    </span>
                  @endif
                </div>
              </div>
            </div>
            @endif
          </div>
        </div>
      </div>
      @endif

      {{-- Tarjeta de Precios --}}
      <div class="card border-0 shadow-sm hover-lift">
        <div class="card-header bg-success text-white border-0 py-3">
          <h5 class="mb-0 d-flex align-items-center">
            <i class="fas fa-dollar-sign mr-2"></i>
            Información de Precios
          </h5>
        </div>
        <div class="card-body p-4">
          <div class="row">
            {{-- Precio de Compra --}}
            <div class="col-md-4 mb-3">
              <div class="text-center p-3 rounded bg-light border">
                <div class="mb-2">
                  <i class="fas fa-shopping-cart text-info fa-2x"></i>
                </div>
                <label class="text-muted mb-2 d-block font-weight-bold small">Precio de Compra</label>
                <h3 class="mb-0 font-weight-bold text-dark">S/ {{ number_format($product->precio_compra, 2) }}</h3>
              </div>
            </div>

            {{-- Precio de Venta --}}
            <div class="col-md-4 mb-3">
              <div class="text-center p-3 rounded bg-light border">
                <div class="mb-2">
                  <i class="fas fa-cash-register text-success fa-2x"></i>
                </div>
                <label class="text-muted mb-2 d-block font-weight-bold small">Precio de Venta</label>
                <h3 class="mb-0 font-weight-bold text-dark">S/ {{ number_format($product->precio_venta, 2) }}</h3>
              </div>
            </div>

            {{-- Margen de Ganancia --}}
            <div class="col-md-4 mb-3">
              @php
                $margen = max(0, (float)$product->precio_venta - (float)$product->precio_compra);
                $porcentajeMargen = $product->precio_compra > 0 
                  ? round((($product->precio_venta - $product->precio_compra) / $product->precio_compra) * 100, 2) 
                  : 0;
              @endphp
              <div class="text-center p-3 rounded bg-light border">
                <div class="mb-2">
                  <i class="fas fa-chart-line text-primary fa-2x"></i>
                </div>
                <label class="text-muted mb-2 d-block font-weight-bold small">Margen de Ganancia</label>
                <h3 class="mb-0 font-weight-bold text-dark">S/ {{ number_format($margen, 2) }}</h3>
                <small class="badge badge-info mt-1">{{ $porcentajeMargen }}%</small>
              </div>
            </div>
          </div>

          {{-- Resumen adicional --}}
          <div class="alert alert-light border mt-3 mb-0" role="alert">
            <div class="row text-center">
              <div class="col-md-4">
                <small class="text-muted d-block">Valor en Stock (Compra)</small>
                <strong class="text-dark">S/ {{ number_format($product->precio_compra * $product->existencias, 2) }}</strong>
              </div>
              <div class="col-md-4 border-left border-right">
                <small class="text-muted d-block">Valor en Stock (Venta)</small>
                <strong class="text-success">S/ {{ number_format($product->precio_venta * $product->existencias, 2) }}</strong>
              </div>
              <div class="col-md-4">
                <small class="text-muted d-block">Ganancia Potencial</small>
                <strong class="text-primary">S/ {{ number_format($margen * $product->existencias, 2) }}</strong>
              </div>
            </div>
          </div>
        </div>
      </div>

    </div>
  </div>
</div>


@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products/product-show.css') }}">
@endpush
