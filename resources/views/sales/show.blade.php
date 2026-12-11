@extends('layouts.app')

@section('title', 'Detalle de Venta')

@section('content')
<div class="max-w-5xl mx-auto space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="mt-6">
        <a href="{{ route('sales.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#A99A8D] hover:text-[#E8B875] transition mb-5">
            <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                      d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a ventas
        </a>

        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-xs font-semibold uppercase tracking-wider text-[#D99A55]">
                    Gestión comercial
                </p>
                <h1 class="text-2xl font-semibold text-[#F3EAE0] mt-1">
                    Venta #{{ $sale->id }}
                </h1>
                <p class="text-sm text-[#A99A8D] mt-1">
                    Detalle de la operación registrada
                </p>
            </div>

            <span class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-[#66765A]/20 text-[#A8BE91] text-sm font-medium">
                <span class="w-2 h-2 rounded-full bg-[#91A978]"></span>
                Venta registrada
            </span>
        </div>
    </div>

    {{-- TOTAL DESTACADO --}}
    <div class="relative overflow-hidden bg-gradient-to-br from-[#49352A] to-[#2D2621] border border-[#5A4232] rounded-2xl p-6 sm:p-8">

        <div class="absolute -right-8 -top-12 w-48 h-48 rounded-full bg-[#D99A55]/5"></div>

        <div class="relative flex flex-wrap items-center justify-between gap-6">
            <div>
                <p class="text-sm text-[#C4B5A6] font-medium">
                    Importe total de la venta
                </p>
                <p class="text-3xl sm:text-4xl font-bold text-[#E8B875] mt-2 tabular-nums">
                    $ {{ number_format($sale->total, 2) }}
                </p>
            </div>

            <div class="w-14 h-14 rounded-2xl bg-[#D99A55]/10 flex items-center justify-center">
                <svg class="w-7 h-7 text-[#E8B875]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                          d="M12 8c-1.7 0-3 .9-3 2s1.3 2 3 2 3 1 3 2-1.3 2-3 2m0-8V6m0 12v-2m9-4a9 9 0 1 1-18 0 9 9 0 0 1 18 0Z"/>
                </svg>
            </div>
        </div>

    </div>

    {{-- INFORMACIÓN DE LA OPERACIÓN --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

        <div class="px-6 py-5 border-b border-[#393029]">
            <h2 class="text-base font-semibold text-[#F3EAE0]">
                Información de la operación
            </h2>
            <p class="text-sm text-[#A99A8D] mt-1">
                Datos correspondientes al registro de la venta
            </p>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2">

            {{-- Número de venta --}}
            <div class="px-6 py-5 border-b border-[#393029] sm:border-r">
                <p class="text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                    Número de venta
                </p>
                <p class="text-[#F3EAE0] font-semibold mt-2">
                    #{{ $sale->id }}
                </p>
            </div>

            {{-- Fecha --}}
            <div class="px-6 py-5 border-b border-[#393029]">
                <p class="text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                    Fecha de venta
                </p>
                <p class="text-[#F3EAE0] font-medium mt-2">
                    {{ $sale->sold_at->format('d/m/Y') }}
                </p>
                <p class="text-sm text-[#A99A8D] mt-1">
                    {{ $sale->sold_at->format('H:i') }} hs
                </p>
            </div>

            {{-- Método de pago --}}
            <div class="px-6 py-5 sm:border-r">
                <p class="text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                    Método de pago
                </p>

                <div class="mt-2">
                    @switch($sale->payment_method)
                        @case('cash')
                            <span class="inline-flex items-center gap-2 text-[#A8BE91] font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#91A978]"></span>
                                Efectivo
                            </span>
                            @break
                        @case('card')
                            <span class="inline-flex items-center gap-2 text-[#E8B875] font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#D99A55]"></span>
                                Tarjeta
                            </span>
                            @break
                        @case('qr')
                            <span class="inline-flex items-center gap-2 text-[#A9B9DC] font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#8299C5]"></span>
                                QR
                            </span>
                            @break
                        @default
                            <span class="inline-flex items-center gap-2 text-[#C4B5A6] font-medium">
                                <span class="w-2 h-2 rounded-full bg-[#A99A8D]"></span>
                                Otro
                            </span>
                    @endswitch
                </div>
            </div>

            {{-- Estado --}}
            <div class="px-6 py-5">
                <p class="text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                    Estado del pedido
                </p>
                <div class="mt-2">
                    <span class="inline-flex items-center gap-2 text-[#A8BE91] font-medium">
                        <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                  d="m5 12 4 4L19 6"/>
                        </svg>
                        Entregado
                    </span>
                </div>
            </div>

        </div>
    </div>

    {{-- PEDIDO ASOCIADO --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl p-6">

        <div class="flex items-center gap-4">
            <div class="w-12 h-12 shrink-0 rounded-xl bg-[#49352A] flex items-center justify-center">
                <svg class="w-6 h-6 text-[#D99A55]" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="1.7"
                          d="M3 3h2l2.4 12.2a2 2 0 0 0 2 1.6h8.8a2 2 0 0 0 2-1.6L22 8H6"/>
                    <circle cx="10" cy="21" r="1"/>
                    <circle cx="18" cy="21" r="1"/>
                </svg>
            </div>

            <div class="flex-1 min-w-0">
                <p class="text-xs font-medium uppercase tracking-wide text-[#A99A8D]">
                    Pedido asociado
                </p>
                <p class="text-lg font-semibold text-[#F3EAE0] mt-1">
                    Pedido #{{ $sale->order->id }}
                </p>
                <p class="text-sm text-[#A99A8D] mt-1">
                    Esta venta se generó a partir de la entrega del pedido
                </p>
            </div>

            <span class="hidden sm:inline-flex items-center px-3 py-1.5 rounded-lg bg-[#66765A]/20 text-[#A8BE91] text-xs font-medium">
                Entregado
            </span>
        </div>

    </div>

</div>
@endsection