@section('product-form')

@canany(['create','update'], [App\Models\Product::class, $product ?? null])
<div class="container-fluid px-3 px-md-4 py-4">
  <form class="form" method="POST" enctype="multipart/form-data"
        action="{{ isset($product) ? route('product.update', $product) : route('product.store') }}">
      @csrf
      @if(isset($product)) @method('PATCH') @endif

      <div class="row justify-content-center">
        {{-- ===== Columna principal ===== --}}
        <div class="col-12 col-lg-8 mb-4">
          {{-- Información básica --}}
          <div class="card border-0 shadow-sm mb-4 hover-lift">
            <div class="card-header bg-primary text-white border-0 py-3">
              <h5 class="mb-0 d-flex align-items-center">
                <i class="fas fa-info-circle mr-2"></i>
                Información Básica
              </h5>
            </div>
            <div class="card-body p-3 p-md-4">
              {{-- Nombre --}}
              <div class="form-group mb-3">
                <label class="font-weight-bold text-dark mb-2">
                  Nombre del Producto <span class="text-danger">*</span>
                </label>
                <div class="input-group">
                  <div class="input-group-prepend">
                    <span class="input-group-text bg-light border-right-0">
                      <i class="fas fa-tag text-primary"></i>
                    </span>
                  </div>
                  <input type="text" name="nombre"
                         value="{{ old('nombre', $product->nombre ?? '') }}"
                         class="form-control border-left-0 @error('nombre') is-invalid @enderror" required
                         placeholder="p. ej., Croquetas DogPro Adulto 15kg">
                  @error('nombre') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>

              {{-- Descripción --}}
              <div class="form-group mb-3">
                <label class="font-weight-bold text-dark mb-2">Descripción</label>
                <textarea name="descripcion" rows="3"
                          class="form-control @error('descripcion') is-invalid @enderror"
                          placeholder="Detalle o notas internas sobre el producto"
                          style="resize: vertical;">{{ old('descripcion', $product->descripcion ?? '') }}</textarea>
                @error('descripcion') <div class="invalid-feedback">{{ $message }}</div> @enderror
                <div class="d-flex justify-content-between mt-1">
                  <small class="text-muted">
                    <i class="fas fa-lightbulb"></i> Agrega detalles importantes
                  </small>
                  <small class="text-muted">Máx. 1000 caracteres</small>
                </div>
              </div>

              {{-- SKU / Unidad / Impuesto --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-barcode text-muted mr-1"></i> SKU
                  </label>
                  <input type="text" name="sku"
                         value="{{ old('sku', $product->sku ?? '') }}"
                         class="form-control @error('sku') is-invalid @enderror"
                         placeholder="Código único">
                  @error('sku') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-cube text-muted mr-1"></i> Unidad <span class="text-danger">*</span>
                  </label>
                  <input type="text" name="unidad"
                         value="{{ old('unidad', $product->unidad ?? 'unidad') }}"
                         class="form-control @error('unidad') is-invalid @enderror" required
                         placeholder="bolsa, caja, frasco">
                  @error('unidad') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-percentage text-muted mr-1"></i> Impuesto <span class="text-danger">*</span>
                  </label>
                  <div class="input-group">
                    <input type="number" step="0.01" min="0" max="99.99" name="impuesto"
                           value="{{ old('impuesto', $product->impuesto ?? 0) }}"
                           class="form-control @error('impuesto') is-invalid @enderror" required>
                    <div class="input-group-append">
                      <span class="input-group-text bg-light">%</span>
                    </div>
                    @error('impuesto') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                  </div>
                  <small class="text-muted">IGV Perú: 18%</small>
                </div>
              </div>

              {{-- Categorización ML --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-6 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-folder text-muted mr-1"></i> Categoría
                  </label>
                  <select name="categoria" id="categoria" class="form-control @error('categoria') is-invalid @enderror">
                    <option value="">Seleccionar...</option>
                    <option value="alimento" {{ old('categoria', $product->categoria ?? '') == 'alimento' ? 'selected' : '' }}>Alimento</option>
                    <option value="medicamento" {{ old('categoria', $product->categoria ?? '') == 'medicamento' ? 'selected' : '' }}>Medicamento</option>
                    <option value="accesorio" {{ old('categoria', $product->categoria ?? '') == 'accesorio' ? 'selected' : '' }}>Accesorio</option>
                    <option value="juguete" {{ old('categoria', $product->categoria ?? '') == 'juguete' ? 'selected' : '' }}>Juguete</option>
                    <option value="higiene" {{ old('categoria', $product->categoria ?? '') == 'higiene' ? 'selected' : '' }}>Higiene</option>
                    <option value="otro" {{ old('categoria', $product->categoria ?? '') == 'otro' ? 'selected' : '' }}>Otro</option>
                  </select>
                  @error('categoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group col-12 col-md-6 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-tag text-muted mr-1"></i> Subcategoría
                  </label>
                  <input type="text" name="subcategoria" id="subcategoria"
                         value="{{ old('subcategoria', $product->subcategoria ?? '') }}"
                         class="form-control @error('subcategoria') is-invalid @enderror"
                         placeholder="Ej: Croquetas, Antipulgas, Collar">
                  @error('subcategoria') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>

              {{-- Especies Aplicables --}}
              <div class="form-group mb-3">
                <label class="font-weight-bold text-dark mb-2">
                  <i class="fas fa-paw text-muted mr-1"></i> Especies Aplicables
                </label>
                @php
                  $especiesAplicables = isset($product) && $product->especies_aplicables 
                    ? json_decode($product->especies_aplicables, true) ?? []
                    : [];
                @endphp
                <div class="row">
                  <div class="col-6 col-md-4 mb-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="especies_aplicables[]" 
                             value="perro" id="esp_perro"
                             {{ in_array('perro', old('especies_aplicables', $especiesAplicables)) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="esp_perro">
                        <i class="fas fa-dog text-primary"></i> Perro
                      </label>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 mb-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="especies_aplicables[]" 
                             value="gato" id="esp_gato"
                             {{ in_array('gato', old('especies_aplicables', $especiesAplicables)) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="esp_gato">
                        <i class="fas fa-cat text-warning"></i> Gato
                      </label>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 mb-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="especies_aplicables[]" 
                             value="ave" id="esp_ave"
                             {{ in_array('ave', old('especies_aplicables', $especiesAplicables)) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="esp_ave">
                        <i class="fas fa-dove text-info"></i> Ave
                      </label>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 mb-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="especies_aplicables[]" 
                             value="roedor" id="esp_roedor"
                             {{ in_array('roedor', old('especies_aplicables', $especiesAplicables)) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="esp_roedor">
                        <i class="fas fa-mouse text-secondary"></i> Roedor
                      </label>
                    </div>
                  </div>
                  <div class="col-6 col-md-4 mb-2">
                    <div class="custom-control custom-checkbox">
                      <input type="checkbox" class="custom-control-input" name="especies_aplicables[]" 
                             value="otro" id="esp_otro"
                             {{ in_array('otro', old('especies_aplicables', $especiesAplicables)) ? 'checked' : '' }}>
                      <label class="custom-control-label" for="esp_otro">
                        <i class="fas fa-paw text-muted"></i> Otro
                      </label>
                    </div>
                  </div>
                </div>
                <small class="text-muted">Selecciona las especies para las que aplica este producto</small>
              </div>

              {{-- Estacionalidad y Descuentos --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-3 mb-3">
                  <label for="estacional">¿Es Estacional?</label>
                  <div class="custom-control custom-switch">
                    <input type="checkbox" class="custom-control-input" id="estacional" name="estacional" value="1" {{ old('estacional', $product->estacional ?? false) ? 'checked' : '' }}>
                    <label class="custom-control-label" for="estacional">Sí, es de temporada</label>
                  </div>
                </div>

                <div class="form-group col-12 col-md-3 mb-3" id="temporada-container" style="display: {{ old('estacional', $product->estacional ?? false) ? 'block' : 'none' }};">
                  <label for="temporada">Temporada</label>
                  <select name="temporada" id="temporada" class="form-control @error('temporada') is-invalid @enderror">
                    <option value="">Seleccione...</option>
                    <option value="verano" {{ old('temporada', $product->temporada ?? '') == 'verano' ? 'selected' : '' }}>Verano</option>
                    <option value="invierno" {{ old('temporada', $product->temporada ?? '') == 'invierno' ? 'selected' : '' }}>Invierno</option>
                    <option value="todo_año" {{ old('temporada', $product->temporada ?? '') == 'todo_año' ? 'selected' : '' }}>Todo el año</option>
                  </select>
                  @error('temporada') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
                
                {{-- Descuento --}}
                <div class="form-group col-12 col-md-3 mb-3">
                  <label for="descuento_porcentaje">Descuento (%)</label>
                  <div class="input-group">
                    <input type="number" step="0.01" min="0" max="100" class="form-control" id="descuento_porcentaje" name="descuento_porcentaje" value="{{ old('descuento_porcentaje', $product->descuento_porcentaje ?? 0) }}">
                    <div class="input-group-append">
                      <span class="input-group-text">%</span>
                    </div>
                  </div>
                </div>

                <div class="form-group col-12 col-md-3 mb-3">
                  <label for="fecha_fin_descuento">Fin del Descuento</label>
                  <input type="date" class="form-control" id="fecha_fin_descuento" name="fecha_fin_descuento" value="{{ old('fecha_fin_descuento', $product->fecha_fin_descuento ?? '') }}">
                </div>
              </div>

              {{-- Proveedor + Lead Time --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-8 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-truck text-muted mr-1"></i> Proveedor
                  </label>
                  <select name="proveedor_id" class="form-control @error('proveedor_id') is-invalid @enderror">
                    <option value="">— Sin proveedor —</option>
                    @foreach($proveedors as $prov)
                      <option value="{{ $prov->id }}" {{ old('proveedor_id', $product->proveedor_id ?? '') == $prov->id ? 'selected' : '' }}>
                        {{ $prov->nombre }}
                      </option>
                    @endforeach
                  </select>
                  @error('proveedor_id') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-hourglass-half text-muted mr-1"></i> Lead Time (días)
                  </label>
                  <input type="number" name="lead_time_dias"
                         value="{{ old('lead_time_dias', $product->lead_time_dias ?? '') }}"
                         class="form-control @error('lead_time_dias') is-invalid @enderror" min="0">
                  @error('lead_time_dias') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>
          </div>

          {{-- Precios e Inventario --}}
          <div class="card border-0 shadow-sm mb-4 hover-lift">
            <div class="card-header bg-success text-white border-0 py-3">
              <h5 class="mb-0 d-flex align-items-center">
                <i class="fas fa-dollar-sign mr-2"></i>
                Precios e Inventario
              </h5>
            </div>
            <div class="card-body p-3 p-md-4">
              {{-- Precios --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-6 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-shopping-cart text-info mr-1"></i> Precio Compra <span class="text-danger">*</span>
                  </label>
                  <div class="input-group input-group-lg">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light">S/</span>
                    </div>
                    <input type="number" step="0.01" name="precio_compra"
                           value="{{ old('precio_compra', $product->precio_compra ?? '') }}"
                           class="form-control @error('precio_compra') is-invalid @enderror" required>
                    @error('precio_compra') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                  </div>
                </div>

                <div class="form-group col-12 col-md-6 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-cash-register text-success mr-1"></i> Precio Venta <span class="text-danger">*</span>
                  </label>
                  <div class="input-group input-group-lg">
                    <div class="input-group-prepend">
                      <span class="input-group-text bg-light">S/</span>
                    </div>
                    <input type="number" step="0.01" name="precio_venta"
                           value="{{ old('precio_venta', $product->precio_venta ?? '') }}"
                           class="form-control @error('precio_venta') is-invalid @enderror" required>
                    @error('precio_venta') <div class="invalid-feedback d-block">{{ $message }}</div> @enderror
                  </div>
                </div>
              </div>

              {{-- Stock --}}
              <div class="form-row">
                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-boxes text-primary mr-1"></i> Existencias <span class="text-danger">*</span>
                  </label>
                  <input type="number" name="existencias" min="0"
                         value="{{ old('existencias', $product->existencias ?? 0) }}"
                         class="form-control form-control-lg @error('existencias') is-invalid @enderror" required>
                  @error('existencias') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>

                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-exclamation-triangle text-warning mr-1"></i> Stock Mínimo <span class="text-danger">*</span>
                  </label>
                  <input type="number" name="stock_minimo" min="0"
                         value="{{ old('stock_minimo', $product->stock_minimo ?? 0) }}"
                         class="form-control form-control-lg @error('stock_minimo') is-invalid @enderror" required>
                  @error('stock_minimo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                  <small class="text-muted">Alerta de reposición</small>
                </div>

                <div class="form-group col-12 col-md-4 mb-3">
                  <label class="font-weight-bold text-dark mb-2">
                    <i class="fas fa-toggle-on text-muted mr-1"></i> Estado <span class="text-danger">*</span>
                  </label>
                  <select name="activo" class="form-control form-control-lg custom-select @error('activo') is-invalid @enderror">
                    <option value="1" {{ old('activo', $product->activo ?? 1)==1 ? 'selected':'' }}>
                      ✓ Activo
                    </option>
                    <option value="0" {{ old('activo', $product->activo ?? 1)==0 ? 'selected':'' }}>
                      ✗ Inactivo
                    </option>
                  </select>
                  @error('activo') <div class="invalid-feedback">{{ $message }}</div> @enderror
                </div>
              </div>
            </div>
          </div>
        </div>

        {{-- ===== Sidebar ===== --}}
        <div class="col-12 col-lg-4 mb-4">
          {{-- Imagen del producto --}}
          <div class="card border-0 shadow-sm mb-4 hover-lift">
            <div class="card-header bg-info text-white border-0 py-3">
              <h5 class="mb-0 d-flex align-items-center">
                <i class="fas fa-camera mr-2"></i>
                Imagen del Producto
              </h5>
            </div>
            <div class="card-body p-3 p-md-4">
              <div class="position-relative mb-3">
                <div class="border rounded-lg overflow-hidden shadow-sm">
                  <img id="preview-img"
                       src="{{ isset($product) ? $product->foto_url : asset('img/product/ProductDefault.png') }}"
                       class="img-fluid d-block mx-auto"
                       style="max-height: 160px; width: auto; object-fit: contain; transition: transform 0.3s ease;">
                </div>
              </div>

              <div class="custom-file">
                <input type="file" name="foto" id="fotoInput"
                       class="custom-file-input @error('foto') is-invalid @enderror"
                       accept="image/*">
                <label class="custom-file-label" for="fotoInput">
                  <i class="fas fa-upload mr-1"></i> Elegir imagen...
                </label>
                @error('foto') <div class="invalid-feedback">{{ $message }}</div> @enderror
              </div>
              <small class="text-muted d-block mt-2 text-center">
                <i class="fas fa-info-circle"></i> PNG/JPG (máx. 5 MB)
              </small>
            </div>
          </div>

          {{-- Tarjeta de ayuda --}}
          <div class="card border-0 shadow-sm hover-lift bg-light">
            <div class="card-body p-3 p-md-4">
              <div class="d-flex align-items-start mb-3">
                <div class="bg-primary rounded-circle p-2 mr-3 shadow-sm" style="width: 40px; height: 40px; display: flex; align-items: center; justify-content: center;">
                  <i class="fas fa-lightbulb text-white"></i>
                </div>
                <div>
                  <h6 class="font-weight-bold text-dark mb-2">Consejos Útiles</h6>
                </div>
              </div>
              
              <div class="pl-2">
                <div class="mb-2">
                  <div class="d-flex align-items-start mb-1">
                    <i class="fas fa-check-circle text-success mr-2 mt-1"></i>
                    <small class="text-dark">Mantén el <strong>Precio venta</strong> mayor o igual al <strong>Precio compra</strong></small>
                  </div>
                </div>
                
                <div class="mb-2">
                  <div class="d-flex align-items-start mb-1">
                    <i class="fas fa-check-circle text-success mr-2 mt-1"></i>
                    <small class="text-dark">Configura el <strong>Stock mínimo</strong> para recibir alertas automáticas</small>
                  </div>
                </div>
                
                <div>
                  <div class="d-flex align-items-start">
                    <i class="fas fa-check-circle text-success mr-2 mt-1"></i>
                    <small class="text-dark">El impuesto se aplica por línea en las ventas</small>
                  </div>
                </div>
              </div>
            </div>
          </div>
        </div>
      </div>

      {{-- Barra de acciones fija --}}
      <div class="action-bar bg-white border-top shadow-lg py-3 px-3 position-sticky" style="bottom: 0; z-index: 998;">
        <div class="container-fluid p-0">
          <div class="d-flex flex-column flex-md-row justify-content-between align-items-stretch align-items-md-center">
            <div class="d-flex align-items-center mb-2 mb-md-0">
              <div class="bg-light rounded-circle p-2 mr-2" style="width: 36px; height: 36px; display: flex; align-items: center; justify-content: center;">
                <i class="fas fa-info-circle text-primary"></i>
              </div>
              <small class="text-muted">
                {{ isset($product) ? 'Los cambios se aplicarán al producto existente' : 'Se creará un nuevo producto en el inventario' }}
              </small>
            </div>
            <div class="d-flex flex-column flex-md-row w-100 w-md-auto">
              <a href="{{ route('product.index') }}" class="btn btn-light border mb-2 mb-md-0 mr-md-2 w-100 w-md-auto px-4">
                <i class="fas fa-times mr-1"></i> Cancelar
              </a>
              <button type="submit" class="btn btn-success px-4 shadow-sm w-100 w-md-auto">
                <i class="fas fa-check-circle mr-1"></i> {{ isset($product) ? 'Actualizar Producto' : 'Guardar Producto' }}
              </button>
            </div>
          </div>
        </div>
      </div>

  </form>
</div>

@endcanany
@endsection

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products/product-form.css') }}">
@endpush

@push('scripts')
<script src="{{ asset('js/products/product-form.js') }}" defer></script>
@endpush
