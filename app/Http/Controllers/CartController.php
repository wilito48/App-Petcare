<?php

namespace App\Http\Controllers;

use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class CartController extends Controller
{
    public function __construct(
        private CartService $cartService
    ) {}

    /**
     * Mostrar carrito de compras
     */
    public function index()
    {
        return view('cart.index');
    }

    /**
     * Obtener items del carrito (API para JavaScript)
     */
    public function getItems(Request $request)
    {
        $data = $this->cartService->getCartContent();
        return response()->json($data);
    }

    /**
     * Agregar producto al carrito
     */
    public function add(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'cantidad' => 'required|integer|min:1',
        ]);

        try {
            $result = $this->cartService->add(
                $request->product_id,
                $request->cantidad
            );
            return response()->json($result);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Actualizar cantidad de un producto
     */
    public function update(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
            'cantidad' => 'required|integer|min:0',
        ]);

        try {
            $result = $this->cartService->update(
                $request->product_id,
                $request->cantidad
            );
            return response()->json($result);
        } catch (ValidationException $e) {
            return response()->json([
                'success' => false,
                'message' => $e->getMessage(),
            ], 400);
        }
    }

    /**
     * Eliminar producto del carrito
     */
    public function remove(Request $request)
    {
        $request->validate([
            'product_id' => 'required|exists:products,id',
        ]);

        $result = $this->cartService->remove($request->product_id);
        return response()->json($result);
    }

    /**
     * Vaciar carrito
     */
    public function clear(Request $request)
    {
        $result = $this->cartService->clear();
        return response()->json($result);
    }
}
