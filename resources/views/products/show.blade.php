@extends('layouts.app')

@section('title', $product->name)

@section('content')
<nav class="text-sm text-slate-500 mb-6 flex items-center gap-2">
    <a href="{{ route('products.index') }}" class="hover:text-amber-600">Catálogo</a>
    <span>/</span>
    @if($product->category)
        <a href="{{ route('products.index', ['category' => $product->category->slug]) }}" class="hover:text-amber-600">
            {{ $product->category->name }}
        </a>
        <span>/</span>
    @endif
    <span class="text-slate-900 font-medium">{{ $product->name }}</span>
</nav>

<div class="bg-white rounded-3xl border border-slate-200 overflow-hidden shadow-xs grid grid-cols-1 lg:grid-cols-2">
    <div class="bg-slate-100 aspect-square lg:aspect-auto min-h-80">
        @if($product->image_url)
            <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
        @else
            <div class="w-full h-full flex items-center justify-center text-slate-400">Sin imagen disponible</div>
        @endif
    </div>

    <div class="p-8 lg:p-10 flex flex-col justify-between">
        <div>
            <div class="flex items-center gap-3 mb-3">
                <span class="px-3 py-1 rounded-full bg-amber-100 text-amber-800 text-xs font-semibold">
                    {{ $product->category?->name ?? 'General' }}
                </span>
                <span class="text-xs text-slate-400 font-mono">SKU: {{ $product->sku }}</span>
            </div>

            <h1 class="text-3xl font-bold text-slate-900 tracking-tight">{{ $product->name }}</h1>

            <div class="mt-4 flex items-baseline gap-4">
                <span class="text-3xl font-extrabold text-slate-900">{{ number_format((float) $product->price, 2, ',', '.') }} €</span>
                @if($product->isInStock())
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-emerald-100 text-emerald-800">
                        Disponible ({{ $product->stock }} uds.)
                    </span>
                @else
                    <span class="inline-flex items-center px-2.5 py-0.5 rounded-full text-xs font-semibold bg-red-100 text-red-800">
                        Agotado
                    </span>
                @endif
            </div>

            <div class="mt-6 prose prose-slate text-slate-600 text-sm leading-relaxed">
                <p>{{ $product->description }}</p>
            </div>
        </div>

        <div class="mt-8 pt-6 border-t border-slate-100">
            @if($product->isInStock())
                <form method="POST" action="{{ route('cart.add', $product) }}" class="flex flex-col sm:flex-row items-stretch sm:items-center gap-4">
                    @csrf
                    <div class="flex items-center border border-slate-300 rounded-xl overflow-hidden bg-white">
                        <label for="quantity" class="px-3 text-xs font-semibold text-slate-500 uppercase">Cant.</label>
                        <input type="number" id="quantity" name="quantity" value="1" min="1" max="{{ $product->stock }}"
                               class="w-20 py-2.5 px-2 text-center text-sm font-semibold text-slate-900 outline-none">
                    </div>

                    <button type="submit"
                            class="flex-1 px-6 py-3 rounded-xl bg-amber-500 hover:bg-amber-600 text-white font-semibold text-sm shadow-sm transition cursor-pointer">
                        Añadir al carrito
                    </button>
                </form>
                @guest
                    <p class="text-xs text-slate-500 mt-3">
                        Necesitarás <a href="{{ route('login') }}" class="text-amber-600 font-semibold hover:underline">iniciar sesión</a> para guardar productos en tu carrito.
                    </p>
                @endguest
            @else
                <button disabled class="w-full px-6 py-3 rounded-xl bg-slate-200 text-slate-500 font-semibold text-sm cursor-not-allowed">
                    Producto sin stock actualmente
                </button>
            @endif
        </div>
    </div>
</div>

@if($relatedProducts->isNotEmpty())
    <section class="mt-12">
        <h2 class="text-xl font-bold text-slate-900 mb-5">Productos relacionados</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            @foreach($relatedProducts as $related)
                <a href="{{ route('products.show', $related) }}" class="bg-white rounded-2xl border border-slate-200 overflow-hidden hover:shadow-md transition">
                    <div class="aspect-[4/3] bg-slate-100">
                        @if($related->image_url)
                            <img src="{{ $related->image_url }}" alt="{{ $related->name }}" class="w-full h-full object-cover">
                        @endif
                    </div>
                    <div class="p-4">
                        <h3 class="font-semibold text-slate-900 text-sm">{{ $related->name }}</h3>
                        <p class="text-amber-600 font-bold text-sm mt-1">{{ number_format((float) $related->price, 2, ',', '.') }} €</p>
                    </div>
                </a>
            @endforeach
        </div>
    </section>
@endif
@endsection
