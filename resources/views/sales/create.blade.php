@extends('layouts.sbadmin')

@section('page-title', 'Nueva venta')

@section('content')

{{-- ===================== --}}
{{-- CABECERA --}}
{{-- ===================== --}}
<div class="d-sm-flex align-items-center justify-content-between mb-4">
  <h1 class="h3 mb-0 text-gray-800">
    <i class="fas fa-cash-register text-primary"></i> Nueva venta
  </h1>
  <a href="{{ route('sale.index') }}" class="btn btn-light shadow-sm">
    <i class="fas fa-arrow-left fa-sm"></i> Volver
  </a>
</div>

<form method="POST" action="{{ route('sale.store') }}" id="saleForm">
  @csrf

  <div class="row">
    {{-- ===================== --}}
    {{-- COLUMNA PRINCIPAL --}}
    {{-- ===================== --}}
    <div class="col-lg-8 mb-4">
      {{-- ÍTEMS DE VENTA --}}
      <div class="card shadow mb-4">
        <div class="card-header py-3 d-flex flex-row align-items-center justify-content-between">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-shopping-cart"></i> Productos de la venta
          </h6>
        </div>
        <div class="card-body">

          {{-- Selector de productos --}}
          <div class="bg-light rounded p-3 mb-4">
            <div class="form-row align-items-end">
              <div class="form-group col-md-7 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Producto</label>
                <select class="form-control form-control-sm" id="productSelect">
                  <option value="">Seleccione un producto...</option>
                  @foreach($products as $p)
                    <option value="{{ $p->id }}"
                      data-precio="{{ $p->precio_venta }}"
                      data-impuesto="{{ $p->impuesto }}"
                      data-nombre="{{ $p->nombre }}"
                      data-unidad="{{ $p->unidad }}"
                      data-stock="{{ $p->existencias }}">
                      {{ $p->nombre }} — S/ {{ number_format($p->precio_venta,2) }} (Stock: {{ $p->existencias }})
                    </option>
                  @endforeach
                </select>
              </div>
              <div class="form-group col-md-3 mb-md-0">
                <label class="small font-weight-bold text-gray-700 mb-1">Cantidad</label>
                <input type="number" id="qtyInput" class="form-control form-control-sm text-center" min="1" value="1">
              </div>
              <div class="form-group col-md-2 mb-md-0">
                <button type="button" class="btn btn-primary btn-sm btn-block shadow-sm" id="addItemBtn">
                  <i class="fas fa-plus-circle"></i> Agregar
                </button>
              </div>
            </div>
          </div>

          {{-- Tabla de productos --}}
          <div class="table-responsive">
            <table class="table table-sm table-hover" id="itemsTable">
              <thead class="bg-gradient-primary text-white">
                <tr>
                  <th class="border-0">Producto</th>
                  <th class="border-0 text-center" style="width: 100px;">Cant.</th>
                  <th class="border-0 text-right">PU (sin IGV)</th>
                  <th class="border-0 text-center" style="width: 80px;">IGV %</th>
                  <th class="border-0 text-right">Impuesto</th>
                  <th class="border-0 text-right">Total</th>
                  <th class="border-0 text-center" style="width: 50px;"></th>
                </tr>
              </thead>
              <tbody>
                <tr class="text-center text-muted">
                  <td colspan="7" class="py-4">
                    <i class="fas fa-inbox fa-2x mb-2 d-block"></i>
                    <small>No hay productos agregados</small>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>

          {{-- inputs ocultos para el backend --}}
          <div id="itemsHidden"></div>

        </div>
      </div>
    </div>

    {{-- ===================== --}}
    {{-- COLUMNA LATERAL --}}
    {{-- ===================== --}}
    <div class="col-lg-4 mb-4">

      {{-- DATOS DEL CLIENTE --}}
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-user"></i> Datos del cliente
          </h6>
        </div>
        <div class="card-body">
          {{-- Owner (opcional) --}}
          <div class="form-group">
            <label class="small font-weight-bold text-gray-700">Cliente (Owner) <span class="text-muted">(opcional)</span></label>
            <select name="owner_id" id="ownerSelect" class="form-control form-control-sm">
              <option value="">— Sin owner —</option>
              @foreach($owners as $o)
                <option value="{{ $o->id }}" 
                        data-nombre="{{ $o->nombre }} {{ $o->apellido_paterno ?? '' }}"
                        data-dni="{{ $o->dni ?? '' }}"
                        {{ old('owner_id')==$o->id ? 'selected':'' }}>
                  {{ $o->nombre }} {{ $o->apellido ?? '' }}
                </option>
              @endforeach
            </select>
            <small class="text-muted d-block mt-1">
              <i class="fas fa-info-circle"></i> Al seleccionar un owner, se autocompletarán los datos del cliente
            </small>
          </div>

          <div class="form-group">
            <label class="small font-weight-bold text-gray-700">Nombre / Razón social</label>
            <input type="text" class="form-control form-control-sm" name="cliente_nombre" value="{{ old('cliente_nombre') }}" placeholder="Opcional">
          </div>
          <div class="form-group mb-0">
            <label class="small font-weight-bold text-gray-700">Documento (DNI / RUC)</label>
            <input type="text" class="form-control form-control-sm" name="cliente_doc" value="{{ old('cliente_doc') }}" placeholder="Opcional">
          </div>
          <small class="text-muted d-block mt-2">
            <i class="fas fa-info-circle"></i> Los datos del cliente son opcionales
          </small>
        </div>
      </div>

      {{-- MÉTODO Y CANAL --}}
      <div class="card shadow mb-4">
        <div class="card-header py-3">
          <h6 class="m-0 font-weight-bold text-primary">
            <i class="fas fa-credit-card"></i> Pago y canal
          </h6>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label class="small font-weight-bold text-gray-700">Método de pago *</label>
            <select name="metodo_pago" class="form-control form-control-sm" required>
              <option value="">Seleccione…</option>
              @foreach($metodosPago as $mp)
                <option value="{{ $mp }}" {{ old('metodo_pago')===$mp ? 'selected':'' }}>
                  {{ ucfirst($mp) }}
                </option>
              @endforeach
            </select>
          </div>
          <div class="form-group">
            <label class="small font-weight-bold text-gray-700">Canal *</label>
            <select name="canal" class="form-control form-control-sm" required>
              <option value="">Seleccione…</option>
              @foreach($canales as $cn)
                <option value="{{ $cn }}" {{ old('canal')===$cn ? 'selected':'' }}>
                  {{ ucfirst($cn) }}
                </option>
              @endforeach
            </select>
          </div>
          
          {{-- ML FIELDS: Descuento y Código Promocional --}}
          <hr class="my-3">
          <div class="form-group">
            <label class="small font-weight-bold text-gray-700">
              <i class="fas fa-tag text-success"></i> Código Promocional
            </label>
            <input type="text" name="codigo_promocion" class="form-control form-control-sm" 
                   value="{{ old('codigo_promocion') }}" 
                   placeholder="Ej: VERANO2024">
            <small class="text-muted">Opcional: Código de promoción aplicado</small>
          </div>
          <div class="form-group mb-0">
            <label class="small font-weight-bold text-gray-700">
              <i class="fas fa-percent text-warning"></i> Descuento Aplicado (S/)
            </label>
            <input type="number" step="0.01" min="0" name="descuento_aplicado" 
                   class="form-control form-control-sm" 
                   value="{{ old('descuento_aplicado', 0) }}" 
                   placeholder="0.00">
            <small class="text-muted">Monto de descuento en soles</small>
          </div>
        </div>
      </div>

      {{-- RESUMEN DE VENTA --}}
      <div class="card shadow mb-4 border-left-success">
        <div class="card-header py-3 bg-success text-white">
          <h6 class="m-0 font-weight-bold">
            <i class="fas fa-calculator"></i> Resumen de venta
          </h6>
        </div>
        <div class="card-body">
          <div class="d-flex justify-content-between mb-2">
            <span class="text-gray-700">Subtotal:</span>
            <span class="font-weight-bold" id="subtotalSpan">S/ 0.00</span>
          </div>
          <div class="d-flex justify-content-between mb-3 pb-3 border-bottom">
            <span class="text-gray-700">Impuestos (IGV):</span>
            <span class="font-weight-bold" id="impuestosSpan">S/ 0.00</span>
          </div>
          <div class="d-flex justify-content-between align-items-center">
            <span class="h5 mb-0 text-gray-800">TOTAL:</span>
            <span class="h4 mb-0 text-success font-weight-bold" id="totalSpan">S/ 0.00</span>
          </div>
        </div>
        <div class="card-footer bg-transparent border-0 pt-0">
          <button type="submit" class="btn btn-success btn-block shadow-sm">
            <i class="fas fa-check-circle"></i> Registrar venta
          </button>
        </div>
      </div>

    </div>
  </div>
</form>

@endsection

@push('scripts')
<script src="{{ asset('js/sales/create.js') }}" defer></script>
@endpush
