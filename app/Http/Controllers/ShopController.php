<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class ShopController extends Controller
{
    /**
     * Mostrar catálogo de productos para clientes
     */
    public function index(Request $request)
    {
        $query = Product::select([
                'id', 'nombre', 'descripcion', 'precio_venta', 
                'existencias', 'foto', 'sku', 'unidad', 'impuesto', 'activo',
                'descuento_porcentaje', 'fecha_fin_descuento'
            ])
            ->where('activo', 1)
            ->where('existencias', '>', 0);

        // Búsqueda
        if ($request->filled('search')) {
            $query->where('nombre', 'like', "%{$request->search}%");
        }

        // Filtro de descuentos
        if ($request->filled('con_descuento')) {
            $query->where('descuento_porcentaje', '>', 0)
                  ->where(function($q) {
                      $q->whereNull('fecha_fin_descuento')
                        ->orWhere('fecha_fin_descuento', '>=', now());
                  });
        }

        // Ordenamiento
        $sort = $request->get('sort', 'nombre');
        if ($sort === 'precio_asc') {
            $query->orderBy('precio_venta', 'asc');
        } elseif ($sort === 'precio_desc') {
            $query->orderBy('precio_venta', 'desc');
        } else {
            $query->orderBy('nombre', 'asc');
        }

        $products = $query->paginate(12);

        return view('shop.index', compact('products'));
    }

    /**
     * Mostrar detalle de un producto
     */
    public function show(Product $product)
    {
        if (!$product->activo || $product->existencias <= 0) {
            abort(404, 'Producto no disponible');
        }
        
        // Productos relacionados (del mismo tipo o similares)
        $related = Product::select(['id', 'nombre', 'precio_venta', 'existencias', 'foto'])
            ->where('activo', 1)
            ->where('existencias', '>', 0)
            ->where('id', '!=', $product->id)
            ->inRandomOrder()
            ->limit(4)
            ->get();

        return view('shop.show', compact('product', 'related'));
    }
}
