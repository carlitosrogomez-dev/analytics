@extends('layouts.app')

@section('title', 'Pedido ' . $order->order_number)

@section('content')
<div class="mb-6 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
    <div>
        <a href="{{ route('orders.index') }}" class="text-sm text-amber-600 hover:underline">&larr; Volver a mis pedidos</a>
        <h1 class="text-2xl font-bold text-slate-900 mt-1">Pedido {{ $order->order_number }}</h1>
        <p class="text-sm text-slate-500">Realizado el {{ $order->created_at->format('d/m/Y H:i') }}</p>
    </div>

    @if($order->shipping_status === \App\Models\Order::STATUS_PENDING)
        <form method="POST" action="{{ route('orders.cancel', $order) }}"
              onsubmit="return confirm('¿Seguro que deseas cancelar este pedido?');">
            @csrf
            <button type="submit" class="px-4 py-2 rounded-xl border border-red-200 bg-red-50 hover:bg-red-100 text-red-700 text-sm font-semibold transition cursor-pointer">
                Cancelar pedido
            </button>
        </form>
    @endif
</div>

<!-- Estado de envío -->
<div class="bg-white rounded-2xl border border-slate-200 p-6 mb-8 shadow-xs">
    <h2 class="text-base font-bold text-slate-900 mb-4">Estado del envío: <span class="text-amber-600">{{ $order->statusLabel() }}</span></h2>

    @if($order->shipping_status === \App\Models\Order::STATUS_CANCELLED)
        <div class="rounded-xl bg-red-50 border border-red-200 px-4 py-3 text-sm text-red-800">
            Este pedido fue cancelado y el stock de los productos fue restaurado.
        </div>
    @else
        @php
            $steps = [
                'pending' => 'Pendiente',
                'processing' => 'En preparación',
                'shipped' => 'Enviado',
                'delivered' => 'Entregado',
            ];
            $keys = array_keys($steps);
            $currentIndex = array_search($order->shipping_status, $keys, true);
        @endphp

        <div class="grid grid-cols-2 sm:grid-cols-4 gap-4">
            @foreach($steps as $key => $label)
                @php
                    $stepIdx = array_search($key, $keys, true);
                    $active = $currentIndex !== false && $stepIdx <= $currentIndex;
                @endphp
                <div class="p-3 rounded-xl border {{ $active ? 'border-amber-400 bg-amber-50 text-amber-900' : 'border-slate-200 bg-slate-50 text-slate-400' }}">
                    <p class="text-xs font-bold uppercase tracking-wider">Paso {{ $stepIdx + 1 }}</p>
                    <p class="font-semibold text-sm mt-0.5">{{ $label }}</p>
                </div>
            @endforeach
        </div>
    @endif
</div>

<div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Productos comprados -->
    <div class="lg:col-span-2 bg-white rounded-2xl border border-slate-200 overflow-hidden shadow-xs">
        <div class="px-6 py-4 border-b border-slate-100">
            <h2 class="font-bold text-slate-900">Productos comprados</h2>
        </div>
        <div class="divide-y divide-slate-100">
            @foreach($order->items as $item)
                <div class="px-6 py-4 flex items-center justify-between gap-4">
                    <div>
                        <p class="font-semibold text-slate-900">{{ $item->product_name }}</p>
                        <p class="text-xs text-slate-500">
                            {{ number_format((float) $item->unit_price, 2, ',', '.') }} € &times; {{ $item->quantity }}
                        </p>
                    </div>
                    <span class="font-bold text-slate-900">{{ number_format((float) $item->subtotal, 2, ',', '.') }} €</span>
                </div>
            @endforeach
        </div>
        <div class="px-6 py-4 bg-slate-50 border-t border-slate-200 flex items-center justify-between font-extrabold text-lg text-slate-900">
            <span>Total del pedido</span>
            <span>{{ number_format((float) $order->total, 2, ',', '.') }} €</span>
        </div>
    </div>

    <!-- Datos de envío -->
    <div class="lg:col-span-1 bg-white rounded-2xl border border-slate-200 p-6 shadow-xs space-y-3 text-sm">
        <h2 class="font-bold text-slate-900 text-base">Datos de entrega</h2>
        <p><span class="text-slate-500">Destinatario:</span> <strong class="text-slate-900">{{ $order->shipping_name }}</strong></p>
        <p><span class="text-slate-500">Email:</span> {{ $order->shipping_email }}</p>
        @if($order->shipping_phone)
            <p><span class="text-slate-500">Teléfono:</span> {{ $order->shipping_phone }}</p>
        @endif
        <p><span class="text-slate-500">Dirección:</span> {{ $order->shipping_address }}</p>
        <p><span class="text-slate-500">Ciudad / CP:</span> {{ $order->shipping_city }} ({{ $order->shipping_postal_code }})</p>
        @if($order->notes)
            <p class="pt-2 border-t border-slate-100"><span class="text-slate-500">Notas:</span> {{ $order->notes }}</p>
        @endif
    </div>
</div>
@endsection
