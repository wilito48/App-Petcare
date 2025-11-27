@extends('layouts.sbadmin')

@section('page-title', 'Carrito')

@section('content')

<div class="d-flex align-items-center mb-4">
  <div class="bg-gradient-primary rounded-circle p-2 mr-3 shadow-sm" style="width:40px; height:40px; display:flex; align-items:center; justify-content:center;">
    <i class="fas fa-shopping-cart fa-lg text-white"></i>
  </div>
  <h1 class="h4 text-dark mb-0 font-weight-bold">Mi Carrito de Compras</h1>
</div>

<div class="row">
  <div class="col-lg-8">
    <div class="card shadow-sm border-0 mb-4">
      <div class="card-header bg-white border-bottom">
        <h5 class="mb-0 font-weight-bold">Productos en el Carrito</h5>
      </div>
      <div class="card-body" id="cart-items-container">
        <div class="text-center py-5">
          <div class="spinner-border text-primary" role="status">
            <span class="sr-only">Cargando...</span>
          </div>
        </div>
      </div>
    </div>
  </div>

  <div class="col-lg-4">
    <div class="card shadow-sm border-0 sticky-top" style="top: 20px;">
      <div class="card-header bg-primary text-white">
        <h5 class="mb-0 font-weight-bold">Resumen del Pedido</h5>
      </div>
      <div class="card-body">
        <div class="d-flex justify-content-between mb-2">
          <span>Subtotal:</span>
          <span class="font-weight-bold" id="cart-subtotal">S/ 0.00</span>
        </div>
        <div class="d-flex justify-content-between mb-2">
          <span>IGV (18%):</span>
          <span class="font-weight-bold" id="cart-tax">S/ 0.00</span>
        </div>
        <hr>
        <div class="d-flex justify-content-between mb-3">
          <span class="h5 mb-0">Total:</span>
          <span class="h5 mb-0 text-success font-weight-bold" id="cart-total">S/ 0.00</span>
        </div>
        
        <a href="{{ route('orders.create') }}" id="checkout-btn" class="btn btn-success btn-block btn-lg font-weight-bold" disabled>
          <i class="fas fa-credit-card mr-2"></i> Proceder al Pago
        </a>
        
        <a href="{{ route('shop.index') }}" class="btn btn-outline-primary btn-block mt-2">
          <i class="fas fa-arrow-left mr-2"></i> Seguir Comprando
        </a>
        
        <button id="clear-cart-btn" class="btn btn-outline-danger btn-block btn-sm mt-3">
          <i class="fas fa-trash mr-2"></i> Vaciar Carrito
        </button>
      </div>
    </div>
  </div>
</div>

{{-- Template para items del carrito --}}
<template id="cart-item-template">
  <div class="cart-item border-bottom pb-3 mb-3">
    <div class="row align-items-center">
      <div class="col-md-2 text-center">
        <img src="" class="item-image img-fluid rounded" alt="" style="max-height: 80px;">
      </div>
      <div class="col-md-4">
        <h6 class="item-name font-weight-bold mb-1"></h6>
        <div class="item-price-container">
            <p class="item-price text-muted small mb-0"></p>
        </div>
      </div>
      <div class="col-md-3">
        <div class="input-group input-group-sm">
          <div class="input-group-prepend">
            <button class="btn btn-outline-secondary btn-decrease" type="button">
              <i class="fas fa-minus"></i>
            </button>
          </div>
          <input type="number" class="form-control text-center item-quantity" value="1" min="1" readonly>
          <div class="input-group-append">
            <button class="btn btn-outline-secondary btn-increase" type="button">
              <i class="fas fa-plus"></i>
            </button>
          </div>
        </div>
      </div>
      <div class="col-md-2 text-right">
        <span class="item-subtotal font-weight-bold text-success"></span>
      </div>
      <div class="col-md-1 text-right">
        <button class="btn btn-sm btn-danger btn-remove">
          <i class="fas fa-trash"></i>
        </button>
      </div>
    </div>
  </div>
</template>

{{-- Template para carrito vacío --}}
<template id="empty-cart-template">
  <div class="text-center py-5">
    <i class="fas fa-shopping-cart fa-4x text-muted mb-3"></i>
    <h5 class="text-muted">Tu carrito está vacío</h5>
    <p class="text-muted">Agrega productos desde la tienda</p>
    <a href="{{ route('shop.index') }}" class="btn btn-primary">
      <i class="fas fa-shopping-bag mr-2"></i> Ir a la Tienda
    </a>
  </div>
</template>

@endsection

@push('scripts')
<script src="{{ asset('js/shop/cart.js') }}"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    loadCart();
});
</script>
@endpush
