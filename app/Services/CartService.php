<?php

namespace App\Services;

use App\Models\Product;
use Illuminate\Support\Facades\Session;
use Illuminate\Validation\ValidationException;

class CartService
{
    /**
     * Obtiene el contenido del carrito enriquecido con datos del producto
     */
    public function getCartContent(): array
    {
        $cart = Session::get('cart', []);
        $items = [];
        $total = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::select([
                    'id',
                    'nombre',
                    'precio_venta',
                    'activo',
                    'existencias',
                    'foto',
                    // ⚠ Necesarios para calcular el descuento
                    'descuento_porcentaje',
                    'fecha_fin_descuento',
                ])
                ->find($productId);

            // Solo incluir si el producto existe, está activo y tiene stock suficiente
            if ($product && $product->activo && $product->existencias >= $quantity) {
                // Usar precio final (con descuento si aplica)
                $precioUnitario = $product->precio_final; // accessor en el modelo
                $subtotal = $precioUnitario * $quantity;
                
                $items[] = [
                    'product_id'      => $product->id,
                    'nombre'          => $product->nombre,
                    'precio'          => (float) $precioUnitario,               // precio que se cobra
                    'precio_original' => (float) $product->precio_venta,       // para tachado
                    'tiene_descuento' => (bool) $product->tiene_descuento,     // accessor
                    'descuento_pct'   => $product->tiene_descuento ? (float) $product->descuento_porcentaje : 0,
                    'cantidad'        => $quantity,
                    'subtotal'        => (float) $subtotal,
                    'foto'            => $product->foto,
                ];
                $total += $subtotal;
            }
        }

        return [
            'items' => $items,
            'total' => (float) $total,
        ];
    }

    /**
     * Agrega un producto al carrito
     */
    public function add(int $productId, int $quantity): array
    {
        $product = Product::select(['id', 'nombre', 'precio_venta', 'activo', 'existencias'])
            ->findOrFail($productId);

        if (!$product->activo || $product->existencias < $quantity) {
            throw ValidationException::withMessages(['error' => 'Producto no disponible o sin stock suficiente']);
        }

        $cart = Session::get('cart', []);
        $currentQty = $cart[$product->id] ?? 0;
        $newQty = $currentQty + $quantity;

        if ($newQty > $product->existencias) {
            throw ValidationException::withMessages(['error' => 'No hay suficiente stock disponible para la cantidad total solicitada']);
        }

        $cart[$product->id] = $newQty;
        Session::put('cart', $cart);

        return [
            'success'    => true,
            'message'    => 'Producto agregado al carrito',
            'cart_count' => count($cart),
        ];
    }

    /**
     * Actualiza la cantidad de un producto en el carrito
     */
    public function update(int $productId, int $quantity): array
    {
        $cart = Session::get('cart', []);

        if ($quantity == 0) {
            unset($cart[$productId]);
        } else {
            $product = Product::findOrFail($productId);
            
            if ($quantity > $product->existencias) {
                throw ValidationException::withMessages(['error' => 'No hay suficiente stock disponible']);
            }

            $cart[$productId] = $quantity;
        }

        Session::put('cart', $cart);

        return [
            'success' => true,
            'message' => 'Carrito actualizado',
        ];
    }

    /**
     * Elimina un producto del carrito
     */
    public function remove(int $productId): array
    {
        $cart = Session::get('cart', []);
        unset($cart[$productId]);
        Session::put('cart', $cart);

        return [
            'success' => true,
            'message' => 'Producto eliminado del carrito',
        ];
    }

    /**
     * Vacía el carrito
     */
    public function clear(): array
    {
        Session::forget('cart');

        return [
            'success' => true,
            'message' => 'Carrito vaciado',
        ];
    }
}
