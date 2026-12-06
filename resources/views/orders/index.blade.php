@extends('layouts.app')

@section('title', 'Mis pedidos')

@section('content')
<div class="mb-6">
    <h1 class="text-2xl font-bold text-slate-900">Mis pedidos</h1>
    <p class="text-sm text-slate-600 mt-1">Consulta el historial de tus compras y el estado de envío en tiempo real.</p>
</div>

@if($orders->isEmpty())
    <div class="bg-white rounded-2xl border border-slate-200 p-12 text-center shadow-xs">
        <p class="text-lg font-semibold text-slate-800">Aún no has realizado compras</p>
        <a href="{{ route('products.index') }}" class="inline-block mt-4 px-5 py-2.5 rounded-xl bg-amber-500 hover:bg-amber-600 text-white text-sm font-semibold transition">
            Explorar productos
        </a>
    </div>
@else
    <div class="space-y-4">
        @foreach($orders as $order)
            @php
                $badgeClasses = match ($order->shipping_status) {
                    'delivered' => 'bg-emerald-100 text-emerald-800',
                    'shipped' => 'bg-blue-100 text-blue-800',
                    'processing' => 'bg-amber-100 text-amber-800',
                    'cancelled' => 'bg-red-100 text-red-800',
                    default => 'bg-slate-100 text-slate-800',
                };
            @endphp
            <div class="bg-white rounded-2xl border border-slate-200 p-6 shadow-xs flex flex-col md:flex-row md:items-center justify-between gap-4">
                <div>
                    <div class="flex flex-wrap items-center gap-3">
                        <span class="font-bold text-slate-900 text-lg">{{ $order->order_number }}</span>
                        <span class="px-3 py-1 rounded-full text-xs font-semibold {{ $badgeClasses }}">
                            {{ $order->statusLabel() }}
                        </span>
                    </div>
                    <p class="text-xs text-slate-500 mt-1">
                        Realizado el {{ $order->created_at->format('d/m/Y H:i') }} · {{ $order->items->sum('quantity') }} artículos
                    </p>
                    <p class="text-sm text-slate-600 mt-2">
                        {{ $order->items->pluck('product_name')->implode(', ') }}
                    </p>
                </div>

                <div class="flex items-center gap-4">
                    <span class="text-xl font-extrabold text-slate-900">{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
                    <a href="{{ route('orders.show', $order) }}" class="px-4 py-2 rounded-xl border border-slate-200 hover:bg-slate-100 text-sm font-semibold text-slate-700 transition">
                        Ver detalle
                    </a>
                </div>
            </div>
        @endforeach
    </div>

    <div class="mt-6">
        {{ $orders->links() }}
    </div>
@endif
@endsection
