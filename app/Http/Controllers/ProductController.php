<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Rules\MatchPassword;
use Illuminate\Http\Request;
use App\Http\Requests\StoreProductRequest;
use App\Http\Requests\UpdateProductRequest;
use App\Repositories\ProductRepository;
use App\Services\FileStorageService;
use App\Services\CacheService;

class ProductController extends Controller
{
    public function __construct(
        private ProductRepository $productRepository,
        private FileStorageService $fileStorage,
        private CacheService $cache
    ) {
        $this->middleware(['auth','verified','role:admin|vet']);
        // TEMPORALMENTE COMENTADO PARA DEBUG
        // $this->authorizeResource(Product::class, 'product');
    }

    public function index(Request $request)
    {
        $query = Product::with('proveedor');

        // Filtro: Stock crítico
        if ($request->boolean('solo_criticos')) {
            $query->whereColumn('existencias', '<=', 'stock_minimo');
        }

        // Filtro: Proveedor
        if ($request->filled('proveedor_id')) {
            $query->where('proveedor_id', $request->proveedor_id);
        }

        // Filtro ML: Categoría
        if ($request->filled('categoria')) {
            $query->where('categoria', $request->categoria);
        }

        // Filtro ML: Subcategoría
        if ($request->filled('subcategoria')) {
            $query->where('subcategoria', $request->subcategoria);
        }

        // Filtro ML: Especies
        if ($request->filled('especie')) {
            $query->where('especies_aplicables', 'LIKE', '%"' . $request->especie . '"%');
        }

        // Filtro ML: Estacional
        if ($request->filled('estacional')) {
            $query->where('estacional', $request->estacional === '1');
        }

        // Búsqueda por nombre o SKU
        if ($request->filled('buscar')) {
            $query->where(function($q) use ($request) {
                $q->where('nombre', 'LIKE', '%' . $request->buscar . '%')
                  ->orWhere('sku', 'LIKE', '%' . $request->buscar . '%');
            });
        }

        // DataTables maneja la paginación en el cliente
        $products = $query->orderBy('created_at', 'desc')->get();
        
        // Datos para filtros
        $proveedors = $this->productRepository->getProveedores();
        $categorias = Product::select('categoria')->distinct()->whereNotNull('categoria')->pluck('categoria');
        $subcategorias = Product::select('subcategoria')->distinct()->whereNotNull('subcategoria')->pluck('subcategoria');

        return view('products.productsList', compact('products', 'proveedors', 'categorias', 'subcategorias'));
    }

    public function create()
    {
        $proveedors = $this->productRepository->getProveedores();
        return view('products.newProduct', compact('proveedors'));
    }

    public function store(StoreProductRequest $request)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->fileStorage->storeFile(
                $request->file('foto'),
                'products'
            );
        }

        $this->productRepository->create($validated);
        $this->cache->forgetProductCache();

        return redirect()
            ->route('product.index')
            ->with('message','¡Inventario de nuevo producto registrado!');
    }

    public function show(Product $product)
    {
        $product = $this->productRepository->loadProveedor($product);
        return view('products.productShow', compact('product'));
    }

    public function edit(Product $product)
    {
        $proveedors = $this->productRepository->getProveedores();
        return view('products.productEdit', compact('product','proveedors'));
    }

    public function update(UpdateProductRequest $request, Product $product)
    {
        $validated = $request->validated();

        if ($request->hasFile('foto')) {
            $validated['foto'] = $this->fileStorage->replaceFile(
                $product->foto,
                $request->file('foto'),
                'products'
            );
        }

        $this->productRepository->update($product, $validated);
        $this->cache->forgetProductCache();

        return redirect()
            ->route('product.index')
            ->with('message','¡Inventario de producto actualizado!');
    }

    public function destroy(Request $request, Product $product)
    {
        $request->validate(['password' => ['required', new MatchPassword]]);

        if ($product->foto) {
            $this->fileStorage->deleteFile($product->foto);
        }

        $this->productRepository->delete($product);
        $this->cache->forgetProductCache();

        return redirect()
            ->route('product.index')
            ->with('message','¡Inventario de producto eliminado!');
    }
}
