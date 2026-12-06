@extends('layouts.app')

@section('title', 'Mi Carrito')

@section('content')
<div class="flex items-center justify-between mb-6">
    <div>
        <h1 class="text-2xl font-bold text-slate-900">Carrito de compra</h1>
        <p class="text-sm text-slate-600 mt-1">Revisa tus productos antes de confirmar el pedido.</p>
    </div>

    @if($cart->items->isNotEmpty())
        <form method="POST" action="{{ route('cart.clear') }}">
            @csrf
            @method('DELETE')
            <button type="submit" class="text-sm font-medium text-red-600 hover:underline cursor-pointer">
                Vaciar carrito
            </button>
        </form>
    @endif
</div>

@if($cart->items->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-xs">
        <p class="text-lg font-semibold text-slate-800">Tu carrito está vacío</p>
        <p class="text-sm text-slate-500 mt-1">Explora el catálogo para añadir productos.</p>
        <a href="{{ route('products.index') }}" class="inline-block mt-5 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
            Ir al catálogo
        </a>
    </div>
@else
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart->items as $item)
                <div class="bg-white rounded-2xl border border-slate-200 p-4 sm:p-5 flex flex-col sm:flex-row items-start sm:items-center gap-4 shadow-xs">
                    <a href="{{ route('products.show', $item->product) }}" class="w-24 h-24 rounded-xl bg-slate-100 overflow-hidden shrink-0">
                        @if($item->product?->image_url)
                            <img src="{{ $item->product->image_url }}" alt="{{ $item->product->name }}" class="w-full h-full object-cover">
                        @endif
                    </a>

                    <div class="flex-1 min-w-0">
                        <span class="text-xs font-medium text-amber-700">{{ $item->product?->category?->name ?? 'General' }}</span>
                        <h2 class="font-bold text-slate-900 truncate">
                            <a href="{{ route('products.show', $item->product) }}" class="hover:text-amber-600">
                                {{ $item->product?->name }}
                            </a>
                        </h2>
                        <p class="text-sm text-slate-500 mt-0.5">
                            Precio unitario: {{ number_format((float) $item->product?->price, 2, ',', '.') }} €
                        </p>
                    </div>

                    <div class="flex items-center gap-3 w-full sm:w-auto justify-between sm:justify-end">
                        <form method="POST" action="{{ route('cart.update', $item) }}" class="flex items-center gap-2">
                            @csrf
                            @method('PATCH')
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="{{ $item->product?->stock ?? 99 }}"
                                   class="w-16 rounded-lg border border-slate-300 px-2.5 py-1.5 text-sm text-center font-semibold">
                            <button type="submit" class="px-3 py-1.5 rounded-lg bg-slate-100 hover:bg-slate-200 text-xs font-semibold text-slate-700 cursor-pointer">
                                Actualizar
                            </button>
                        </form>

                        <p class="font-bold text-slate-900 min-w-20 text-right">
                            {{ number_format($item->subtotal(), 2, ',', '.') }} €
                        </p>

                        <form method="POST" action="{{ route('cart.remove', $item) }}">
                            @csrf
                            @method('DELETE')
                            <button type="submit" title="Eliminar" class="p-2 text-slate-400 hover:text-red-600 transition cursor-pointer">
                                &times;
                            </button>
                        </form>
                    </div>
                </div>
            @endforeach
        </div>

        <aside class="lg:col-span-1">
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs sticky top-24">
                <h2 class="text-lg font-bold text-slate-900">Resumen del carrito</h2>

                <div class="mt-4 space-y-2 text-sm text-slate-600 border-b border-slate-100 pb-4">
                    <div class="flex justify-between">
                        <span>Artículos ({{ $cart->totalQuantity() }})</span>
                        <span>{{ number_format($cart->total(), 2, ',', '.') }} €</span>
                    </div>
                    <div class="flex justify-between">
                        <span>Envío estándar</span>
                        <span class="text-emerald-600 font-medium">Gratis</span>
                    </div>
                </div>

                <div class="mt-4 flex items-center justify-between text-lg font-extrabold text-slate-900">
                    <span>Total</span>
                    <span>{{ number_format($cart->total(), 2, ',', '.') }} €</span>
                </div>

                <a href="{{ route('checkout') }}"
                   class="mt-6 block w-full text-center px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition">
                    Tramitar pedido
                </a>

                <a href="{{ route('products.index') }}"
                   class="mt-3 block w-full text-center px-6 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-50 text-slate-700 font-medium text-sm transition">
                    Seguir comprando
                </a>
            </div>
        </aside>
    </div>
@endif
@endsection
