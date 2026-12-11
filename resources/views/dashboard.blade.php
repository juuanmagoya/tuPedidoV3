@extends('layouts.app')

@section('content')

@php
    $kpis = $dashboard['kpis'];
    $sales = $dashboard['sales'];

    $ordersReport = $dashboard['orders'];
    $filteredOrders = collect($ordersReport['filtered_orders'] ?? []);
    $filteredOrdersCount = $ordersReport['filtered_orders_count'] ?? 0;
    $selectedOrderStatus = $ordersReport['selected_status'] ?? request('order_status');

    $topProductsReport = $dashboard['top_products'];

    // Ranking de proveedores por importe comprado.
    $purchasesReport = $dashboard['purchases'];
    $topSuppliers = collect($purchasesReport['top_suppliers'] ?? []);

    $criticalStock = $dashboard['critical_stock'];
    $criticalStockRecords = collect($criticalStock['records'] ?? []);

    $paymentMethods = collect($sales['payment_methods'] ?? []);
    $salesEvolution = collect($sales['evolution'] ?? []);

    $money = fn ($value) => '$ ' . number_format((float) $value, 2, ',', '.');

    $statusLabels = [
        'received' => 'Recibido',
        'preparing' => 'En preparación',
        'on_the_way' => 'En camino',
        'delivered' => 'Entregado',
        'canceled' => 'Cancelado',
    ];

    $statusClasses = [
        'received' => 'bg-blue-500/10 text-blue-300 border-blue-500/20',
        'preparing' => 'bg-amber-500/10 text-amber-300 border-amber-500/20',
        'on_the_way' => 'bg-purple-500/10 text-purple-300 border-purple-500/20',
        'delivered' => 'bg-emerald-500/10 text-emerald-300 border-emerald-500/20',
        'canceled' => 'bg-red-500/10 text-red-300 border-red-500/20',
    ];
@endphp

