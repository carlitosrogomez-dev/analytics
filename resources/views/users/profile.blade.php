@extends('layouts.app')

@section('title', 'Mi cuenta')

@section('content')
<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <div class="lg:col-span-2 space-y-8">
        <!-- Actualizar datos -->
        <div class="bg-white rounded-2xl border border-slate-200 p-6 sm:p-8 shadow-xs">
            <h1 class="text-2xl font-bold text-slate-900">Datos de mi cuenta</h1>
            <p class="text-sm text-slate-600 mt-1">Actualiza tu información personal, dirección de envío y contraseña.</p>

            <form method="POST" action="{{ route('profile.update') }}" class="mt-6 space-y-4">
                @csrf
                @method('PUT')

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo</label>
                        <input type="text" id="name" name="name" value="{{ old('name', $user->name) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>

                    <div>
                        <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
                        <input type="email" id="email" name="email" value="{{ old('email', $user->email) }}" required
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                        <input type="text" id="phone" name="phone" value="{{ old('phone', $user->phone) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>

                    <div>
                        <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
                        <input type="text" id="address" name="address" value="{{ old('address', $user->address) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>
                </div>

                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad</label>
                        <input type="text" id="city" name="city" value="{{ old('city', $user->city) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>

                    <div>
                        <label for="postal_code" class="block text-sm font-medium text-slate-700 mb-1">Código postal</label>
                        <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code', $user->postal_code) }}"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>
                </div>

                <div class="pt-4 border-t border-slate-100 grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Nueva contraseña (opcional)</label>
                        <input type="password" id="password" name="password"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>

                    <div>
                        <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Confirmar nueva contraseña</label>
                        <input type="password" id="password_confirmation" name="password_confirmation"
                               class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    </div>
                </div>

                <div class="pt-2">
                    <button type="submit" class="px-6 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm transition cursor-pointer">
                        Guardar cambios
                    </button>
                </div>
            </form>
        </div>

        <!-- Borrado de cuenta -->
        <div class="bg-white rounded-2xl border border-red-200 p-6 sm:p-8 shadow-xs">
            <h2 class="text-lg font-bold text-red-700">Eliminar cuenta</h2>
            <p class="text-sm text-slate-600 mt-1">
                Esta acción eliminará permanentemente tu cuenta y tu carrito de compra. Introduce tu contraseña actual para confirmar.
            </p>

            <form method="POST" action="{{ route('profile.destroy') }}"
                  onsubmit="return confirm('¿Estás seguro de que quieres eliminar tu cuenta de forma permanente?');"
                  class="mt-4 flex flex-col sm:flex-row items-stretch sm:items-end gap-4">
                @csrf
                @method('DELETE')

                <div class="flex-1">
                    <label for="current_password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña actual</label>
                    <input type="password" id="current_password" name="current_password" required
                           class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-red-500 focus:ring-2 focus:ring-red-200 outline-none">
                </div>

                <button type="submit" class="px-5 py-2.5 rounded-xl bg-red-600 hover:bg-red-700 text-white font-semibold text-sm transition cursor-pointer">
                    Borrar mi cuenta
                </button>
            </form>
        </div>
    </div>

    <!-- Últimos pedidos -->
    <aside class="lg:col-span-1">
        <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs">
            <div class="flex items-center justify-between mb-4">
                <h2 class="text-lg font-bold text-slate-900">Últimos pedidos</h2>
                <a href="{{ route('orders.index') }}" class="text-xs font-semibold text-amber-600 hover:underline">Ver todos</a>
            </div>

            @if($recentOrders->isEmpty())
                <p class="text-sm text-slate-500">Todavía no has realizado ningún pedido.</p>
            @else
                <div class="space-y-3">
                    @foreach($recentOrders as $order)
                        <a href="{{ route('orders.show', $order) }}" class="block p-3.5 rounded-xl border border-slate-100 hover:border-amber-300 hover:bg-amber-50/40 transition">
                            <div class="flex items-center justify-between text-sm font-semibold text-slate-900">
                                <span>{{ $order->order_number }}</span>
                                <span>{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
                            </div>
                            <div class="flex items-center justify-between text-xs text-slate-500 mt-1">
                                <span>{{ $order->created_at->format('d/m/Y') }}</span>
                                <span class="px-2 py-0.5 rounded-full bg-slate-100 text-slate-700 font-medium">
                                    {{ $order->statusLabel() }}
                                </span>
                            </div>
                        </a>
                    @endforeach
                </div>
            @endif
        </div>
    </aside>
</div>
@endsection
