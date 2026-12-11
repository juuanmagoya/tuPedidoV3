@extends('layouts.app')

@section('title', 'Ventas')

@section('content')
<div class="space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="flex items-center justify-between mt-6">
        <div>
            <p class="text-xs font-semibold uppercase tracking-wider text-[#D99A55]">
                Gestión comercial
            </p>
            <h1 class="text-2xl font-semibold text-[#F3EAE0] mt-1">
                Ventas
            </h1>
            <p class="text-sm text-[#A99A8D] mt-1">
                Ventas generadas automáticamente desde pedidos entregados
            </p>
        </div>
    </div>

    {{-- FILTROS --}}
    <form method="GET"
          class="bg-[#2D2621] border border-[#393029] rounded-2xl p-5 sm:p-6">

        <div class="flex items-center gap-2 mb-5">
            <svg class="w-5 h-5 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.8"
                      d="M3 4h18M6 10h12m-9 6h6m-4 4h2"/>
            </svg>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">
                Filtrar ventas
            </h2>
        </div>

        <div class="flex flex-wrap gap-5 items-end">

            {{-- Fecha desde --}}
            <div class="flex-1 min-w-[180px]">
                <label for="date_from" class="block text-sm text-[#C4B5A6] mb-2">
                    Desde
                </label>
                <input type="date"
                       id="date_from"
                       name="date_from"
                       value="{{ request('date_from') }}"
                       class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition">
            </div>

            {{-- Fecha hasta --}}
            <div class="flex-1 min-w-[180px]">
                <label for="date_to" class="block text-sm text-[#C4B5A6] mb-2">
                    Hasta
                </label>
                <input type="date"
                       id="date_to"
                       name="date_to"
                       value="{{ request('date_to') }}"
                       class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition">
            </div>

            {{-- Método de pago --}}
            <div class="flex-1 min-w-[180px]">
                <label for="payment_method" class="block text-sm text-[#C4B5A6] mb-2">
                    Método de pago
                </label>
                <select id="payment_method"
                        name="payment_method"
                        class="w-full bg-[#3A3029] border border-[#493D33] rounded-xl px-3 py-2.5 text-sm text-[#F3EAE0] focus:border-[#D99A55] focus:ring-2 focus:ring-[#D99A55]/20 focus:outline-none transition">
                    <option value="">Todos</option>
                    <option value="cash" {{ request('payment_method') == 'cash' ? 'selected' : '' }}>Efectivo</option>
                    <option value="card" {{ request('payment_method') == 'card' ? 'selected' : '' }}>Tarjeta</option>
                    <option value="qr" {{ request('payment_method') == 'qr' ? 'selected' : '' }}>QR</option>
                    <option value="other" {{ request('payment_method') == 'other' ? 'selected' : '' }}>Otro</option>
                </select>
            </div>

            {{-- Botones --}}
            <div class="flex gap-3">
                <button type="submit"
                        class="inline-flex items-center gap-2 bg-[#D99A55] hover:bg-[#E8B875] text-[#211C19] px-5 py-2.5 rounded-xl text-sm font-semibold transition">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                              d="m21 21-4.3-4.3M11 18a7 7 0 1 1 0-14 7 7 0 0 1 0 14Z"/>
                    </svg>
                    Filtrar
                </button>

                <a href="{{ route('sales.index') }}"
                   class="inline-flex items-center px-5 py-2.5 rounded-xl text-sm font-medium text-[#C4B5A6] bg-[#3A3029] border border-[#493D33] hover:bg-[#493D33] hover:text-[#F3EAE0] transition">
                    Limpiar
                </a>
            </div>

        </div>
    </form>

    {{-- TABLA --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden shadow-xl">

        <div class="px-6 py-5 border-b border-[#393029]">
            <h2 class="text-base font-semibold text-[#F3EAE0]">
                Registro de ventas
            </h2>
            <p class="text-xs text-[#A99A8D] mt-1">
                Historial de operaciones realizadas
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">

                <thead class="bg-[#211C19] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">N.º</th>
                        <th class="px-6 py-4 text-left font-medium">Pedido</th>
                        <th class="px-6 py-4 text-left font-medium">Método de pago</th>
                        <th class="px-6 py-4 text-left font-medium">Total</th>
                        <th class="px-6 py-4 text-left font-medium">Fecha</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($sales as $sale)
                        <tr class="hover:bg-[#352C25] transition">

                            <td class="px-6 py-4 text-[#A99A8D] tabular-nums">
                                #{{ $sale->id }}
                            </td>

                            <td class="px-6 py-4">
                                <span class="font-medium text-[#F3EAE0]">
                                    Pedido #{{ $sale->order->id }}
                                </span>
                            </td>

                            <td class="px-6 py-4">
                                @switch($sale->payment_method)
                                    @case('cash')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#66765A]/20 text-[#A8BE91]">
                                            Efectivo
                                        </span>
                                        @break
                                    @case('card')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#49352A] text-[#E8B875]">
                                            Tarjeta
                                        </span>
                                        @break
                                    @case('qr')
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#353D52] text-[#A9B9DC]">
                                            QR
                                        </span>
                                        @break
                                    @default
                                        <span class="inline-flex items-center px-3 py-1 rounded-full text-xs font-medium bg-[#493D33] text-[#C4B5A6]">
                                            Otro
                                        </span>
                                @endswitch
                            </td>

                            <td class="px-6 py-4 text-[#A8BE91] font-semibold tabular-nums">
                                $ {{ number_format($sale->total, 2) }}
                            </td>

                            <td class="px-6 py-4 text-[#A99A8D] whitespace-nowrap">
                                {{ $sale->sold_at->format('d/m/Y H:i') }}
                            </td>

                            <td class="px-6 py-4 text-right">
                                <a href="{{ route('sales.show', $sale) }}"
                                   class="inline-flex items-center gap-1.5 text-[#D99A55] hover:text-[#E8B875] font-medium transition">
                                    Ver detalle
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                              d="M9 5l7 7-7 7"/>
                                    </svg>
                                </a>
                            </td>

                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-6 py-16 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-14 h-14 rounded-2xl bg-[#3A3029] flex items-center justify-center mb-4">
                                        <svg class="w-7 h-7 text-[#A99A8D]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.6"
                                                  d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                                            <circle cx="10" cy="21" r="1"/>
                                            <circle cx="18" cy="21" r="1"/>
                                        </svg>
                                    </div>
                                    <p class="text-[#F3EAE0] font-medium">
                                        No hay ventas registradas
                                    </p>
                                    <p class="text-sm text-[#A99A8D] mt-1">
                                        Las ventas aparecerán cuando se entreguen pedidos
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

        <div class="px-6 py-4 border-t border-[#393029]">
            {{ $sales->links() }}
        </div>

    </div>

</div>
@endsection