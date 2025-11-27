<?php

namespace App\Services;

use App\Models\Product;
use App\Repositories\OrderRepository;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderCreated;
use App\Mail\NewOrderNotification;
use App\Models\User;

class OrderService
{
    protected $orderRepository;

    public function __construct(OrderRepository $orderRepository)
    {
        $this->orderRepository = $orderRepository;
    }

    /**
     * Prepara los datos para el checkout (cálculos y validación de stock)
     */
    public function prepareCheckoutData(array $cart)
    {
        $items = [];
        $subtotal = 0;

        foreach ($cart as $productId => $quantity) {
            $product = Product::find($productId);
            
            if ($product && $product->activo && $product->existencias >= $quantity) {
                // Usar precio final (con descuento si aplica)
                $precioUnitario = $product->precio_final;
                $itemSubtotal = $precioUnitario * $quantity;
                
                $items[] = [
                    'product' => $product,
                    'cantidad' => $quantity,
                    'precio_unitario' => $precioUnitario, // Agregamos precio unitario explícito
                    'subtotal' => $itemSubtotal,
                ];
                $subtotal += $itemSubtotal;
            }
        }

        if (empty($items)) {
            return null;
        }

        $impuestos = $subtotal * 0.18; // IGV 18%
        $total = $subtotal + $impuestos;

        return compact('items', 'subtotal', 'impuestos', 'total');
    }

    /**
     * Crea la orden, items, maneja stock y envía notificaciones
     */
    public function createOrder($user, array $cart, array $requestData, $paymentProofFile = null)
    {
        return DB::transaction(function () use ($user, $cart, $requestData, $paymentProofFile) {
            // 1. Recalcular y validar stock (bloqueo pesimista)
            $subtotal = 0;
            $itemsData = [];

            foreach ($cart as $productId => $quantity) {
                $product = Product::lockForUpdate()->findOrFail($productId);
                
                if (!$product->activo || $product->existencias < $quantity) {
                    throw new \Exception("Producto {$product->nombre} no disponible o stock insuficiente.");
                }

                // Descontar stock (opcional, dependiendo de la lógica de negocio, aquí asumimos que se descuenta al confirmar)
                // $product->decrement('existencias', $quantity); 

                // Usar precio final (con descuento si aplica)
                $precioFinal = $product->precio_final;
                $itemSubtotal = $precioFinal * $quantity;
                $subtotal += $itemSubtotal;
                
                $itemsData[] = [
                    'product' => $product,
                    'cantidad' => $quantity,
                    'precio_unitario' => $precioFinal,
                    'impuesto_pct' => $product->impuesto,
                    'subtotal' => $itemSubtotal,
                ];
            }

            $impuestos = $subtotal * 0.18;
            $total = $subtotal + $impuestos;

            // 2. Crear Orden
            $orderData = [
                'owner_id' => $user->owner->id,
                'estado' => $requestData['metodo_pago'] === 'tienda' ? 'pendiente' : 'pago_enviado',
                'metodo_pago' => $requestData['metodo_pago'],
                'subtotal' => $subtotal,
                'impuestos' => $impuestos,
                'total' => $total,
                'notas' => $requestData['notas'] ?? null,
            ];

            $order = $this->orderRepository->create($orderData);

            // 3. Subir comprobante si existe
            if ($paymentProofFile) {
                $path = $paymentProofFile->store('comprobantes', 'public');
                $this->orderRepository->update($order, ['comprobante_pago' => $path]);
            }

            // 4. Crear Items
            foreach ($itemsData as $item) {
                $this->orderRepository->createItem([
                    'order_id' => $order->id,
                    'product_id' => $item['product']->id,
                    'descripcion' => $item['product']->nombre,
                    'cantidad' => $item['cantidad'],
                    'precio_unitario' => $item['precio_unitario'],
                    'impuesto_pct' => $item['impuesto_pct'],
                    'subtotal' => $item['subtotal'],
                ]);
            }

            // 5. Enviar Notificaciones
            $this->notifyOrderCreated($order, $user);

            return $order;
        });
    }

    /**
     * Envía correos de confirmación
     */
    protected function notifyOrderCreated($order, $user)
    {
        // Email al cliente
        Mail::to($user->email)->send(new OrderCreated($order));
        
        // Email a los administradores
        $admins = User::role('admin')->get();
        foreach ($admins as $admin) {
            Mail::to($admin->email)->send(new NewOrderNotification($order));
        }
    }
}
