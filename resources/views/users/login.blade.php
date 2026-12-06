@extends('layouts.app')

@section('title', 'Iniciar sesión')

@section('content')
<div class="max-w-md mx-auto bg-white rounded-2xl border border-slate-200 p-8 shadow-xs">
    <h1 class="text-2xl font-bold text-slate-900">Iniciar sesión</h1>
    <p class="text-sm text-slate-600 mt-1">Accede a tu cuenta para continuar comprando.</p>

    <form method="POST" action="{{ route('login.store') }}" class="mt-6 space-y-4">
        @csrf

        <div>
            <label for="email" class="block text-sm font-medium text-slate-700 mb-1">Correo electrónico</label>
            <input type="email" id="email" name="email" value="{{ old('email') }}" required autofocus
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
        </div>

        <div>
            <label for="password" class="block text-sm font-medium text-slate-700 mb-1">Contraseña</label>
            <input type="password" id="password" name="password" required
                   class="w-full rounded-xl border border-slate-300 px-3.5 py-2.5 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
        </div>

        <label class="flex items-center gap-2 text-sm text-slate-600 cursor-pointer">
            <input type="checkbox" name="remember" class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
            <span>Recordar mi sesión</span>
        </label>

        <button type="submit" class="w-full py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
            Entrar
        </button>
    </form>

    <p class="mt-6 text-center text-sm text-slate-600">
        ¿Aún no tienes cuenta?
        <a href="{{ route('register') }}" class="text-amber-600 font-semibold hover:underline">Regístrate gratis</a>
    </p>
</div>
@endsection
