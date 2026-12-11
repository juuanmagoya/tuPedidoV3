@extends('layouts.app')

@section('title', 'Pedidos')

@section('content')
<div class="space-y-8 pb-24">

    {{-- ERRORES --}}
    @if ($errors->any())
        <div class="flex items-start gap-3 bg-[#5A2925]/30 border border-[#7A3932] text-[#E18B7E] rounded-xl px-4 py-3 text-sm">
            <svg class="w-5 h-5 shrink-0 mt-0.5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 9v4m0 4h.01M10.3 3.9 2.5 17a2 2 0 0 0 1.7 3h15.6a2 2 0 0 0 1.7-3L13.7 3.9a2 2 0 0 0-3.4 0Z"/>
            </svg>
            <div>{{ $errors->first() }}</div>
        </div>
    @endif

    {{-- HEADER --}}
    <div class="flex flex-wrap items-center justify-between gap-4 mt-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#D99A55]">
                Gestión comercial
            </p>
            <h1 class="text-2xl font-semibold text-[#F3EAE0] mt-1">
                Pedidos
            </h1>
            <p class="text-sm text-[#A99A8D] mt-1">
                Gestión y seguimiento de pedidos de clientes
            </p>
        </div>

        <a href="{{ route('orders.create') }}"
           class="inline-flex items-center gap-2 bg-[#D99A55] hover:bg-[#E8B875] text-[#211C19] px-5 py-2.5 rounded-xl text-sm font-semibold transition shadow-lg shadow-black/10">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M12 5v14m-7-7h14"/>
            </svg>
            Nuevo pedido
        </a>
    </div>

    {{-- FILTROS --}}
    <form method="GET"
          class="bg-[#2D2621] border border-[#393029] rounded-2xl p-5 sm:p-6">

        <div class="flex items-center gap-2 mb-5">
            <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M3 4h18M6 10h12m-9 6h6"/>
            </svg>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">
                Filtrar pedidos
            </h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-5 gap-4 items-end">

            {{-- Cliente --}}
            <div>
                <label for="customer" class="block text-sm text-[#C4B5A6] mb-2">
                    Cliente
                </label>
                <input
                    type="text"
                    id="customer"
                    name="customer"
                    value="{{ request('customer') }}"
                    placeholder="Buscar por nombre..."
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] placeholder-[#8F8074] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                >
            </div>

            {{-- Estado --}}
            <div>
                <label for="status" class="block text-sm text-[#C4B5A6] mb-2">
                    Estado
                </label>
                <select
                    id="status"
                    name="status"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                >
                    <option value="">Todos</option>
                    <option value="received" @selected(request('status') === 'received')>Recibido</option>
                    <option value="preparing" @selected(request('status') === 'preparing')>En preparación</option>
                    <option value="on_the_way" @selected(request('status') === 'on_the_way')>En camino</option>
                    <option value="delivered" @selected(request('status') === 'delivered')>Entregado</option>
                    <option value="canceled" @selected(request('status') === 'canceled')>Cancelado</option>
                </select>
            </div>

            {{-- Desde --}}
            <div>
                <label for="from" class="block text-sm text-[#C4B5A6] mb-2">
                    Desde
                </label>
                <input
                    type="date"
                    id="from"
                    name="from"
                    value="{{ request('from') }}"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                    style="color-scheme: dark;"
                >
            </div>

            {{-- Hasta --}}
            <div>
                <label for="to" class="block text-sm text-[#C4B5A6] mb-2">
                    Hasta
                </label>
                <input
                    type="date"
                    id="to"
                    name="to"
                    value="{{ request('to') }}"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition"
                    style="color-scheme: dark;"
                >
            </div>

            {{-- Acciones --}}
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="flex-1 inline-flex items-center justify-center gap-2 bg-[#D99A55] hover:bg-[#E8B875] text-[#211C19] px-4 py-2.5 rounded-xl text-sm font-semibold transition"
                >
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.3-4.3M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14Z"/>
                    </svg>
                    Filtrar
                </button>

                <a
                    href="{{ route('orders.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5 border border-[#493D33] rounded-xl text-sm text-[#C4B5A6] hover:bg-[#3A3029] hover:text-[#F3EAE0] transition"
                >
                    Limpiar
                </a>
            </div>

        </div>
    </form>

    {{-- TABLA --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden shadow-xl">

        <div class="px-6 py-5 border-b border-[#393029]">
            <h2 class="text-base font-semibold text-[#F3EAE0]">
                Registro de pedidos
            </h2>
            <p class="text-xs text-[#A99A8D] mt-1">
                Consultá y administrá los pedidos registrados
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-[#211C19] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Cliente</th>
                        <th class="px-6 py-4 text-left font-medium">Fecha</th>
                        <th class="px-6 py-4 text-left font-medium">Estado</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($orders as $order)
                        <tr class="hover:bg-[#352C25] transition">

                            {{-- Cliente --}}
                            <td class="px-6 py-4">
                                <span class="font-medium text-[#F3EAE0]">
                                    {{ $order->customer_name }}
                                </span>
                            </td>

                            {{-- Fecha --}}
                            <td class="px-6 py-4 text-[#A99A8D] whitespace-nowrap">
                                {{ $order->created_at->format('d/m/Y') }}
                            </td>

                            {{-- Estado --}}
                            <td class="px-6 py-4 min-w-[190px]">
                                <form
                                    method="POST"
                                    action="{{ route('orders.change-status', $order) }}"
                                >
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        @if($order->status === 'delivered' || $order->status === 'canceled') disabled @endif
                                        @class([
                                            'w-full rounded-xl px-3 py-2 text-xs font-medium border focus:outline-none transition',
                                            'bg-[#66765A]/20 border-[#66765A]/40 text-[#A8BE91]' => $order->status === 'delivered',
                                            'bg-[#5A2925]/30 border-[#7A3932]/50 text-[#E18B7E]' => $order->status === 'canceled',
                                            'bg-[#49352A] border-[#5A4232] text-[#E8B875]' => $order->status === 'preparing',
                                            'bg-[#353D52] border-[#454F68] text-[#A9B9DC]' => $order->status === 'on_the_way',
                                            'bg-[#3A3029] border-[#493D33] text-[#C4B5A6]' => $order->status === 'received',
                                        ])
                                    >

                                        @foreach([
                                            'received'   => 'Recibido',
                                            'preparing'  => 'En preparación',
                                            'on_the_way' => 'En camino',
                                            'delivered'  => 'Entregado',
                                            'canceled'   => 'Cancelado',
                                        ] as $value => $label)

                                            @if(
                                                $order->status === $value ||
                                                ($order->status === 'received' && in_array($value, ['preparing', 'canceled'])) ||
                                                ($order->status === 'preparing' && in_array($value, ['on_the_way', 'canceled'])) ||
                                                ($order->status === 'on_the_way' && $value === 'delivered')
                                            )
                                                <option
                                                    value="{{ $value }}"
                                                    @selected($order->status === $value)
                                                >
                                                    {{ $label }}
                                                </option>
                                            @endif

                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4 whitespace-nowrap">

                                    {{-- FACTURA --}}
                                    <a
                                        href="{{ route('orders.invoice', $order) }}"
                                        class="inline-flex items-center gap-1.5 text-[#C4B5A6] hover:text-[#F3EAE0] text-sm transition"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M7 3h8l4 4v14H7a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2Z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M15 3v5h5M9 13h6m-6 4h6"/>
                                        </svg>
                                        Factura
                                    </a>

                                    {{-- EDITAR --}}
                                    @if($order->canBeEdited())
                                        <a
                                            href="{{ route('orders.edit', $order) }}"
                                            class="inline-flex items-center gap-1.5 text-[#D99A55] hover:text-[#E8B875] text-sm transition"
                                        >
                                            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                      d="m16.862 3.487 3.651 3.651M4 20l4.125-1.412L19.95 6.77a2.25 2.25 0 0 0-3.182-3.182L4.943 15.412 4 20Z"/>
                                            </svg>
                                            Editar
                                        </a>
                                    @endif

                                    {{-- CANCELAR --}}
                                    @if(!in_array($order->status, ['cancelled', 'delivered']))
                                        <div x-data>
                                            <form
                                                x-ref="cancelForm{{ $order->id }}"
                                                action="{{ route('orders.cancel', $order) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="button"
                                                    @click="$store.modal.show({
                                                        title: 'Cancelar pedido',
                                                        message: '¿Seguro que deseas cancelar este pedido?',
                                                        onConfirm: () => $refs.cancelForm{{ $order->id }}.submit()
                                                    })"
                                                    class="inline-flex items-center gap-1.5 text-[#E18B7E] hover:text-[#F0A69B] text-sm transition"
                                                >
                                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                              d="M6 7h12m-10 0 .7 12h6.6l.7-12M9 7V4h6v3m-4 4v5m2-5v5"/>
                                                    </svg>
                                                    Cancelar
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    {{-- VER --}}
                                    <a
                                        href="{{ route('orders.show', $order) }}"
                                        class="inline-flex items-center gap-1.5 text-[#D99A55] hover:text-[#E8B875] text-sm font-medium transition"
                                    >
                                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                                                  d="M2.5 12s3.4-7 9.5-7 9.5 7 9.5 7-3.4 7-9.5 7-9.5-7-9.5-7Z"/>
                                            <circle cx="12" cy="12" r="3"/>
                                        </svg>
                                        Ver
                                    </a>

                                </div>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-[#3A3029] flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7 text-[#A99A8D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                                                  d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                                            <circle cx="10" cy="21" r="1"/>
                                            <circle cx="18" cy="21" r="1"/>
                                        </svg>
                                    </div>
                                    <p class="text-[#F3EAE0] font-medium">
                                        No hay pedidos registrados
                                    </p>
                                    <p class="text-sm text-[#A99A8D] mt-1">
                                        Los pedidos que registres aparecerán en este listado
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        @if(method_exists($orders, 'links'))
            <div class="px-6 py-4 border-t border-[#393029]">
                {{ $orders->links() }}
            </div>
        @endif

    </div>

</div>
@endsection