<div class="min-h-screen bg-[#2D2621] px-4 py-6 text-[#F3EAE0] sm:px-6 lg:px-8">

    <div class="mx-auto max-w-7xl space-y-7">

        {{-- ENCABEZADO --}}
        <div class="flex flex-col justify-between gap-4 sm:flex-row sm:items-center">

            <div>
                <p class="text-sm font-medium text-[#D99A55]">
                    TuPedido / Principal
                </p>

                <h1 class="mt-1 text-3xl font-bold tracking-tight">
                    Dashboard
                </h1>

                <p class="mt-2 text-sm text-[#A99A8D]">
                    Resumen general del negocio y actividad registrada.
                </p>
            </div>

            <a
                href="{{ route('reports.panel', request()->query()) }}"
                target="_blank"
                rel="noopener noreferrer"
                class="inline-flex items-center justify-center gap-2 rounded-xl
                       bg-[#B96745] px-5 py-3 text-sm font-semibold text-white
                       shadow-lg shadow-black/10 transition hover:bg-[#C87955]"
            >
                <svg class="h-5 w-5" fill="none" stroke="currentColor"
                     viewBox="0 0 24 24">
                    <path
                        stroke-linecap="round"
                        stroke-linejoin="round"
                        stroke-width="2"
                        d="M12 10v6m0 0l-3-3m3 3l3-3M5 20h14a2 2 0 002-2V6a2 2 0 00-2-2H7L3 8v10a2 2 0 002 2z"
                    />
                </svg>

                Exportar PDF
            </a>

        </div>

        {{-- FILTROS GENERALES --}}
        <section class="rounded-2xl border border-[#393029] bg-[#342C26] p-5 shadow-lg shadow-black/10">

            <div class="mb-4 flex flex-col justify-between gap-2 sm:flex-row sm:items-center">

                <div>
                    <h2 class="font-semibold text-[#F3EAE0]">
                        Filtrar información
                    </h2>

                    <p class="mt-1 text-xs text-[#A99A8D]">
                        Seleccioná el período y la agrupación de los resultados.
                    </p>
                </div>

                <span class="text-xs text-[#D99A55]">
                    {{ $dashboard['period']['label'] }}
                </span>

            </div>

            <form
                action="{{ route('dashboard') }}"
                method="GET"
                class="grid grid-cols-1 gap-4 sm:grid-cols-2 lg:grid-cols-6"
            >

                {{-- PERÍODO --}}
                <div class="lg:col-span-2">
                    <label for="period" class="mb-2 block text-sm text-[#C9B9AA]">
                        Período
                    </label>

                    <select
                        name="period"
                        id="period"
                        class="w-full rounded-xl border border-[#51443A] bg-[#3A3029]
                               px-4 py-3 text-sm text-[#F3EAE0] outline-none
                               focus:border-[#D99A55] focus:ring-1 focus:ring-[#D99A55]"
                    >
                        <option value="">Todos los períodos</option>

                        <option value="today" @selected(request('period') === 'today')>
                            Hoy
                        </option>

                        <option value="7" @selected(request('period') === '7')>
                            Últimos 7 días
                        </option>

                        <option value="30" @selected(request('period') === '30')>
                            Últimos 30 días
                        </option>

                        <option value="month" @selected(request('period') === 'month')>
                            Mes actual
                        </option>

                        <option value="prev" @selected(request('period') === 'prev')>
                            Mes anterior
                        </option>

                        <option value="custom" @selected(request('period') === 'custom')>
                            Personalizado
                        </option>
                    </select>
                </div>

                {{-- DESDE --}}
                <div>
                    <label for="from" class="mb-2 block text-sm text-[#C9B9AA]">
                        Desde
                    </label>

                    <input
                        type="date"
                        name="from"
                        id="from"
                        value="{{ request('from') }}"
                        class="w-full rounded-xl border border-[#51443A] bg-[#3A3029]
                               px-3 py-3 text-sm text-[#F3EAE0] outline-none
                               focus:border-[#D99A55]"
                    >
                </div>

                {{-- HASTA --}}
                <div>
                    <label for="to" class="mb-2 block text-sm text-[#C9B9AA]">
                        Hasta
                    </label>

                    <input
                        type="date"
                        name="to"
                        id="to"
                        value="{{ request('to') }}"
                        class="w-full rounded-xl border border-[#51443A] bg-[#3A3029]
                               px-3 py-3 text-sm text-[#F3EAE0] outline-none
                               focus:border-[#D99A55]"
                    >
                </div>

                {{-- AGRUPACIÓN --}}
                <div>
                    <label for="group_by" class="mb-2 block text-sm text-[#C9B9AA]">
                        Agrupar ventas por
                    </label>

                    <select
                        name="group_by"
                        id="group_by"
                        class="w-full rounded-xl border border-[#51443A] bg-[#3A3029]
                               px-3 py-3 text-sm text-[#F3EAE0] outline-none
                               focus:border-[#D99A55]"
                    >
                        <option value="day" @selected(request('group_by', 'day') === 'day')>
                            Día
                        </option>

                        <option value="month" @selected(request('group_by') === 'month')>
                            Mes
                        </option>
                    </select>
                </div>

                {{-- CONSERVAR FILTRO DE PEDIDOS --}}
                @if ($selectedOrderStatus)
                    <input type="hidden" name="order_status" value="{{ $selectedOrderStatus }}">
                @endif

                {{-- ACCIONES --}}
                <div class="flex items-end gap-2">

                    <button
                        type="submit"
                        class="flex-1 rounded-xl bg-[#D99A55] px-4 py-3
                               text-sm font-semibold text-[#201A16]
                               transition hover:bg-[#E7AC6B]"
                    >
                        Aplicar
                    </button>

                    <a
                        href="{{ route('dashboard') }}"
                        class="rounded-xl border border-[#51443A] px-4 py-3
                               text-sm text-[#C9B9AA] transition
                               hover:bg-[#44382F]"
                    >
                        Limpiar
                    </a>

                </div>

            </form>

            @if (!$dashboard['period']['filtered'])
                <div class="mt-4 rounded-xl border border-[#72502F]/40 bg-[#49352A]/40 p-3">
                    <p class="text-sm text-[#E8C18D]">
                        No aplicaste ningún filtro de fechas. Se muestran todos los períodos disponibles.
                    </p>
                </div>
            @endif

        </section>

        {{-- ERRORES DE VALIDACIÓN --}}
        @if ($errors->any())
            <div class="rounded-xl border border-red-500/30 bg-red-500/10 p-4">
                <ul class="list-inside list-disc space-y-1 text-sm text-red-300">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- INDICADORES PRINCIPALES --}}
        <section>

            <div class="mb-4">
                <h2 class="text-lg font-semibold">
                    Indicadores generales
                </h2>

                <p class="mt-1 text-sm text-[#A99A8D]">
                    Resultados correspondientes al período seleccionado.
                </p>
            </div>

            <div class="grid grid-cols-1 gap-4 sm:grid-cols-2 xl:grid-cols-4">

                {{-- VENTAS --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Total de ventas</p>

                    <p class="mt-3 text-2xl font-bold text-[#E8B875]">
                        {{ $money($kpis['sales_total']) }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        {{ $kpis['sales_count'] }} operaciones registradas
                    </p>
                </div>

                {{-- TICKET PROMEDIO --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Ticket promedio</p>

                    <p class="mt-3 text-2xl font-bold text-[#F3EAE0]">
                        {{ $money($kpis['average_ticket']) }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        Promedio por venta
                    </p>
                </div>

                {{-- PEDIDOS --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Pedidos registrados</p>

                    <p class="mt-3 text-2xl font-bold text-[#F3EAE0]">
                        {{ number_format($kpis['orders_count'], 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        Según fecha de creación
                    </p>
                </div>

                {{-- COMPRAS --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Total de compras</p>

                    <p class="mt-3 text-2xl font-bold text-[#F3EAE0]">
                        {{ $money($kpis['purchases_total']) }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        Compras no canceladas
                    </p>
                </div>

                {{-- PRODUCCIONES --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Producciones</p>

                    <p class="mt-3 text-2xl font-bold text-[#F3EAE0]">
                        {{ number_format($kpis['productions_count'], 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        Registradas en el período
                    </p>
                </div>

                {{-- UTILIDAD --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Utilidad estimada</p>

                    <p class="mt-3 text-2xl font-bold
                        {{ $kpis['estimated_profit'] >= 0 ? 'text-emerald-400' : 'text-red-400' }}">
                        {{ $money($kpis['estimated_profit']) }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        Ventas menos costo estimado
                    </p>
                </div>

                {{-- STOCK CRÍTICO --}}
                <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">
                    <p class="text-sm text-[#A99A8D]">Registros con stock crítico</p>

                    <p class="mt-3 text-2xl font-bold text-amber-400">
                        {{ number_format($kpis['critical_stock_total'], 0, ',', '.') }}
                    </p>

                    <p class="mt-2 text-xs text-[#A99A8D]">
                        {{ $kpis['critical_products_count'] }} productos ·
                        {{ $kpis['critical_inputs_count'] }} insumos
                    </p>
                </div>

            </div>

        </section>

        {{-- GRÁFICOS --}}
        <section class="grid grid-cols-1 gap-5 lg:grid-cols-2">

            {{-- MÉTODOS DE PAGO --}}
            <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">

                <div class="mb-5">
                    <h2 class="font-semibold">Ventas por método de pago</h2>

                    <p class="mt-1 text-sm text-[#A99A8D]">
                        Distribución de las ventas registradas.
                    </p>
                </div>

                @if ($paymentMethods->isNotEmpty())
                    <div class="relative mx-auto h-72 max-w-md">
                        <canvas id="paymentMethodsChart"></canvas>
                    </div>
                @else
                    <div class="flex h-72 items-center justify-center text-center">
                        <p class="text-sm text-[#A99A8D]">
                            No hay ventas registradas para este período.
                        </p>
                    </div>
                @endif

            </div>

            {{-- PRODUCTOS MÁS VENDIDOS --}}
            <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">

                <div class="mb-5">
                    <h2 class="font-semibold">Productos más vendidos</h2>

                    <p class="mt-1 text-sm text-[#A99A8D]">
                        Ranking de los productos con mayor demanda.
                    </p>
                </div>

                @if ($topProductsReport['has_data'] ?? false)
                    <div class="relative h-72">
                        <canvas id="topProductsChart"></canvas>
                    </div>
                @else
                    <div class="flex h-72 items-center justify-center text-center">
                        <p class="text-sm text-[#A99A8D]">
                            No hay productos vendidos para este período.
                        </p>
                    </div>
                @endif

            </div>

            {{-- NUEVO: PROVEEDORES CON MAYOR VOLUMEN DE COMPRAS --}}
            <div class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">

                <div class="mb-5">
                    <h2 class="font-semibold">
                        Proveedores con mayor volumen de compras
                    </h2>

                    <p class="mt-1 text-sm text-[#A99A8D]">
                        Ranking de los 10 proveedores a los que más se les compró,
                        según el importe total.
                    </p>
                </div>

                @if ($topSuppliers->isNotEmpty())
                    <div class="relative h-80">
                        <canvas id="topSuppliersChart"></canvas>
                    </div>
                @else
                    <div class="flex h-80 items-center justify-center text-center">
                        <p class="text-sm text-[#A99A8D]">
                            No hay compras registradas para este período.
                        </p>
                    </div>
                @endif

            </div>

        </section>

        {{-- EVOLUCIÓN DE VENTAS --}}
        <section class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">

            <div class="mb-5">
                <h2 class="font-semibold">Evolución de ventas</h2>

                <p class="mt-1 text-sm text-[#A99A8D]">
                    Importe de ventas agrupado por
                    {{ request('group_by', 'day') === 'month' ? 'meses' : 'días' }}.
                </p>
            </div>

            @if ($salesEvolution->isNotEmpty())
                <div class="relative h-80">
                    <canvas id="salesEvolutionChart"></canvas>
                </div>
            @else
                <div class="flex h-80 items-center justify-center text-center">
                    <p class="text-sm text-[#A99A8D]">
                        No hay datos de evolución de ventas para este período.
                    </p>
                </div>
            @endif

        </section>

        {{-- PEDIDOS --}}
        <section class="overflow-hidden rounded-2xl border border-[#393029] bg-[#342C26]">

            <div class="border-b border-[#393029] p-5">

                <div class="flex flex-col justify-between gap-3 sm:flex-row sm:items-center">

                    <div>
                        <h2 class="font-semibold">Pedidos</h2>

                        <p class="mt-1 text-sm text-[#A99A8D]">
                            Consultá los pedidos registrados según su estado actual.
                        </p>
                    </div>

                    <span class="text-xs text-[#D99A55]">
                        {{ number_format($filteredOrdersCount, 0, ',', '.') }} resultados
                    </span>

                </div>

                {{-- FILTRO DE ESTADO --}}
                <form
                    action="{{ route('dashboard') }}"
                    method="GET"
                    class="mt-5 flex flex-col gap-3 sm:flex-row sm:items-end"
                >

                    {{-- CONSERVAR PERÍODO --}}
                    @foreach (request()->except('order_status', 'page') as $key => $value)
                        @if (is_scalar($value) && $value !== '')
                            <input
                                type="hidden"
                                name="{{ $key }}"
                                value="{{ $value }}"
                            >
                        @endif
                    @endforeach

                    <div class="w-full sm:max-w-xs">
                        <label for="order_status" class="mb-2 block text-sm text-[#C9B9AA]">
                            Filtrar por estado
                        </label>

                        <select
                            name="order_status"
                            id="order_status"
                            class="w-full rounded-xl border border-[#51443A] bg-[#3A3029]
                                   px-4 py-3 text-sm text-[#F3EAE0] outline-none
                                   focus:border-[#D99A55] focus:ring-1 focus:ring-[#D99A55]"
                        >
                            <option value="" @selected(!$selectedOrderStatus)>
                                Todos los estados
                            </option>

                            @foreach ($statusLabels as $status => $label)
                                <option
                                    value="{{ $status }}"
                                    @selected($selectedOrderStatus === $status)
                                >
                                    {{ $label }}
                                </option>
                            @endforeach
                        </select>
                    </div>

                    <button
                        type="submit"
                        class="rounded-xl bg-[#D99A55] px-5 py-3 text-sm
                               font-semibold text-[#201A16] transition hover:bg-[#E7AC6B]"
                    >
                        Filtrar pedidos
                    </button>

                    @if ($selectedOrderStatus)
                        <a
                            href="{{ route('dashboard', request()->except('order_status', 'page')) }}"
                            class="rounded-xl border border-[#51443A] px-5 py-3
                                   text-center text-sm text-[#C9B9AA] transition
                                   hover:bg-[#44382F]"
                        >
                            Quitar filtro
                        </a>
                    @endif

                </form>

            </div>

            @if ($filteredOrders->isNotEmpty())

                <div class="overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="bg-[#3A3029] text-xs uppercase tracking-wider text-[#A99A8D]">
                            <tr>
                                <th class="px-5 py-4">Pedido</th>
                                <th class="px-5 py-4">Cliente</th>
                                <th class="px-5 py-4">Fecha</th>
                                <th class="px-5 py-4">Estado</th>
                                <th class="px-5 py-4 text-right">Total</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#393029]">

                            @foreach ($filteredOrders as $order)
                                <tr class="transition hover:bg-[#3A3029]/60">

                                    {{-- ID --}}
                                    <td class="px-5 py-4 font-semibold text-[#E8B875]">
                                        #{{ $order['id'] }}
                                    </td>

                                    {{-- CLIENTE --}}
                                    <td class="px-5 py-4 text-[#F3EAE0]">
                                        {{ $order['customer_name'] ?? 'Cliente sin nombre' }}
                                    </td>

                                    {{-- FECHA --}}
                                    <td class="px-5 py-4 text-[#A99A8D]">
                                        {{ !empty($order['created_at'])
                                            ? \Carbon\Carbon::parse($order['created_at'])->format('d/m/Y H:i')
                                            : 'Sin fecha' }}
                                    </td>

                                    {{-- ESTADO --}}
                                    <td class="px-5 py-4">
                                        <span class="inline-flex rounded-full border px-3 py-1 text-xs font-medium
                                            {{ $statusClasses[$order['status']] ?? 'border-[#51443A] bg-[#3A3029] text-[#C9B9AA]' }}">
                                            {{ $statusLabels[$order['status']] ?? ucfirst($order['status'] ?? 'Sin estado') }}
                                        </span>
                                    </td>

                                    {{-- TOTAL --}}
                                    <td class="px-5 py-4 text-right font-semibold">
                                        {{ $money($order['total'] ?? 0) }}
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                <div class="border-t border-[#393029] px-5 py-3">
                    <p class="text-xs text-[#A99A8D]">
                        Se muestran hasta 10 pedidos recientes que coinciden con el filtro.
                    </p>
                </div>

            @else

                <div class="p-10 text-center">
                    <p class="font-medium text-[#F3EAE0]">
                        No se encontraron pedidos.
                    </p>

                    <p class="mt-2 text-sm text-[#A99A8D]">
                        No hay pedidos que coincidan con el estado y período seleccionados.
                    </p>
                </div>

            @endif

        </section>

        {{-- RESUMEN DE STOCK CRÍTICO --}}
        <section class="rounded-2xl border border-[#393029] bg-[#342C26] p-5">

            <div class="mb-5 flex items-center justify-between gap-3">

                <div>
                    <h2 class="font-semibold">Resumen de stock crítico</h2>

                    <p class="mt-1 text-sm text-[#A99A8D]">
                        Productos e insumos que alcanzaron o están por debajo de su stock mínimo.
                    </p>
                </div>

                <span class="rounded-lg bg-amber-500/10 px-3 py-2 text-sm font-semibold text-amber-300">
                    {{ $criticalStock['total'] }} registros
                </span>

            </div>

            @if ($criticalStock['has_data'])

                <div class="grid grid-cols-1 gap-4 sm:grid-cols-2">

                    <div class="rounded-xl border border-[#51443A] bg-[#3A3029] p-4">
                        <p class="text-sm text-[#A99A8D]">Productos críticos</p>

                        <p class="mt-2 text-2xl font-bold text-amber-300">
                            {{ $criticalStock['products_count'] }}
                        </p>
                    </div>

                    <div class="rounded-xl border border-[#51443A] bg-[#3A3029] p-4">
                        <p class="text-sm text-[#A99A8D]">Insumos críticos</p>

                        <p class="mt-2 text-2xl font-bold text-amber-300">
                            {{ $criticalStock['inputs_count'] }}
                        </p>
                    </div>

                </div>

                <div class="mt-5 overflow-x-auto">

                    <table class="w-full text-left text-sm">

                        <thead class="text-xs uppercase tracking-wider text-[#A99A8D]">
                            <tr>
                                <th class="px-3 py-3">Nombre</th>
                                <th class="px-3 py-3">Tipo</th>
                                <th class="px-3 py-3">Stock actual</th>
                                <th class="px-3 py-3">Stock mínimo</th>
                                <th class="px-3 py-3">Déficit</th>
                            </tr>
                        </thead>

                        <tbody class="divide-y divide-[#393029]">

                            @foreach ($criticalStockRecords->take(5) as $record)
                                <tr>

                                    <td class="px-3 py-3 font-medium">
                                        {{ $record['name'] }}
                                    </td>

                                    <td class="px-3 py-3 text-[#A99A8D]">
                                        {{ $record['type'] === 'product' ? 'Producto' : 'Insumo' }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $record['stock'] }} {{ $record['unit'] }}
                                    </td>

                                    <td class="px-3 py-3">
                                        {{ $record['min_stock'] }} {{ $record['unit'] }}
                                    </td>

                                    <td class="px-3 py-3 font-semibold text-red-300">
                                        {{ $record['deficit'] }} {{ $record['unit'] }}
                                    </td>

                                </tr>
                            @endforeach

                        </tbody>

                    </table>

                </div>

                @if ($criticalStock['total'] > 5)
                    <p class="mt-3 text-xs text-[#A99A8D]">
                        Se muestran los primeros 5 registros de {{ $criticalStock['total'] }}.
                    </p>
                @endif

            @else

                <p class="py-6 text-center text-sm text-[#A99A8D]">
                    No hay productos ni insumos con stock crítico.
                </p>

            @endif

        </section>

    </div>

</div>

@endsection


@push('scripts')

<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

<script>
    const paymentLabels = @json(
        $paymentMethods->keys()->values()
    );

    const paymentValues = @json(
        $paymentMethods->map(fn ($item) => $item['total'])->values()
    );

    const topProductLabels = @json(
        collect($topProductsReport['products'] ?? [])->pluck('name')->values()
    );

    const topProductValues = @json(
        collect($topProductsReport['products'] ?? [])->pluck('quantity_sold')->values()
    );

    // Datos del ranking de proveedores.
    const topSupplierLabels = @json(
        $topSuppliers->pluck('supplier')->values()
    );

    const topSupplierValues = @json(
        $topSuppliers->pluck('total_purchased')->values()
    );

    const evolutionLabels = @json(
        $salesEvolution->pluck('period')->values()
    );

    const evolutionValues = @json(
        $salesEvolution->pluck('total_sales')->values()
    );

    const chartTextColor = '#C9B9AA';
    const chartGridColor = 'rgba(201, 185, 170, 0.10)';

    // MÉTODOS DE PAGO.
    const paymentCanvas = document.getElementById('paymentMethodsChart');

    if (paymentCanvas) {
        new Chart(paymentCanvas, {
            type: 'doughnut',

            data: {
                labels: paymentLabels,

                datasets: [{
                    data: paymentValues,

                    backgroundColor: [
                        '#D99A55',
                        '#B96745',
                        '#66765A',
                        '#8B78A6',
                        '#5B91A8',
                        '#C47D9B'
                    ],

                    hoverBackgroundColor: [
                        '#E7AC6B',
                        '#C87955',
                        '#82966F',
                        '#A18DBB',
                        '#75A9BF',
                        '#D995B0'
                    ],

                    borderWidth: 2,
                    borderColor: '#342C26',
                    hoverOffset: 8
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        position: 'bottom',

                        labels: {
                            color: chartTextColor,
                            padding: 20
                        }
                    }
                }
            }
        });
    }

    // PRODUCTOS MÁS VENDIDOS.
    const topProductsCanvas = document.getElementById('topProductsChart');

    if (topProductsCanvas) {
        new Chart(topProductsCanvas, {
            type: 'bar',

            data: {
                labels: topProductLabels,

                datasets: [{
                    label: 'Unidades vendidas',
                    data: topProductValues,
                    backgroundColor: '#D99A55',
                    borderRadius: 7,
                    maxBarThickness: 35
                }]
            },

            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,

                        ticks: {
                            color: chartTextColor,
                            precision: 0
                        },

                        grid: {
                            color: chartGridColor
                        }
                    },

                    y: {
                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // NUEVO: PROVEEDORES CON MAYOR IMPORTE COMPRADO.
    const topSuppliersCanvas = document.getElementById('topSuppliersChart');

    if (topSuppliersCanvas) {
        new Chart(topSuppliersCanvas, {
            type: 'bar',

            data: {
                labels: topSupplierLabels,

                datasets: [{
                    label: 'Importe comprado',
                    data: topSupplierValues,
                    backgroundColor: '#B96745',
                    hoverBackgroundColor: '#C87955',
                    borderRadius: 7,
                    maxBarThickness: 35
                }]
            },

            options: {
                indexAxis: 'y',
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        display: false
                    },

                    tooltip: {
                        callbacks: {
                            label: function (context) {
                                return '$ ' + Number(context.raw).toLocaleString('es-AR', {
                                    minimumFractionDigits: 2,
                                    maximumFractionDigits: 2
                                });
                            }
                        }
                    }
                },

                scales: {
                    x: {
                        beginAtZero: true,

                        ticks: {
                            color: chartTextColor,

                            callback: function (value) {
                                return '$ ' + Number(value).toLocaleString('es-AR');
                            }
                        },

                        grid: {
                            color: chartGridColor
                        }
                    },

                    y: {
                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            display: false
                        }
                    }
                }
            }
        });
    }

    // EVOLUCIÓN DE VENTAS.
    const salesEvolutionCanvas = document.getElementById('salesEvolutionChart');

    if (salesEvolutionCanvas) {
        new Chart(salesEvolutionCanvas, {
            type: 'line',

            data: {
                labels: evolutionLabels,

                datasets: [{
                    label: 'Ventas',
                    data: evolutionValues,
                    borderColor: '#D99A55',
                    backgroundColor: 'rgba(217, 154, 85, 0.12)',
                    fill: true,
                    tension: 0.35,
                    pointRadius: 4,
                    pointHoverRadius: 6
                }]
            },

            options: {
                responsive: true,
                maintainAspectRatio: false,

                plugins: {
                    legend: {
                        labels: {
                            color: chartTextColor
                        }
                    }
                },

                scales: {
                    x: {
                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            display: false
                        }
                    },

                    y: {
                        beginAtZero: true,

                        ticks: {
                            color: chartTextColor
                        },

                        grid: {
                            color: chartGridColor
                        }
                    }
                }
            }
        });
    }
</script>

@endpush