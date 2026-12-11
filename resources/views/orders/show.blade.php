@extends('layouts.app')

@section('title', 'Detalle del pedido')

@section('content')
<div class="max-w-6xl space-y-8 pb-12">

    @php
        $statusMap = [
            'received' => [
                'label' => 'Recibido',
                'classes' => 'bg-blue-500/10 text-blue-300 border-blue-500/20',
                'dot' => 'bg-blue-400',
            ],
            'preparing' => [
                'label' => 'En preparación',
                'classes' => 'bg-amber-500/10 text-amber-300 border-amber-500/20',
                'dot' => 'bg-amber-400',
            ],
            'on_the_way' => [
                'label' => 'En camino',
                'classes' => 'bg-purple-500/10 text-purple-300 border-purple-500/20',
                'dot' => 'bg-purple-400',
            ],
            'delivered' => [
                'label' => 'Entregado',
                'classes' => 'bg-green-500/10 text-green-300 border-green-500/20',
                'dot' => 'bg-green-400',
            ],
            'canceled' => [
                'label' => 'Cancelado',
                'classes' => 'bg-red-500/10 text-red-300 border-red-500/20',
                'dot' => 'bg-red-400',
            ],
        ];

        $status = $statusMap[$order->status] ?? [
            'label' => 'Desconocido',
            'classes' => 'bg-[#493D33] text-[#C4B5A6] border-[#493D33]',
            'dot' => 'bg-[#A99A8D]',
        ];
    @endphp

    {{-- HEADER --}}
    <div>
        <a
            href="{{ route('orders.index') }}"
            class="mb-4 inline-flex items-center gap-2 text-sm text-[#A99A8D] transition hover:text-[#E8B875]"
        >
            <svg class="h-4 w-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a pedidos
        </a>

        <div class="flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
            <div>
                <p class="text-sm font-medium text-[#D99A55]">Gestión comercial</p>
                <h1 class="mt-1 text-3xl font-bold text-[#F3EAE0]">
                    Pedido <span class="text-[#D99A55]">#{{ $order->id }}</span>
                </h1>
                <p class="mt-2 text-sm text-[#A99A8D]">
                    Detalle y productos del pedido registrado.
                </p>
            </div>

            <div>
                <span class="inline-flex items-center gap-2 rounded-full border px-4 py-2 text-sm font-semibold {{ $status['classes'] }}">
                    <span class="h-2 w-2 rounded-full {{ $status['dot'] }}"></span>
                    {{ $status['label'] }}
                </span>
            </div>
        </div>
    </div>

    {{-- INFORMACIÓN GENERAL --}}
    <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg">
        <div class="flex items-center gap-3 border-b border-[#393029] px-6 py-5">
            <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"/>
                </svg>
            </div>
            <div>
                <h2 class="font-semibold text-[#F3EAE0]">Información general</h2>
                <p class="text-sm text-[#A99A8D]">Datos principales del pedido.</p>
            </div>
        </div>

        <div class="grid grid-cols-1 gap-6 p-6 sm:grid-cols-2 lg:grid-cols-3">
            <div>
                <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-[#8F8074]">
                    Cliente
                </p>
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 21v-2a4 4 0 00-4-4H6a4 4 0 00-4 4v2m16-10a4 4 0 100-8 4 4 0 000 8zM12 7a4 4 0 11-8 0 4 4 0 018 0z"/>
                    </svg>
                    <p class="font-semibold text-[#F3EAE0]">
                        {{ $order->customer_name }}
                    </p>
                </div>
            </div>

            <div>
                <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-[#8F8074]">
                    Tipo de pedido
                </p>
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6"/>
                    </svg>
                    <p class="font-semibold text-[#F3EAE0]">
                        {{ $order->order_type === 'delivery' ? 'Delivery' : 'En local' }}
                    </p>
                </div>
            </div>

            <div>
                <p class="mb-1.5 text-xs font-semibold uppercase tracking-wide text-[#8F8074]">
                    Fecha del pedido
                </p>
                <div class="flex items-center gap-2">
                    <svg class="h-4 w-4 shrink-0 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 7V3m8 4V3m-9 8h10M5 21h14a2 2 0 002-2V7a2 2 0 00-2-2H5a2 2 0 00-2 2v12a2 2 0 002 2z"/>
                    </svg>
                    <p class="font-semibold text-[#F3EAE0]">
                        {{ $order->created_at->format('d/m/Y H:i') }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- DATOS ADICIONALES --}}
    @if(($order->order_type === 'delivery' && $order->address) || $order->notes)
        <div class="grid grid-cols-1 gap-4 {{ $order->order_type === 'delivery' && $order->address && $order->notes ? 'md:grid-cols-2' : '' }}">

            @if($order->order_type === 'delivery' && $order->address)
                <section class="rounded-2xl border border-[#393029] bg-[#2D2621] p-5">
                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#49352A] text-[#D99A55]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M17.657 16.657L13.414 20.9a2 2 0 01-2.828 0l-4.243-4.243a8 8 0 1111.314 0z"/>
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-[#F3EAE0]">Dirección de entrega</h2>
                    </div>
                    <p class="text-sm leading-relaxed text-[#C4B5A6]">
                        {{ $order->address }}
                    </p>
                </section>
            @endif

            @if($order->notes)
                <section class="rounded-2xl border border-[#393029] bg-[#2D2621] p-5">
                    <div class="mb-3 flex items-center gap-2">
                        <div class="flex h-9 w-9 items-center justify-center rounded-lg bg-[#49352A] text-[#D99A55]">
                            <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M8 10h8m-8 4h5m-9 7l3.5-3.5H19a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v16z"/>
                            </svg>
                        </div>
                        <h2 class="font-semibold text-[#F3EAE0]">Notas del pedido</h2>
                    </div>
                    <p class="text-sm leading-relaxed text-[#C4B5A6]">
                        {{ $order->notes }}
                    </p>
                </section>
            @endif
        </div>
    @endif

    {{-- PRODUCTOS --}}
    <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#2D2621] shadow-lg">
        <div class="flex items-center justify-between border-b border-[#393029] px-6 py-5">
            <div class="flex items-center gap-3">
                <div class="flex h-10 w-10 items-center justify-center rounded-xl bg-[#49352A] text-[#D99A55]">
                    <svg class="h-5 w-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M3 3h2l2.4 12.4a2 2 0 002 1.6h8.8a2 2 0 002-1.6L22 8H6"/>
                        <circle cx="10" cy="21" r="1"/>
                        <circle cx="18" cy="21" r="1"/>
                    </svg>
                </div>
                <div>
                    <h2 class="font-semibold text-[#F3EAE0]">Productos del pedido</h2>
                    <p class="text-sm text-[#A99A8D]">Detalle de los artículos incluidos.</p>
                </div>
            </div>

            <span class="rounded-lg bg-[#49352A] px-3 py-1.5 text-xs font-semibold text-[#E8B875]">
                {{ $order->products->count() }} productos
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full min-w-[650px] text-sm">
                <thead class="bg-[#332B25] text-xs uppercase tracking-wide text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-semibold">Producto</th>
                        <th class="px-6 py-4 text-center font-semibold">Cantidad</th>
                        <th class="px-6 py-4 text-right font-semibold">Precio unitario</th>
                        <th class="px-6 py-4 text-right font-semibold">Subtotal</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">
                    @foreach($order->products as $item)
                        <tr class="transition hover:bg-[#332B25]">
                            <td class="px-6 py-4">
                                <div class="font-medium text-[#F3EAE0]">
                                    {{ $item->product->name }}
                                </div>
                            </td>

                            <td class="px-6 py-4 text-center">
                                <span class="inline-flex min-w-9 items-center justify-center rounded-lg bg-[#49352A] px-2.5 py-1.5 font-semibold text-[#E8DCCF]">
                                    {{ $item->quantity }}
                                </span>
                            </td>

                            <td class="px-6 py-4 text-right text-[#C4B5A6]">
                                $ {{ number_format($item->unit_price, 2, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right font-semibold text-[#F3EAE0]">
                                $ {{ number_format($item->subtotal, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- TOTAL --}}
    <div class="flex justify-end">
        <section class="w-full overflow-hidden rounded-2xl border border-[#493D33] bg-[#2D2621] shadow-lg md:max-w-sm">
            <div class="p-6">
                <p class="text-sm font-medium text-[#A99A8D]">Importe total del pedido</p>
                <p class="mt-2 text-3xl font-bold tracking-tight text-[#E8B875]">
                    $ {{ number_format($order->total, 2, ',', '.') }}
                </p>
            </div>
            <div class="border-t border-[#493D33] bg-[#332B25] px-6 py-3">
                <p class="text-xs text-[#A99A8D]">
                    Pedido #{{ $order->id }}
                </p>
            </div>
        </section>
    </div>

</div>
@endsection