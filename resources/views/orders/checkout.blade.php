@extends('layouts.app')

@section('title', 'Finalizar compra')

@section('content')
<h1 class="text-2xl font-bold text-slate-900 mb-6">Finalizar compra</h1>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
        <h2 class="text-lg font-bold text-slate-900 mb-4">Dirección y datos de envío</h2>

        <form method="POST" action="{{ route('orders.store') }}" class="space-y-4">
            @csrf

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shipping_name" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo *</label>
                    <input type="text" id="shipping_name" name="shipping_name" value="{{ old('shipping_name', $user->name) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>

                <div>
                    <label for="shipping_email" class="block text-sm font-medium text-slate-700 mb-1">Email de contacto *</label>
                    <input type="email" id="shipping_email" name="shipping_email" value="{{ old('shipping_email', $user->email) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shipping_phone" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                    <input type="text" id="shipping_phone" name="shipping_phone" value="{{ old('shipping_phone', $user->phone) }}"
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>

                <div>
                    <label for="shipping_address" class="block text-sm font-medium text-slate-700 mb-1">Dirección de envío *</label>
                    <input type="text" id="shipping_address" name="shipping_address" value="{{ old('shipping_address', $user->address) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                <div>
                    <label for="shipping_city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad *</label>
                    <input type="text" id="shipping_city" name="shipping_city" value="{{ old('shipping_city', $user->city) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>

                <div>
                    <label for="shipping_postal_code" class="block text-sm font-medium text-slate-700 mb-1">Código postal *</label>
                    <input type="text" id="shipping_postal_code" name="shipping_postal_code" value="{{ old('shipping_postal_code', $user->postal_code) }}" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>
            </div>

            <div>
                <label for="notes" class="block text-sm font-medium text-slate-700 mb-1">Notas para el repartidor (opcional)</label>
                <textarea id="notes" name="notes" rows="3"
                          class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">{{ old('notes') }}</textarea>
            </div>

            <button type="submit" class="w-full py-3.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                Confirmar y pagar {{ number_format($cart->total(), 2, ',', '.') }} €
            </button>
        </form>
    </div>

    <aside class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <h2 class="text-lg font-bold text-slate-900 mb-4">Tu pedido</h2>

            <div class="divide-y divide-slate-100">
                @foreach($cart->items as $item)
                    <div class="py-3 flex items-center justify-between gap-3 text-sm">
                        <div>
                            <p class="font-semibold text-slate-900">{{ $item->product?->name }}</p>
                            <p class="text-xs text-slate-500">Cantidad: {{ $item->quantity }}</p>
                        </div>
                        <span class="font-semibold text-slate-800">{{ number_format($item->subtotal(), 2, ',', '.') }} €</span>
                    </div>
                @endforeach
            </div>

            <div class="mt-4 pt-4 border-t border-slate-200 flex items-center justify-between text-lg font-extrabold text-slate-900">
                <span>Total</span>
                <span>{{ number_format($cart->total(), 2, ',', '.') }} €</span>
            </div>
        </div>
    </aside>
</div>
@endsection
