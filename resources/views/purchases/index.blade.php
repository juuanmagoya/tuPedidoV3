 @extends('layouts.app')

@section('title', 'Compras')

@section('content')
<div class="space-y-8 pb-24">

    {{-- HEADER --}}
    <div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mt-6">
        <div>
            <p class="text-sm text-[#D99A55] font-medium mb-1">Gestión de compras</p>
            <h1 class="text-2xl font-semibold text-[#F3EAE0]">Compras</h1>
            <p class="text-sm text-[#A99A8D] mt-1">
                Registro de compras de insumos a proveedores
            </p>
        </div>

        <a
            href="{{ route('purchases.create') }}"
            class="inline-flex items-center justify-center gap-2 bg-[#B96745] hover:bg-[#C97853]
                   text-[#FFF8F0] px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors"
        >
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4" fill="none"
                viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round" d="M12 5v14m7-7H5"/>
            </svg>
            Nueva compra
        </a>
    </div>

    {{-- ERRORES --}}
    @if ($errors->any())
        <div class="rounded-xl border border-[#7A3931] bg-[#3B211E] px-4 py-3 text-sm text-[#E9A097]">
            {{ $errors->first() }}
        </div>
    @endif

    {{-- FILTROS --}}
    <form method="GET" class="bg-[#2D2621] border border-[#393029] rounded-2xl p-5 space-y-4">
        <div class="flex items-center gap-2">
            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#D99A55]"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="2">
                <path stroke-linecap="round" stroke-linejoin="round"
                    d="M3 4h18M6 8h12M9 12h6m-4 4h2m-1 0v4"/>
            </svg>
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Filtros de búsqueda</h2>
        </div>

        <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-4 items-end">

            {{-- Estado --}}
            <div>
                <label class="block text-sm text-[#C4B5A6] mb-1.5">Estado</label>
                <select
                    name="status"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                >
                    <option value="">Todos</option>
                    <option value="pending" @selected(request('status') === 'pending')>Pendiente</option>
                    <option value="approved" @selected(request('status') === 'approved')>Aprobada</option>
                    <option value="in_transit" @selected(request('status') === 'in_transit')>En camino</option>
                    <option value="completed" @selected(request('status') === 'completed')>Completada</option>
                    <option value="cancelled" @selected(request('status') === 'cancelled')>Cancelada</option>
                </select>
            </div>

            {{-- Desde --}}
            <div>
                <label class="block text-sm text-[#C4B5A6] mb-1.5">Desde</label>
                <input
                    type="date"
                    name="from"
                    value="{{ request('from') }}"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                    style="color-scheme: dark;"
                >
            </div>

            {{-- Hasta --}}
            <div>
                <label class="block text-sm text-[#C4B5A6] mb-1.5">Hasta</label>
                <input
                    type="date"
                    name="to"
                    value="{{ request('to') }}"
                    class="w-full bg-[#3A3029] border border-[#493D33] rounded-lg px-3 py-2.5
                           text-sm text-[#F3EAE0] focus:outline-none focus:border-[#D99A55] transition-colors"
                    style="color-scheme: dark;"
                >
            </div>

            {{-- Acciones --}}
            <div class="flex gap-2">
                <button
                    type="submit"
                    class="flex-1 bg-[#B96745] hover:bg-[#C97853] text-[#FFF8F0]
                           px-4 py-2.5 rounded-lg text-sm font-semibold transition-colors"
                >
                    Filtrar
                </button>

                <a
                    href="{{ route('purchases.index') }}"
                    class="inline-flex items-center justify-center px-4 py-2.5
                           border border-[#493D33] rounded-lg text-sm text-[#C4B5A6]
                           hover:bg-[#3A3029] hover:text-[#F3EAE0] transition-colors"
                >
                    Limpiar
                </a>
            </div>
        </div>
    </form>

    {{-- TABLA --}}
    <div class="bg-[#2D2621] border border-[#393029] rounded-2xl overflow-hidden">

        <div class="px-5 py-4 border-b border-[#393029]">
            <h2 class="text-sm font-semibold text-[#F3EAE0]">Compras registradas</h2>
            <p class="text-xs text-[#A99A8D] mt-1">
                Historial de compras realizadas a proveedores
            </p>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-sm">
                <thead class="bg-[#261F1B] text-[#A99A8D]">
                    <tr>
                        <th class="px-6 py-4 text-left font-medium">Proveedor</th>
                        <th class="px-6 py-4 text-left font-medium">Fecha</th>
                        <th class="px-6 py-4 text-left font-medium">Estado</th>
                        <th class="px-6 py-4 text-right font-medium">Acciones</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-[#393029]">

                    @forelse($purchases as $purchase)
                        <tr class="hover:bg-[#352C26] transition-colors">

                            <td class="px-6 py-4">
                                <div class="flex items-center gap-3">
                                    <div class="w-9 h-9 rounded-lg bg-[#49352A] flex items-center justify-center shrink-0">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4 text-[#D99A55]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M3 21h18M5 21V7l8-4v18M19 21V11l-6-4M9 9v.01M9 12v.01M9 15v.01M9 18v.01M14 12v.01M14 15v.01M14 18v.01"/>
                                        </svg>
                                    </div>
                                    <span class="font-medium text-[#F3EAE0]">
                                        {{ $purchase->supplier->name }}
                                    </span>
                                </div>
                            </td>

                            <td class="px-6 py-4 text-[#C4B5A6]">
                                {{ \Carbon\Carbon::parse($purchase->purchase_date)->format('d/m/Y') }}
                            </td>

                            {{-- Estado --}}
                            <td class="px-6 py-4">
                                @php
                                    $statusMap = [
                                        'pending' => ['label' => 'Pendiente', 'class' => 'bg-[#493D26] text-[#E6C17D]', 'dot' => 'bg-[#D9AD55]'],
                                        'approved' => ['label' => 'Aprobada', 'class' => 'bg-[#293D35] text-[#9DC5A7]', 'dot' => 'bg-[#91B99A]'],
                                        'in_transit' => ['label' => 'En camino', 'class' => 'bg-[#393044] text-[#C4A8DC]', 'dot' => 'bg-[#B99BD4]'],
                                        'completed' => ['label' => 'Completada', 'class' => 'bg-[#293D35] text-[#9DC5A7]', 'dot' => 'bg-[#91B99A]'],
                                        'cancelled' => ['label' => 'Cancelada', 'class' => 'bg-[#492A27] text-[#E49A90]', 'dot' => 'bg-[#D77C70]'],
                                    ];

                                    $status = $statusMap[$purchase->status] ?? [
                                        'label' => 'Desconocido',
                                        'class' => 'bg-[#3A3029] text-[#C4B5A6]',
                                        'dot' => 'bg-[#A99A8D]',
                                    ];
                                @endphp

                                <form method="POST" action="{{ route('purchases.change-status', $purchase) }}">
                                    @csrf
                                    @method('PATCH')

                                    <select
                                        name="status"
                                        onchange="this.form.submit()"
                                        @disabled($purchase->status === 'cancelled')
                                        class="rounded-lg border-0 px-3 py-1.5 text-xs font-semibold
                                               focus:outline-none focus:ring-1 focus:ring-[#D99A55]
                                               {{ $status['class'] }}
                                               disabled:opacity-70 disabled:cursor-not-allowed"
                                    >
                                        @foreach([
                                            'pending' => 'Pendiente',
                                            'approved' => 'Aprobada',
                                            'in_transit' => 'En camino',
                                            'completed' => 'Completada',
                                            'cancelled' => 'Cancelada'
                                        ] as $value => $label)
                                            <option value="{{ $value }}" @selected($purchase->status === $value)>
                                                {{ $label }}
                                            </option>
                                        @endforeach
                                    </select>
                                </form>
                            </td>

                            {{-- Acciones --}}
                            <td class="px-6 py-4">
                                <div class="flex items-center justify-end gap-4">

                                    @if(in_array($purchase->status, ['pending', 'approved']))
                                        <a
                                            href="{{ route('purchases.edit', $purchase) }}"
                                            class="inline-flex items-center gap-1.5 text-[#D99A55]
                                                   hover:text-[#E8B875] text-sm transition-colors"
                                        >
                                            <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                <path stroke-linecap="round" stroke-linejoin="round"
                                                    d="M16.862 3.487a2.25 2.25 0 013.182 3.182L7.125 19.588 3 21l1.412-4.125L16.862 3.487z"/>
                                            </svg>
                                            Editar
                                        </a>
                                    @endif

                                    @if(!in_array($purchase->status, ['cancelled', 'completed']))
                                        <div x-data>
                                            <form
                                                x-ref="cancelForm{{ $purchase->id }}"
                                                action="{{ route('purchases.cancel', $purchase) }}"
                                                method="POST"
                                            >
                                                @csrf
                                                @method('PATCH')

                                                <button
                                                    type="button"
                                                    @click="$store.modal.show({
                                                        title: 'Cancelar compra',
                                                        message: '¿Estás seguro de cancelar esta compra?',
                                                        onConfirm: () => $refs.cancelForm{{ $purchase->id }}.submit()
                                                    })"
                                                    class="inline-flex items-center gap-1.5 text-[#D77C70]
                                                           hover:text-[#E99B91] text-sm transition-colors"
                                                >
                                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                                        fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                                        <path stroke-linecap="round" stroke-linejoin="round"
                                                            d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6M9 7h6m2 0H7m2-3h6a1 1 0 011 1v1H8V5a1 1 0 011-1z"/>
                                                    </svg>
                                                    Cancelar
                                                </button>
                                            </form>
                                        </div>
                                    @endif

                                    <a
                                        href="{{ route('purchases.show', $purchase) }}"
                                        class="inline-flex items-center gap-1.5 text-[#D99A55]
                                               hover:text-[#E8B875] text-sm transition-colors"
                                    >
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-4 h-4"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.8">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15 12a3 3 0 11-6 0 3 3 0 016 0z"/>
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M2.458 12C3.732 7.943 7.523 5 12 5c4.477 0 8.268 2.943 9.542 7-1.274 4.057-5.065 7-9.542 7-4.477 0-8.268-2.943-9.542-7z"/>
                                        </svg>
                                        Ver
                                    </a>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-14 text-center">
                                <div class="flex flex-col items-center">
                                    <div class="w-12 h-12 rounded-xl bg-[#3A3029] flex items-center justify-center mb-3">
                                        <svg xmlns="http://www.w3.org/2000/svg" class="w-6 h-6 text-[#A99A8D]"
                                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M20 7l-8-4-8 4m16 0l-8 4m8-4v10l-8 4m0-10L4 7m8 4v10M4 7v10l8 4"/>
                                        </svg>
                                    </div>
                                    <p class="text-sm font-medium text-[#F3EAE0]">No hay compras registradas</p>
                                    <p class="text-xs text-[#A99A8D] mt-1">
                                        Las compras que registres aparecerán aquí
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>
    </div>

    {{-- PAGINACIÓN --}}
    @if(method_exists($purchases, 'links'))
        <div>
            {{ $purchases->links() }}
        </div>
    @endif

</div>
@endsection