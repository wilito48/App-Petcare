<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Sale;
use App\Models\SaleItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Mail;
use App\Mail\OrderStatusChanged;

class OrderController extends Controller
{
    public function __construct()
    {
        $this->middleware(['auth', 'verified', 'role:admin|vet']);
    }

    /**
     * Mostrar lista de pedidos (admin/vet)
     */
    public function index(Request $request)
    {
        $query = Order::with(['owner.user', 'items'])
            ->orderBy('created_at', 'desc');

        // Filtro por estado
        if ($request->filled('estado')) {
            $query->where('estado', $request->estado);
        }

        // Filtro por método de pago
        if ($request->filled('metodo_pago')) {
            $query->where('metodo_pago', $request->metodo_pago);
        }

        $orders = $query->paginate(20);

        return view('admin.orders.index', compact('orders'));
    }

    /**
     * Mostrar detalle de pedido
     */
    public function show(Order $order)
    {
        $order->load(['owner.user', 'items.product']);
        
        return view('admin.orders.show', compact('order'));
    }

    /**
     * Aprobar pedido y convertir en venta
     */
    public function approve(Order $order)
    {
        if ($order->estado !== 'pago_enviado' && $order->estado !== 'pendiente') {
            return back()->withErrors(['error' => 'Solo se pueden aprobar pedidos pendientes o con pago enviado.']);
        }

        try {
            DB::transaction(function () use ($order) {
                // Verificar stock
                foreach ($order->items as $item) {
                    $product = Product::lockForUpdate()->findOrFail($item->product_id);
                    
                    if ($product->existencias < $item->cantidad) {
                        throw new \Exception("Stock insuficiente para {$product->nombre}");
                    }
                }

                // Crear venta
                $sale = Sale::create([
                    'user_id' => auth()->id(),
                    'owner_id' => $order->owner_id,
                    'cliente_nombre' => $order->owner->nombre . ' ' . $order->owner->apellido_paterno,
                    'cliente_doc' => $order->owner->dni,
                    'subtotal' => $order->subtotal,
                    'impuestos' => $order->impuestos,
                    'total' => $order->total,
                    'metodo_pago' => $order->metodo_pago === 'tienda' ? 'efectivo' : $order->metodo_pago,
                    'canal' => 'online',
                    'estado' => 'PENDIENTE_ENTREGA', // Pendiente de que el cliente recoja
                ]);

                // Crear items de venta y descontar stock
                foreach ($order->items as $item) {
                    SaleItem::create([
                        'sale_id' => $sale->id,
                        'product_id' => $item->product_id,
                        'descripcion' => $item->descripcion,
                        'unidad' => 'unidad',
                        'precio_unitario' => $item->precio_unitario,
                        'impuesto_pct' => $item->impuesto_pct,
                        'cantidad' => $item->cantidad,
                        'impuesto_monto' => ($item->subtotal * $item->impuesto_pct / 100),
                        'total_linea' => $item->subtotal,
                    ]);

                    // Descontar stock
                    $product = Product::findOrFail($item->product_id);
                    $product->decrement('existencias', $item->cantidad);
                }

                // Actualizar estado del pedido
                $order->update(['estado' => 'aprobado']);

                // Enviar email al cliente
                Mail::to($order->owner->correo)->send(new OrderStatusChanged($order));
            });

            return redirect()->route('admin.orders.show', $order)
                ->with('message', '¡Pedido aprobado y venta creada exitosamente!');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al aprobar pedido: ' . $e->getMessage()]);
        }
    }

    /**
     * Rechazar pedido
     */
    public function reject(Request $request, Order $order)
    {
        $request->validate([
            'motivo_rechazo' => 'required|string|max:500',
        ]);

        if ($order->estado === 'aprobado' || $order->estado === 'completado') {
            return back()->withErrors(['error' => 'No se puede rechazar un pedido ya aprobado o completado.']);
        }

        try {
            DB::transaction(function () use ($order, $request) {
                $order->update([
                    'estado' => 'rechazado',
                    'motivo_rechazo' => $request->motivo_rechazo,
                ]);

                // Enviar email al cliente
                Mail::to($order->owner->correo)->send(new OrderStatusChanged($order));
            });

            return redirect()->route('admin.orders.show', $order)
                ->with('message', 'Pedido rechazado correctamente.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al rechazar pedido: ' . $e->getMessage()]);
        }
    }
}
