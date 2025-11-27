<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Http\Requests\StoreOrderRequest;
use App\Repositories\OrderRepository;
use App\Services\OrderService;
use Illuminate\Http\Request;

class OrderController extends Controller
{
    protected $orderRepository;
    protected $orderService;

    public function __construct(OrderRepository $orderRepository, OrderService $orderService)
    {
        $this->middleware(['auth', 'verified']);
        $this->authorizeResource(Order::class, 'order');
        $this->orderRepository = $orderRepository;
        $this->orderService = $orderService;
    }

    /**
     * Mostrar pedidos del cliente
     */
    public function index()
    {
        $user = auth()->user();
        
        if (!$user->owner) {
            return redirect()->route('dashboard')
                ->with('error', 'Debes completar tu perfil de cliente primero.');
        }

        $orders = $this->orderRepository->getByOwner($user->owner->id);

        return view('orders.index', compact('orders'));
    }

    /**
     * Mostrar formulario de checkout
     */
    public function create(Request $request)
    {
        $user = auth()->user();
        
        if (!$user->owner) {
            return redirect()->route('dashboard')
                ->with('error', 'Debes completar tu perfil de cliente primero.');
        }

        $cart = $request->session()->get('cart', []);
        
        if (empty($cart)) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $checkoutData = $this->orderService->prepareCheckoutData($cart);

        if (!$checkoutData) {
            return redirect()->route('cart.index')
                ->with('error', 'Algunos productos ya no están disponibles.');
        }

        return view('orders.create', $checkoutData);
    }

    /**
     * Crear pedido
     */
    public function store(StoreOrderRequest $request)
    {
        $user = auth()->user();
        
        if (!$user->owner) {
            return back()->withErrors(['error' => 'Debes completar tu perfil de cliente primero.']);
        }

        $cart = $request->session()->get('cart', []);
        
        if (empty($cart)) {
            return back()->withErrors(['error' => 'Tu carrito está vacío.']);
        }

        try {
            $this->orderService->createOrder(
                $user, 
                $cart, 
                $request->validated(), 
                $request->file('comprobante_pago')
            );

            // Limpiar carrito (ya se hace en el servicio, pero aseguramos sesión aquí si fuera necesario, 
            // aunque el servicio no tiene acceso directo a la sesión HTTP, así que lo hacemos aquí)
            $request->session()->forget('cart');

            return redirect()->route('orders.index')
                ->with('message', '¡Pedido creado exitosamente! Te contactaremos pronto.');
                
        } catch (\Exception $e) {
            return back()->withErrors(['error' => 'Error al crear el pedido: ' . $e->getMessage()]);
        }
    }

    /**
     * Mostrar detalle de pedido
     */
    public function show(Order $order)
    {
        $this->authorize('view', $order);
        
        $order->load('items.product', 'owner');
        
        return view('orders.show', compact('order'));
    }
}
