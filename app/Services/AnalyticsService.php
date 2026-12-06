<?php

namespace App\Services;

use App\Models\Analytic;
use App\Models\Cart;
use App\Models\Order;
use App\Models\Product;
use Illuminate\Http\Request;
use Throwable;

class AnalyticsService
{
    public function track(
        string $key,
        ?int $productId = null,
        ?int $orderId = null,
        ?float $value = null,
        array $metadata = [],
        ?int $userId = null,
        ?Request $request = null,
    ): ?Analytic {
        try {
            $request ??= app()->bound('request') ? request() : null;
            $sessionId = $request?->hasSession() ? $request->session()->getId() : null;

            return Analytic::create([
                'key' => $key,
                'user_id' => $userId ?? auth()->id(),
                'product_id' => $productId,
                'order_id' => $orderId,
                'session_id' => $sessionId,
                'value' => $value,
                'metadata' => $metadata ?: null,
                'ip_address' => $request?->ip(),
                'user_agent' => $request?->userAgent(),
                'url' => $request?->fullUrl(),
            ]);
        } catch (Throwable) {
            return null;
        }
    }

    public function trackCatalogSearch(array $filters, int $resultsCount): void
    {
        $hasSearch = ! empty($filters['q']);
        $key = $hasSearch ? Analytic::KEY_CATALOG_SEARCH : Analytic::KEY_CATALOG_FILTER;

        $this->track(
            key: $key,
            value: (float) $resultsCount,
            metadata: [
                'step' => 1,
                'step_name' => 'discovery',
                'query' => $filters['q'] ?? null,
                'category_id' => $filters['category'] ?? null,
                'min_price' => $filters['min_price'] ?? null,
                'max_price' => $filters['max_price'] ?? null,
                'in_stock' => $filters['in_stock'] ?? false,
                'sort' => $filters['sort'] ?? 'latest',
                'results_count' => $resultsCount,
            ],
        );
    }

    public function trackProductImpression(Product $product, int $position = 0, ?string $source = 'catalog'): void
    {
        $this->track(
            key: Analytic::KEY_PRODUCT_IMPRESSION,
            productId: $product->id,
            value: (float) $product->price,
            metadata: [
                'step' => 1,
                'step_name' => 'impression',
                'position' => $position,
                'source' => $source,
                'category_id' => $product->category_id,
            ],
        );
    }

    public function trackProductView(Product $product): void
    {
        $this->track(
            key: Analytic::KEY_PRODUCT_VIEW,
            productId: $product->id,
            value: (float) $product->price,
            metadata: [
                'step' => 2,
                'step_name' => 'product_view',
                'product_name' => $product->name,
                'sku' => $product->sku,
                'category_id' => $product->category_id,
                'stock' => $product->stock,
            ],
        );
    }

    public function trackCartAdd(Product $product, int $quantity): void
    {
        $this->track(
            key: Analytic::KEY_CART_ADD,
            productId: $product->id,
            value: (float) $product->price * $quantity,
            metadata: [
                'step' => 3,
                'step_name' => 'cart_add',
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
                'product_name' => $product->name,
            ],
        );
    }

    public function trackCartUpdate(Product $product, int $oldQuantity, int $newQuantity): void
    {
        $this->track(
            key: Analytic::KEY_CART_UPDATE,
            productId: $product->id,
            value: (float) $product->price * $newQuantity,
            metadata: [
                'step' => 3,
                'step_name' => 'cart_update',
                'old_quantity' => $oldQuantity,
                'new_quantity' => $newQuantity,
                'unit_price' => (float) $product->price,
            ],
        );
    }

    public function trackCartRemove(Product $product, int $quantity): void
    {
        $this->track(
            key: Analytic::KEY_CART_REMOVE,
            productId: $product->id,
            value: (float) $product->price * $quantity,
            metadata: [
                'step' => 3,
                'step_name' => 'cart_remove',
                'quantity' => $quantity,
                'unit_price' => (float) $product->price,
            ],
        );
    }

    public function trackCheckoutStart(Cart $cart): void
    {
        $cart->loadMissing('items.product');

        foreach ($cart->items as $item) {
            if (! $item->product) {
                continue;
            }

            $this->track(
                key: Analytic::KEY_CHECKOUT_START,
                productId: $item->product_id,
                value: $item->subtotal(),
                metadata: [
                    'step' => 4,
                    'step_name' => 'checkout_start',
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->product->price,
                    'cart_total' => $cart->total(),
                ],
            );
        }
    }

    public function trackOrderCompleted(Order $order): void
    {
        $order->loadMissing('items');

        $this->track(
            key: Analytic::KEY_ORDER_COMPLETED,
            orderId: $order->id,
            value: (float) $order->total,
            metadata: [
                'step' => 5,
                'step_name' => 'order_completed',
                'order_number' => $order->order_number,
                'items_count' => $order->items->sum('quantity'),
                'shipping_status' => $order->shipping_status,
            ],
            userId: $order->user_id,
        );

        foreach ($order->items as $item) {
            $this->track(
                key: Analytic::KEY_PRODUCT_PURCHASED,
                productId: $item->product_id,
                orderId: $order->id,
                value: (float) $item->subtotal,
                metadata: [
                    'step' => 5,
                    'step_name' => 'product_purchased',
                    'order_number' => $order->order_number,
                    'product_name' => $item->product_name,
                    'quantity' => $item->quantity,
                    'unit_price' => (float) $item->unit_price,
                ],
                userId: $order->user_id,
            );
        }
    }

    public function trackOrderCancelled(Order $order): void
    {
        $this->track(
            key: Analytic::KEY_ORDER_CANCELLED,
            orderId: $order->id,
            value: (float) $order->total,
            metadata: [
                'order_number' => $order->order_number,
                'shipping_status' => $order->shipping_status,
            ],
            userId: $order->user_id,
        );
    }
}
