@extends('layouts.sbadmin')

@push('styles')
<link rel="stylesheet" href="{{ asset('css/products/products-list.css') }}">
<link rel="stylesheet" type="text/css" href="{{ asset('libs/datatables/dataTables.bootstrap4.min.css') }}">
@endpush

@section('content')

@if(session('message'))
    <x-alert type="success">{{ session('message') }}</x-alert>
@endif

<div class="product-list card-shadow mb-4">
    <div class="card-header py-3 d-flex align-items-center justify-content-between">
        <h3 class="m-0 font-weight-bold text-primary d-flex align-items-center">
            <i class="fas fa-boxes mr-2"></i> Lista de productos
        </h3>
        @can('create', App\Models\Product::class)
            <a href="{{ route('product.create') }}" class="btn btn-primary btn-sm">
                <i class="fas fa-plus-circle mr-1"></i> Nuevo producto
            </a>
        @endcan
    </div>

    <div class="card-body">
        {{-- FILTROS RÁPIDOS --}}
        <div class="row mb-3">
            <div class="col-md-3">
                <label class="small font-weight-bold">Categoría</label>
                <select id="filterCategoria" class="form-control form-control-sm">
                    <option value="">Todas</option>
                    @foreach($categorias as $cat)
                        <option value="{{ $cat }}">{{ ucfirst($cat) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="small font-weight-bold">Subcategoría</label>
                <select id="filterSubcategoria" class="form-control form-control-sm">
                    <option value="">Todas</option>
                    @foreach($subcategorias as $sub)
                        <option value="{{ $sub }}">{{ ucfirst($sub) }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="small font-weight-bold">Especie</label>
                <select id="filterEspecie" class="form-control form-control-sm">
                    <option value="">Todas</option>
                    <option value="perro">Perro</option>
                    <option value="gato">Gato</option>
                    <option value="ave">Ave</option>
                    <option value="roedor">Roedor</option>
                </select>
            </div>
            <div class="col-md-3">
                <label class="small font-weight-bold">Proveedor</label>
                <select id="filterProveedor" class="form-control form-control-sm">
                    <option value="">Todos</option>
                    @foreach($proveedors as $prov)
                        <option value="{{ $prov->nombre }}">{{ $prov->nombre }}</option>
                    @endforeach
                </select>
            </div>
        </div>

        <div class="table-responsive">
            <table id="table" class="table table-striped table-bordered" style="width:100%">
                <thead>
                    <tr>
                        <th>ID</th>
                        <th>Foto</th>
                        <th>Nombre</th>
                        <th>SKU</th>
                        <th>Categoría</th>
                        <th>Proveedor</th>
                        <th>Stock</th>
                        <th>P. Compra</th>
                        <th>P. Venta</th>
                        <th>Estado</th>
                        <th>Acciones</th>
                    </tr>
                </thead>
                <tbody>
                    @foreach ($products as $product)
                    <tr>
                        <td>{{ $product->id }}</td>
                        
                        <td class="text-center">
                            @php
                                $defaultImage = asset('img/product/ProductDefault.png');
                                $imagePath = $product->foto_url ?? $defaultImage;
                            @endphp
                            <img src="{{ $imagePath }}" 
                                 class="product-avatar" 
                                 alt="{{ $product->nombre }}"
                                 onerror="this.onerror=null; this.src='{{ $defaultImage }}'">
                        </td>

                        <td class="text-nowrap">
                            <a class="btn btn-light btn-sm" href="{{ route('product.show', $product) }}" 
                               title="Ver detalle" data-toggle="tooltip">
                                <i class="fas fa-box mr-1"></i>{{ $product->nombre }}
                            </a>
                        </td>

                        <td>{{ $product->sku ?? '—' }}</td>

                        <td>
                            @if($product->categoria)
                                <span class="badge badge-warning">{{ ucfirst($product->categoria) }}</span>
                            @endif
                            @if($product->especies_aplicables)
                                @php
                                    $especies = json_decode($product->especies_aplicables, true) ?? [];
                                    $iconMap = [
                                        'perro' => 'fa-dog text-primary',
                                        'gato' => 'fa-cat text-info',
                                        'ave' => 'fa-dove text-success',
                                        'roedor' => 'fa-mouse text-secondary'
                                    ];
                                @endphp
                                <div class="mt-1">
                                    @foreach($especies as $especie)
                                        @php $icon = $iconMap[$especie] ?? 'fa-paw'; @endphp
                                        <i class="fas {{ $icon }}" title="{{ ucfirst($especie) }}" data-toggle="tooltip"></i>
                                    @endforeach
                                </div>
                            @endif
                        </td>

                        <td>{{ optional($product->proveedor)->nombre ?? '—' }}</td>

                        <td class="text-center">
                            @php
                                $stockCritico = $product->existencias <= ($product->stock_minimo ?? 0);
                            @endphp
                            <x-badge :type="$stockCritico ? 'danger' : 'success'">
                                {{ $product->existencias }}
                            </x-badge>
                        </td>

                        <td class="text-right">S/ {{ number_format($product->precio_compra, 2) }}</td>
                        <td class="text-right">S/ {{ number_format($product->precio_venta, 2) }}</td>

                        <td class="text-center">
                            <x-badge :type="$product->activo ? 'primary' : 'secondary'">
                                {{ $product->activo ? 'Activo' : 'Inactivo' }}
                            </x-badge>
                        </td>

                        <td class="text-center text-nowrap">
                            <a class="btn btn-info btn-sm" href="{{ route('product.show', $product) }}" 
                               title="Ver" data-toggle="tooltip">
                                <i class="fas fa-eye"></i>
                            </a>

                            @can('update', $product)
                                <a class="btn btn-warning btn-sm" href="{{ route('product.edit', $product) }}" 
                                   title="Editar" data-toggle="tooltip">
                                    <i class="fas fa-edit"></i>
                                </a>
                            @endcan

                            @can('delete', $product)
                                <a class="btn btn-danger btn-sm" href="#" data-toggle="modal"
                                   data-target="#deleteModal{{$product->id}}" title="Eliminar">
                                    <i class="fas fa-trash"></i>
                                </a>
                            @endcan
                        </td>
                    </tr>

                    {{-- Modal Eliminar --}}
                    @can('delete', $product)
                    <div class="modal fade" id="deleteModal{{$product->id}}" tabindex="-1" role="dialog">
                        <div class="modal-dialog" role="document">
                            <div class="modal-content">
                                <div class="modal-header">
                                    <h5 class="modal-title">
                                        <i class="fas fa-exclamation-triangle text-danger"></i> Confirmar eliminación
                                    </h5>
                                    <button class="close" type="button" data-dismiss="modal">
                                        <span>×</span>
                                    </button>
                                </div>
                                <div class="modal-body">
                                    <p>¿Está seguro de eliminar el producto <strong>{{ $product->nombre }}</strong>?</p>
                                    <form method="POST" action="{{ route('product.destroy', $product) }}">
                                        @csrf
                                        @method('DELETE')
                                        <div class="form-group">
                                            <label class="small font-weight-bold">Ingrese su contraseña:</label>
                                            <input type="password" name="password" class="form-control" required>
                                        </div>
                                        @foreach ($errors->all() as $error)
                                            <div class="alert alert-danger small">{{ $error }}</div>
                                        @endforeach
                                        <div class="text-right">
                                            <button class="btn btn-secondary" type="button" data-dismiss="modal">
                                                <i class="fas fa-times"></i> Cancelar
                                            </button>
                                            <button class="btn btn-danger" type="submit">
                                                <i class="fas fa-trash-alt"></i> Eliminar
                                            </button>
                                        </div>
                                    </form>
                                </div>
                            </div>
                        </div>
                    </div>
                    @endcan
                    @endforeach
                </tbody>
            </table>
        </div>
    </div>
</div>

@endsection

@push('scripts')
<script src="{{ asset('libs/datatables/jquery.dataTables.min.js') }}"></script>
<script src="{{ asset('libs/datatables/dataTables.bootstrap4.min.js') }}"></script>
<script src="{{ asset('js/products/products-list.js') }}"></script>
@endpush
