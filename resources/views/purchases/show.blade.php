 @extends('layouts.app')

@section('title', 'Detalle de compra')

@section('content')
<div class="max-w-5xl space-y-7 pb-24">

    {{-- ESTADO --}}
    @php
        $statusMap = [
            'pending' => [
                'label' => 'Pendiente',
                'class' => 'bg-[#493D26] text-[#E6C17D]',
                'dot' => 'bg-[#D9AD55]',
            ],
            'approved' => [
                'label' => 'Aprobada',
                'class' => 'bg-[#293D35] text-[#9DC5A7]',
                'dot' => 'bg-[#91B99A]',
            ],
            'in_transit' => [
                'label' => 'En tránsito',
                'class' => 'bg-[#393044] text-[#C4A8DC]',
                'dot' => 'bg-[#B99BD4]',
            ],
            'completed' => [
                'label' => 'Completada',
                'class' => 'bg-[#293D35] text-[#9DC5A7]',
                'dot' => 'bg-[#91B99A]',
            ],
            'cancelled' => [
                'label' => 'Cancelada',
                'class' => 'bg-[#492A27] text-[#E49A90]',
                'dot' => 'bg-[#D77C70]',
            ],
        ];

        $status = $statusMap[$purchase->status] ?? [
            'label' => 'Desconocido',
            'class' => 'bg-[#3A3029] text-[#C4B5A6]',
            'dot' => 'bg-[#A99A8D]',
        ];
    @endphp

    {{-- HEADER --}}
    <div class="mt-6">
        <a href="{{ route('purchases.index') }}"
           class="inline-flex items-center gap-2 text-sm text-[#A99A8D] hover:text-[#D99A55] transition-colors mb-4">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a compras
        </a>

        <div class="flex flex-col sm:flex-row sm:items-start sm:justify-between gap-4">
            <div>
                <p class="text-sm text-[#D99A55] font-medium mb-1">Detalle de compra</p>
                <h1 class="text-2xl font-semibold text-[#F3EAE0]">
                    Compra #{{ $purchase->id }}
                </h1>
                <p class="text-sm text-[#A99A8D] mt-1">
                    Información de la compra de insumos
                </p>
            </div>

            <span class="inline-flex items-center gap-2 self-start rounded-full px-3 py-1.5
                         text-xs font-semibold {{ $status['class'] }}">
                <span class="w-1.5 h-1.5 rounded-full {{ $status['dot'] }}"></span>
                {{ $status['label'] }}
            </span>
        </div>
    </div>

    {{-- INFORMACIÓN GENERAL --}}
    <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#393029]">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Información general</h2>
        </div>

        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-6">

            {{-- Proveedor --}}
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-[#A99A8D] mb-1">Proveedor</p>
                    <p class="text-sm font-semibold text-[#F3EAE0]">
                        {{ $purchase->supplier->name }}
                    </p>
                </div>
            </div>

            {{-- Fecha --}}
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M8 7V3m8 4V3M4 11h16M5 5h14a1 1 0 011 1v14H4V6a1 1 0 011-1z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-[#A99A8D] mb-1">Fecha de compra</p>
                    <p class="text-sm font-semibold text-[#F3EAE0]">
                        {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}
                    </p>
                </div>
            </div>

            {{-- Número --}}
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M9 5h6m-6 4h6m-6 4h6m-6 4h6M5 3h14a1 1 0 011 1v16H4V4a1 1 0 011-1z"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-[#A99A8D] mb-1">Número de compra</p>
                    <p class="text-sm font-semibold text-[#F3EAE0]">#{{ $purchase->id }}</p>
                </div>
            </div>

            {{-- Cantidad de insumos --}}
            <div class="flex items-start gap-3">
                <div class="w-10 h-10 rounded-xl bg-[#49352A] flex items-center justify-center shrink-0">
                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5 text-[#D99A55]"
                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                    </svg>
                </div>
                <div>
                    <p class="text-xs text-[#A99A8D] mb-1">Insumos registrados</p>
                    <p class="text-sm font-semibold text-[#F3EAE0]">
                        {{ $purchase->items->count() }}
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- NOTAS --}}
    @if($purchase->notes)
        <section class="bg-[#2D2621] border border-[#393029] rounded-2xl p-5">
            <div class="flex items-center gap-2 mb-2">
                <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#D99A55]"
                    fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M8 6h13M8 12h13M8 18h13M3 6h.01M3 12h.01M3 18h.01"/>
                </svg>
                <p class="text-sm font-semibold text-[#F3EAE0]">Notas</p>
            </div>
            <p class="text-sm text-[#C4B5A6] leading-relaxed">
                {{ $purchase->notes }}
            </p>
        </section>
    @endif

    {{-- INSUMOS --}}
    <section class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">
        <div class="px-6 py-4 border-b border-[#393029]">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Detalle de insumos</h2>
            <p class="text-xs text-[#A99A8D] mt-1">Productos y cantidades de esta compra</p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#261F1B] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Insumo</th>
                        <th class="px-6 py-4 text-center font-medium">Unidad</th>
                        <th class="px-6 py-4 text-right font-medium">Cantidad</th>
                        <th class="px-6 py-4 text-right font-medium">Precio unitario</th>
                        <th class="px-6 py-4 text-right font-medium">Total</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">
                    @foreach($purchase->items as $item)
                        <tr class="hover:bg-[#352C26] transition-colors">
                            <td class="px-6 py-4 text-[#F3EAE0] font-medium">
                                {{ $item->input->name }}
                            </td>

                            <td class="px-6 py-4 text-center text-[#A99A8D]">
                                {{ $item->unit }}
                            </td>

                            <td class="px-6 py-4 text-right text-[#C4B5A6] tabular-nums">
                                {{ number_format($item->quantity, 3, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right text-[#C4B5A6] tabular-nums whitespace-nowrap">
                                $ {{ number_format($item->unit_price, 2, ',', '.') }}
                            </td>

                            <td class="px-6 py-4 text-right text-[#F3EAE0] font-semibold tabular-nums whitespace-nowrap">
                                $ {{ number_format($item->total_price, 2, ',', '.') }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    {{-- TOTALES --}}
    <div class="flex justify-end">
        <div class="w-full sm:w-80 bg-[#2D2621] border border-[#393029] rounded-2xl p-5 space-y-3">
            <div class="flex items-center justify-between text-sm text-[#C4B5A6]">
                <span>Subtotal</span>
                <span class="tabular-nums">
                    $ {{ number_format($purchase->subtotal, 2, ',', '.') }}
                </span>
            </div>

            <div class="border-t border-[#493D33] pt-3 flex items-center justify-between">
                <span class="text-sm font-semibold text-[#F3EAE0]">Total</span>
                <span class="text-xl font-bold text-[#D99A55] tabular-nums">
                    $ {{ number_format($purchase->total, 2, ',', '.') }}
                </span>
            </div>
        </div>
    </div>

    {{-- ACCIONES --}}
    <div class="flex justify-end">
        <a
            href="{{ route('purchases.index') }}"
            class="inline-flex items-center gap-2 px-5 py-2.5 border border-[#493D33]
                   rounded-lg text-sm text-[#C4B5A6] hover:bg-[#3A3029]
                   hover:text-[#F3EAE0] transition-colors"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M15 19l-7-7 7-7"/>
            </svg>
            Volver a compras
        </a>
    </div>

</div>
@endsection