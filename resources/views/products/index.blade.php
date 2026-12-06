@extends('layouts.app')

@section('title', 'Catálogo de Productos')

@section('content')
<div class="mb-8 flex flex-col md:flex-row md:items-end justify-between gap-4">
    <div>
        <h1 class="text-3xl font-bold tracking-tight text-slate-900">Catálogo de productos</h1>
        <p class="text-slate-600 mt-1">Explora nuestros artículos, filtra por categoría o busca exactamente lo que necesitas.</p>
    </div>
    <p class="text-sm text-slate-500">{{ $products->total() }} {{ $products->total() === 1 ? 'producto encontrado' : 'productos encontrados' }}</p>
</div>

<div class="grid grid-cols-1 lg:grid-cols-4 gap-8">
    <!-- Sidebar de filtros -->
    <aside class="lg:col-span-1">
        <form method="GET" action="{{ route('products.index') }}" class="bg-white rounded-2xl border border-slate-200 p-5 space-y-5 shadow-xs sticky top-24">
            <div>
                <label for="q" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Buscar</label>
                <input type="text" id="q" name="q" value="{{ $filters['q'] }}"
                       placeholder="Nombre, descripción o SKU..."
                       class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
            </div>

            <div>
                <label for="category" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Categoría</label>
                <select id="category" name="category"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    <option value="">Todas las categorías</option>
                    @foreach($categories as $category)
                        <option value="{{ $category->slug }}" @selected($filters['category'] == $category->slug || $filters['category'] == $category->id)>
                            {{ $category->name }} ({{ $category->products_count }})
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="grid grid-cols-2 gap-3">
                <div>
                    <label for="min_price" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Precio mín.</label>
                    <input type="number" step="0.01" min="0" id="min_price" name="min_price" value="{{ $filters['min_price'] }}"
                           placeholder="0 €"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>
                <div>
                    <label for="max_price" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Precio máx.</label>
                    <input type="number" step="0.01" min="0" id="max_price" name="max_price" value="{{ $filters['max_price'] }}"
                           placeholder="9999 €"
                           class="w-full rounded-xl border border-slate-300 px-3 py-2 text-sm focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                </div>
            </div>

            <div>
                <label for="sort" class="block text-xs font-semibold uppercase tracking-wider text-slate-500 mb-1.5">Ordenar por</label>
                <select id="sort" name="sort"
                        class="w-full rounded-xl border border-slate-300 px-3.5 py-2 text-sm bg-white focus:border-amber-500 focus:ring-2 focus:ring-amber-200 outline-none">
                    <option value="latest" @selected($filters['sort'] === 'latest')>Más recientes</option>
                    <option value="price_asc" @selected($filters['sort'] === 'price_asc')>Precio: menor a mayor</option>
                    <option value="price_desc" @selected($filters['sort'] === 'price_desc')>Precio: mayor a menor</option>
                    <option value="name_asc" @selected($filters['sort'] === 'name_asc')>Nombre: A - Z</option>
                </select>
            </div>

            <div class="space-y-2 pt-1">
                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="in_stock" value="1" @checked($filters['in_stock'])
                           class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                    <span>Solo productos en stock</span>
                </label>

                <label class="flex items-center gap-2.5 text-sm text-slate-700 cursor-pointer">
                    <input type="checkbox" name="featured" value="1" @checked($filters['featured'])
                           class="rounded border-slate-300 text-amber-500 focus:ring-amber-500">
                    <span>Solo destacados</span>
                </label>
            </div>

            <div class="flex items-center gap-2 pt-2">
                <button type="submit" class="flex-1 px-4 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition cursor-pointer">
                    Aplicar filtros
                </button>
                <a href="{{ route('products.index') }}" class="px-3.5 py-2.5 rounded-xl border border-slate-200 hover:bg-slate-100 text-sm font-medium text-slate-600 transition">
                    Limpiar
                </a>
            </div>
        </form>
    </aside>

    <!-- Listado de productos -->
    <section class="lg:col-span-3">
        @if($products->isEmpty())
            <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center">
                <p class="text-lg font-semibold text-slate-800">No se encontraron productos</p>
                <p class="text-sm text-slate-500 mt-1">Prueba ajustando tus criterios de búsqueda o eliminando algún filtro.</p>
                <a href="{{ route('products.index') }}" class="inline-block mt-4 px-4 py-2 rounded-xl bg-amber-500 text-white text-sm font-semibold hover:bg-amber-600 transition">
                    Ver todos los productos
                </a>
            </div>
        @else
            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-6">
                @foreach($products as $product)
                    <article class="bg-white rounded-2xl border border-slate-200 overflow-hidden flex flex-col shadow-xs hover:shadow-md transition">
                        <a href="{{ route('products.show', $product) }}" class="block aspect-[4/3] bg-slate-100 overflow-hidden relative">
                            @if($product->image_url)
                                <img src="{{ $product->image_url }}" alt="{{ $product->name }}" class="w-full h-full object-cover hover:scale-105 transition duration-300">
                            @else
                                <div class="w-full h-full flex items-center justify-center text-slate-400 text-sm">Sin imagen</div>
                            @endif

                            @if($product->featured)
                                <span class="absolute top-3 left-3 px-2.5 py-1 rounded-full bg-amber-500 text-white text-xs font-semibold shadow-xs">
                                    Destacado
                                </span>
                            @endif
                        </a>

                        <div class="p-5 flex-1 flex flex-col">
                            <div class="flex items-center justify-between gap-2 text-xs text-slate-500 mb-1.5">
                                <span class="font-medium text-amber-700">{{ $product->category?->name ?? 'General' }}</span>
                                <span>SKU: {{ $product->sku }}</span>
                            </div>

                            <h2 class="font-bold text-slate-900 text-lg leading-snug">
                                <a href="{{ route('products.show', $product) }}" class="hover:text-amber-600 transition">
                                    {{ $product->name }}
                                </a>
                            </h2>

                            <p class="text-sm text-slate-600 mt-2 line-clamp-2 flex-1">
                                {{ $product->description }}
                            </p>

                            <div class="mt-4 pt-4 border-t border-slate-100 flex items-center justify-between">
                                <div>
                                    <span class="text-xl font-extrabold text-slate-900">{{ number_format((float) $product->price, 2, ',', '.') }} €</span>
                                    <p class="text-xs {{ $product->stock > 0 ? 'text-emerald-600' : 'text-red-500' }}">
                                        {{ $product->stock > 0 ? "En stock ({$product->stock})" : 'Agotado' }}
                                    </p>
                                </div>

                                <div class="flex items-center gap-2">
                                    <a href="{{ route('products.show', $product) }}"
                                       class="px-3 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-xs font-semibold text-slate-700 transition">
                                        Ver
                                    </a>

                                    @if($product->isInStock())
                                        <form method="POST" action="{{ route('cart.add', $product) }}">
                                            @csrf
                                            <input type="hidden" name="quantity" value="1">
                                            <button type="submit"
                                                    class="px-3.5 py-2 rounded-xl bg-slate-900 hover:bg-amber-600 text-white text-xs font-semibold transition cursor-pointer">
                                                + Carrito
                                            </button>
                                        </form>
                                    @endif
                                </div>
                            </div>
                        </div>
                    </article>
                @endforeach
            </div>

            <div class="mt-8">
                {{ $products->links() }}
            </div>
        @endif
    </section>
</div>
@endsection
