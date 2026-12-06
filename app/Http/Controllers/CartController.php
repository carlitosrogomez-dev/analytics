<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Models\Product;
use App\Services\AnalyticsService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class CartController extends Controller
{
    public function __construct(private readonly AnalyticsService $analytics)
    {
    }

    public function index(Request $request): View
    {
        $cart = $request->user()->getOrCreateCart();
        $cart->load('items.product.category');

        return view('cart.index', compact('cart'));
    }

    public function add(Request $request, Product $product): RedirectResponse
    {
        if (! $product->is_active) {
            return back()->with('error', 'Este producto no está disponible actualmente.');
        }

        $validated = $request->validate([
            'quantity' => ['nullable', 'integer', 'min:1', 'max:99'],
        ]);

        $quantity = (int) ($validated['quantity'] ?? 1);
        $cart = $request->user()->getOrCreateCart();

        $existingItem = $cart->items()->where('product_id', $product->id)->first();
        $desiredTotalQty = $quantity + ($existingItem?->quantity ?? 0);

        if ($product->stock < $desiredTotalQty) {
            return back()->with('error', "Stock insuficiente para «{$product->name}». Disponible: {$product->stock}.");
        }

        if ($existingItem) {
            $existingItem->update(['quantity' => $desiredTotalQty]);
        } else {
            $cart->items()->create([
                'product_id' => $product->id,
                'quantity' => $quantity,
            ]);
        }

        $this->analytics->trackCartAdd($product, $quantity);

        return redirect()->route('cart.index')
            ->with('success', "«{$product->name}» se ha añadido a tu carrito.");
    }

    public function update(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $validated = $request->validate([
            'quantity' => ['required', 'integer', 'min:1', 'max:99'],
        ]);

        $newQty = (int) $validated['quantity'];
        $product = $cartItem->product;

        if (! $product || $product->stock < $newQty) {
            return back()->with('error', 'La cantidad solicitada supera el stock disponible.');
        }

        $oldQty = $cartItem->quantity;
        $cartItem->update(['quantity' => $newQty]);

        $this->analytics->trackCartUpdate($product, $oldQty, $newQty);

        return redirect()->route('cart.index')
            ->with('success', 'Cantidad actualizada correctamente.');
    }

    public function remove(Request $request, CartItem $cartItem): RedirectResponse
    {
        if ($cartItem->cart->user_id !== $request->user()->id) {
            abort(403);
        }

        $product = $cartItem->product;
        $qty = $cartItem->quantity;
        $cartItem->delete();

        if ($product) {
            $this->analytics->trackCartRemove($product, $qty);
        }

        return redirect()->route('cart.index')
            ->with('success', 'Producto eliminado del carrito.');
    }

    public function clear(Request $request): RedirectResponse
    {
        $cart = $request->user()->getOrCreateCart();
        $cart->load('items.product');

        foreach ($cart->items as $item) {
            if ($item->product) {
                $this->analytics->trackCartRemove($item->product, $item->quantity);
            }
        }

        $cart->items()->delete();

        return redirect()->route('cart.index')
            ->with('success', 'Carrito vaciado.');
    }
}
