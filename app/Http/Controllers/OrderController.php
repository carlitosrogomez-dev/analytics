<?php

namespace App\Http\Controllers;

use App\Models\Exception as ExceptionRecord;
use App\Models\Order;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;
use RuntimeException;
use Throwable;

class OrderController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request): View
    {
        $orders = $request->user()
            ->orders()
            ->with('items.product')
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }

    public function show(Request $request, Order $order): View
    {
        if ($order->user_id !== $request->user()->id && ! $request->user()->is_admin) {
            abort(403);
        }

        $order->load('items.product');

        return view('orders.show', compact('order'));
    }

    public function checkout(Request $request): View|RedirectResponse
    {
        $user = $request->user();
        $cart = $user->getOrCreateCart();
        $cart->load('items.product.category');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío. Añade productos antes de finalizar la compra.');
        }

        $this->analytics->trackCheckoutStart($cart);

        return view('orders.checkout', compact('cart', 'user'));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $cart = $user->getOrCreateCart();
        $cart->load('items.product');

        if ($cart->items->isEmpty()) {
            return redirect()->route('cart.index')
                ->with('error', 'Tu carrito está vacío.');
        }

        $validated = $request->validate([
            'shipping_name' => ['required', 'string', 'max:255'],
            'shipping_email' => ['required', 'email', 'max:255'],
            'shipping_phone' => ['nullable', 'string', 'max:30'],
            'shipping_address' => ['required', 'string', 'max:255'],
            'shipping_city' => ['required', 'string', 'max:100'],
            'shipping_postal_code' => ['required', 'string', 'max:20'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ]);

        try {
            $order = DB::transaction(function () use ($user, $cart, $validated): Order {
                $total = 0;
                $orderItemsData = [];

                foreach ($cart->items as $cartItem) {
                    $product = Product::query()
                        ->whereKey($cartItem->product_id)
                        ->lockForUpdate()
                        ->first();

                    if (! $product || ! $product->is_active) {
                        throw new RuntimeException("El producto {$cartItem->product?->name} ya no está disponible.");
                    }

                    if ($product->stock < $cartItem->quantity) {
                        throw new RuntimeException("Stock insuficiente para {$product->name}. Disponible: {$product->stock}.");
                    }

                    $subtotal = (float) $product->price * $cartItem->quantity;
                    $total += $subtotal;

                    $orderItemsData[] = [
                        'product_id' => $product->id,
                        'product_name' => $product->name,
                        'unit_price' => $product->price,
                        'quantity' => $cartItem->quantity,
                        'subtotal' => $subtotal,
                    ];

                    $product->decrement('stock', $cartItem->quantity);
                }

                $order = Order::create([
                    'user_id' => $user->id,
                    'order_number' => 'ORD-'.now()->format('Ymd').'-'.Str::upper(Str::random(6)),
                    'shipping_status' => Order::STATUS_PENDING,
                    'total' => $total,
                    'shipping_name' => $validated['shipping_name'],
                    'shipping_email' => $validated['shipping_email'],
                    'shipping_phone' => $validated['shipping_phone'] ?? null,
                    'shipping_address' => $validated['shipping_address'],
                    'shipping_city' => $validated['shipping_city'],
                    'shipping_postal_code' => $validated['shipping_postal_code'],
                    'notes' => $validated['notes'] ?? null,
                ]);

                $order->items()->createMany($orderItemsData);
                $cart->items()->delete();

                return $order;
            });

            $this->analytics->trackOrderCompleted($order);

            return redirect()->route('orders.show', $order)
                ->with('success', "¡Pedido {$order->order_number} realizado con éxito!");
        } catch (Throwable $e) {
            ExceptionRecord::record($e, ['flow' => 'checkout_store']);

            return back()
                ->withInput()
                ->with('error', $e->getMessage() ?: 'Ocurrió un error al procesar tu pedido.');
        }
    }

    public function cancel(Request $request, Order $order): RedirectResponse
    {
        if ($order->user_id !== $request->user()->id) {
            abort(403);
        }

        if ($order->shipping_status !== Order::STATUS_PENDING) {
            return back()->with('error', 'Solo se pueden cancelar pedidos en estado pendiente.');
        }

        DB::transaction(function () use ($order): void {
            $order->load('items');

            foreach ($order->items as $item) {
                if ($item->product_id) {
                    Product::whereKey($item->product_id)->increment('stock', $item->quantity);
                }
            }

            $order->update(['shipping_status' => Order::STATUS_CANCELLED]);
        });

        $this->analytics->trackOrderCancelled($order);

        return redirect()->route('orders.show', $order)
            ->with('success', 'Pedido cancelado y stock restaurado.');
    }
}
