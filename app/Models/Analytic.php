<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Analytic extends Model
{
    use HasFactory;

    // Product funnel steps
    public const KEY_CATALOG_SEARCH = 'catalog_search';
    public const KEY_CATALOG_FILTER = 'catalog_filter';
    public const KEY_PRODUCT_IMPRESSION = 'product_impression';
    public const KEY_PRODUCT_VIEW = 'product_view';
    public const KEY_CART_ADD = 'cart_add';
    public const KEY_CART_UPDATE = 'cart_update';
    public const KEY_CART_REMOVE = 'cart_remove';
    public const KEY_CHECKOUT_START = 'checkout_start';
    public const KEY_PRODUCT_PURCHASED = 'product_purchased';
    public const KEY_ORDER_COMPLETED = 'order_completed';
    public const KEY_ORDER_CANCELLED = 'order_cancelled';

    // Account & general keys
    public const KEY_USER_REGISTERED = 'user_registered';
    public const KEY_USER_LOGIN = 'user_login';
    public const KEY_USER_LOGOUT = 'user_logout';
    public const KEY_USER_UPDATED = 'user_updated';
    public const KEY_USER_DELETED = 'user_deleted';
    public const KEY_ERROR_OCCURRED = 'error_occurred';

    public const KEY_LABELS = [
        self::KEY_CATALOG_SEARCH => 'Búsqueda en catálogo',
        self::KEY_CATALOG_FILTER => 'Filtro en catálogo',
        self::KEY_PRODUCT_IMPRESSION => 'Impresión de producto',
        self::KEY_PRODUCT_VIEW => 'Vista de producto',
        self::KEY_CART_ADD => 'Añadido al carrito',
        self::KEY_CART_UPDATE => 'Actualización en carrito',
        self::KEY_CART_REMOVE => 'Eliminado del carrito',
        self::KEY_CHECKOUT_START => 'Inicio de checkout',
        self::KEY_PRODUCT_PURCHASED => 'Producto comprado',
        self::KEY_ORDER_COMPLETED => 'Pedido completado',
        self::KEY_ORDER_CANCELLED => 'Pedido cancelado',
        self::KEY_USER_REGISTERED => 'Usuario registrado',
        self::KEY_USER_LOGIN => 'Inicio de sesión',
        self::KEY_USER_LOGOUT => 'Cierre de sesión',
        self::KEY_USER_UPDATED => 'Perfil actualizado',
        self::KEY_USER_DELETED => 'Cuenta eliminada',
        self::KEY_ERROR_OCCURRED => 'Error registrado',
    ];

    protected $fillable = [
        'key',
        'user_id',
        'product_id',
        'order_id',
        'session_id',
        'value',
        'metadata',
        'ip_address',
        'user_agent',
        'url',
    ];

    protected function casts(): array
    {
        return [
            'value' => 'decimal:2',
            'metadata' => 'array',
        ];
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }

    public function product(): BelongsTo
    {
        return $this->belongsTo(Product::class);
    }

    public function order(): BelongsTo
    {
        return $this->belongsTo(Order::class);
    }

    public function keyLabel(): string
    {
        return self::KEY_LABELS[$this->key] ?? $this->key;
    }
}
