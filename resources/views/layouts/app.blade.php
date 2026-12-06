<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'NovaShop') — Tienda Online</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="min-h-screen bg-slate-50 text-slate-900 flex flex-col antialiased">
    @php
        $cartCount = 0;
        if (auth()->check()) {
            $cartCount = auth()->user()->cart?->items()->sum('quantity') ?? 0;
        }
    @endphp

    <header class="bg-white border-b border-slate-200 sticky top-0 z-40">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between gap-4">
            <div class="flex items-center gap-6">
                <a href="{{ route('products.index') }}" class="flex items-center gap-2 font-bold text-xl tracking-tight text-slate-900">
                    <span class="inline-flex items-center justify-center w-9 h-9 rounded-xl bg-amber-500 text-white font-black">N</span>
                    <span>NovaShop</span>
                </a>

                <nav class="hidden md:flex items-center gap-5 text-sm font-medium text-slate-600">
                    <a href="{{ route('products.index') }}" class="hover:text-amber-600 transition">Catálogo</a>
                    @auth
                        <a href="{{ route('orders.index') }}" class="hover:text-amber-600 transition">Mis pedidos</a>
                        <a href="{{ route('profile.edit') }}" class="hover:text-amber-600 transition">Mi cuenta</a>
                        @if(auth()->user()->is_admin)
                            <a href="/admin" class="text-amber-700 font-semibold hover:text-amber-800 transition">Panel Admin</a>
                        @endif
                    @endauth
                </nav>
            </div>

            <div class="flex items-center gap-3">
                @auth
                    <a href="{{ route('cart.index') }}"
                       class="relative inline-flex items-center gap-2 px-3.5 py-2 rounded-lg bg-slate-100 hover:bg-slate-200 text-sm font-medium text-slate-800 transition">
                        <svg class="w-5 h-5 text-slate-700" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8" d="M3 3h2l.4 2M7 13h10l4-8H5.4M7 13L5.4 5M7 13l-2.293 2.293c-.63.63-.184 1.707.707 1.707H17m0 0a2 2 0 100 4 2 2 0 000-4zm-8 2a2 2 0 11-4 0 2 2 0 014 0z"/>
                        </svg>
                        <span class="hidden sm:inline">Carrito</span>
                        <span class="inline-flex items-center justify-center min-w-5 h-5 px-1.5 text-xs font-bold rounded-full bg-amber-500 text-white">
                            {{ $cartCount }}
                        </span>
                    </a>

                    <a href="{{ route('profile.edit') }}" class="hidden sm:inline-flex items-center text-sm font-medium text-slate-700 hover:text-amber-600 px-2">
                        {{ auth()->user()->name }}
                    </a>

                    <form method="POST" action="{{ route('logout') }}">
                        @csrf
                        <button type="submit" class="px-3 py-2 text-sm font-medium text-slate-600 hover:text-red-600 transition cursor-pointer">
                            Salir
                        </button>
                    </form>
                @else
                    <a href="{{ route('login') }}" class="px-3.5 py-2 text-sm font-medium text-slate-700 hover:text-amber-600 transition">
                        Iniciar sesión
                    </a>
                    <a href="{{ route('register') }}" class="px-4 py-2 text-sm font-semibold rounded-lg bg-amber-500 hover:bg-amber-600 text-white shadow-sm transition">
                        Crear cuenta
                    </a>
                @endauth
            </div>
        </div>
    </header>

    <main class="flex-1 max-w-7xl w-full mx-auto px-4 sm:px-6 lg:px-8 py-8">
        @if(session('success'))
            <div class="mb-6 rounded-xl border border-emerald-200 bg-emerald-50 px-4 py-3 text-sm text-emerald-800 flex items-center justify-between">
                <span>{{ session('success') }}</span>
            </div>
        @endif

        @if(session('error'))
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                {{ session('error') }}
            </div>
        @endif

        @if($errors->any())
            <div class="mb-6 rounded-xl border border-red-200 bg-red-50 px-4 py-3 text-sm text-red-800">
                <p class="font-semibold mb-1">Por favor corrige los siguientes errores:</p>
                <ul class="list-disc list-inside space-y-0.5">
                    @foreach($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        @yield('content')
    </main>

    <footer class="bg-white border-t border-slate-200 mt-auto">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-6 flex flex-col sm:flex-row items-center justify-between gap-4 text-sm text-slate-500">
            <p>&copy; {{ date('Y') }} NovaShop — Tienda online con analíticas integradas.</p>
            <div class="flex items-center gap-4">
                <a href="{{ route('products.index') }}" class="hover:text-slate-800">Catálogo</a>
                @auth
                    <a href="{{ route('cart.index') }}" class="hover:text-slate-800">Carrito</a>
                    <a href="{{ route('orders.index') }}" class="hover:text-slate-800">Pedidos</a>
                @endauth
            </div>
        </div>
    </footer>
</body>
</html>
