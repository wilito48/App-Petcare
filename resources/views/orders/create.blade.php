@extends('layouts.sbadmin')
@section('page-title', 'Checkout')
@section('content')

<div class="d-flex align-items-center mb-4">
  <div class="bg-gradient-success rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
    <i class="fas fa-credit-card fa-lg text-white"></i>
  </div>
  <h1 class="h4 text-dark mb-0 font-weight-bold">Finalizar Pedido</h1>
</div>

@if($errors->any())
  <div class="alert alert-danger alert-dismissible fade show">
    <strong>Error:</strong>
    <ul class="mb-0">
      @foreach($errors->all() as $error)
        <li>{{ $error }}</li>
      @endforeach
    </ul>
    <button type="button" class="close" data-dismiss="alert">&times;</button>
  </div>
@endif

<form action="{{ route('orders.store') }}" method="POST" enctype="multipart/form-data">
  @csrf
  
  <div class="row">
    {{-- Resumen del Pedido --}}
    <div class="col-lg-7">
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-white border-bottom">
          <h5 class="mb-0 font-weight-bold">Resumen del Pedido</h5>
        </div>
        <div class="card-body">
          <div class="table-responsive">
            <table class="table table-sm">
              <thead>
                <tr>
                  <th>Producto</th>
                  <th class="text-center">Cantidad</th>
                  <th class="text-right">Precio</th>
                  <th class="text-right">Subtotal</th>
                </tr>
              </thead>
              <tbody>
                @foreach($items as $item)
                  <tr>
                    <td>
                      <strong>{{ $item['product']->nombre }}</strong><br>
                      <small class="text-muted">SKU: {{ $item['product']->sku }}</small>
                    </td>
                    <td class="text-center">{{ $item['cantidad'] }}</td>
                    <td class="text-right">S/ {{ number_format($item['product']->precio_venta, 2) }}</td>
                    <td class="text-right font-weight-bold">S/ {{ number_format($item['subtotal'], 2) }}</td>
                  </tr>
                  {{-- Hidden inputs para enviar al backend --}}
                  <input type="hidden" name="items[{{ $loop->index }}][product_id]" value="{{ $item['product']->id }}">
                  <input type="hidden" name="items[{{ $loop->index }}][cantidad]" value="{{ $item['cantidad'] }}">
                @endforeach
              </tbody>
              <tfoot>
                <tr>
                  <td colspan="3" class="text-right"><strong>Subtotal:</strong></td>
                  <td class="text-right">S/ {{ number_format($subtotal, 2) }}</td>
                </tr>
                <tr>
                  <td colspan="3" class="text-right"><strong>IGV (18%):</strong></td>
                  <td class="text-right">S/ {{ number_format($impuestos, 2) }}</td>
                </tr>
                <tr class="table-success">
                  <td colspan="3" class="text-right"><strong>TOTAL:</strong></td>
                  <td class="text-right"><strong class="h5 mb-0">S/ {{ number_format($total, 2) }}</strong></td>
                </tr>
              </tfoot>
            </table>
          </div>
        </div>
      </div>
    </div>

    {{-- Método de Pago --}}
    <div class="col-lg-5">
      <div class="card shadow-sm border-0 mb-4">
        <div class="card-header bg-primary text-white">
          <h5 class="mb-0 font-weight-bold">Método de Pago</h5>
        </div>
        <div class="card-body">
          <div class="form-group">
            <label class="font-weight-bold">Selecciona cómo deseas pagar:</label>
            
            <div class="custom-control custom-radio mb-2">
              <input type="radio" id="pago_tienda" name="metodo_pago" value="tienda" class="custom-control-input" checked>
              <label class="custom-control-label" for="pago_tienda">
                <i class="fas fa-store mr-2"></i> Pagar en Tienda
                <small class="d-block text-muted">Paga cuando recojas tu pedido</small>
              </label>
            </div>

            <div class="custom-control custom-radio mb-2">
              <input type="radio" id="pago_yape" name="metodo_pago" value="yape" class="custom-control-input">
              <label class="custom-control-label" for="pago_yape">
                <i class="fas fa-mobile-alt mr-2"></i> Yape
                <small class="d-block text-muted">Transferencia por Yape</small>
              </label>
            </div>

            <div class="custom-control custom-radio mb-2">
              <input type="radio" id="pago_plin" name="metodo_pago" value="plin" class="custom-control-input">
              <label class="custom-control-label" for="pago_plin">
                <i class="fas fa-mobile-alt mr-2"></i> Plin
                <small class="d-block text-muted">Transferencia por Plin</small>
              </label>
            </div>
          </div>

          {{-- Instrucciones Yape/Plin --}}
          <div id="payment-instructions" class="alert alert-info" style="display:none;">
            <h6 class="font-weight-bold"><i class="fas fa-info-circle mr-2"></i> Instrucciones de Pago</h6>
            <p class="mb-2">Realiza la transferencia a:</p>
            <div class="bg-white p-3 rounded text-center mb-3">
              <p class="mb-1"><strong>Número:</strong></p>
              <h4 class="text-primary font-weight-bold">{{ env('YAPE_PHONE', '999-999-999') }}</h4>
              <p class="mb-0 small text-muted">{{ env('YAPE_NAME', 'Petcare') }}</p>
            </div>
            <p class="mb-2"><strong>Monto a transferir:</strong> <span class="text-success font-weight-bold">S/ {{ number_format($total, 2) }}</span></p>
            <p class="small text-muted mb-0">Después de realizar el pago, sube tu comprobante abajo.</p>
          </div>

          {{-- Subir Comprobante --}}
          <div id="comprobante-section" class="form-group" style="display:none;">
            <label class="font-weight-bold">Comprobante de Pago *</label>
            <input type="file" name="comprobante_pago" class="form-control-file" accept="image/*">
            <small class="form-text text-muted">Sube una captura de pantalla de tu transferencia (JPG, PNG)</small>
          </div>

          {{-- Notas Adicionales --}}
          <div class="form-group">
            <label class="font-weight-bold">Notas Adicionales (Opcional)</label>
            <textarea name="notas" class="form-control" rows="3" placeholder="Ej: Entregar en la tarde, etc.">{{ old('notas') }}</textarea>
          </div>

          <button type="submit" class="btn btn-success btn-block btn-lg font-weight-bold">
            <i class="fas fa-check-circle mr-2"></i> Confirmar Pedido
          </button>

          <a href="{{ route('cart.index') }}" class="btn btn-outline-secondary btn-block mt-2">
            <i class="fas fa-arrow-left mr-2"></i> Volver al Carrito
          </a>
        </div>
      </div>
    </div>
  </div>
</form>

@endsection

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const radios = document.querySelectorAll('input[name="metodo_pago"]');
    const instructions = document.getElementById('payment-instructions');
    const comprobanteSection = document.getElementById('comprobante-section');

    radios.forEach(radio => {
        radio.addEventListener('change', function() {
            if (this.value === 'yape' || this.value === 'plin') {
                instructions.style.display = 'block';
                comprobanteSection.style.display = 'block';
            } else {
                instructions.style.display = 'none';
                comprobanteSection.style.display = 'none';
            }
        });
    });
});
</script>
@endpush
