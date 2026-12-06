@extends('layouts.app')

@section('title', 'Crear cuenta')

@section('content')
<div class="max-w-xl mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-xs">
    <h1 class="text-2xl font-bold text-slate-900">Crear cuenta</h1>
    <p class="text-sm text-slate-600 mt-1">Regístrate para guardar tu carrito, realizar pedidos y consultar el seguimiento de envío.</p>

    <form method="POST" action="{{ route('register.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="name" class="block text-sm font-medium text-slate-700 mb-1">Nombre completo *</label>
            <input type="text" id="name" name="name" value="{{ old('name') }}" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico *</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
            <div>
                <label for="phone" class="block text-sm font-medium text-slate-700 mb-1">Teléfono</label>
                <input type="text" id="phone" name="phone" value="{{ old('phone') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
        </div>

        <div>
            <label for="address" class="block text-sm font-medium text-slate-700 mb-1">Dirección</label>
            <input type="text" id="address" name="address" value="{{ old('address') }}"
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="city" class="block text-sm font-medium text-slate-700 mb-1">Ciudad</label>
                <input type="text" id="city" name="city" value="{{ old('city') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
            <div>
                <label for="postal_code" class="block text-sm font-medium text-slate-700 mb-1">Código postal</label>
                <input type="text" id="postal_code" name="postal_code" value="{{ old('postal_code') }}"
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
            <div>
                <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña *</label>
                <input type="password" id="password" name="password" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
            <div>
                <label for="password_confirmation" class="block text-sm font-medium text-slate-700 mb-1">Repetir contraseña *</label>
                <input type="password" id="password_confirmation" name="password_confirmation" required
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>
        </div>

        <button type="submit" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
            Crear mi cuenta
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        ¿Ya tienes una cuenta?
        <a href="{{ route('login') }}" class="text-amber-600 font-semibold hover:underline">Inicia sesión aquí</a>
    </p>
</div>
@endsection
