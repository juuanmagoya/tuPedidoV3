
@php
    $period = $reportData['period'] ?? null;

    $periodLabel = is_array($period)
        ? ($period['label'] ?? 'Todos los períodos')
        : 'No especificado';

    $generatedByName = is_object($generatedBy)
        ? ($generatedBy->name ?? $generatedBy->email ?? 'Usuario')
        : $generatedBy;

    $isPanel = $reportName === 'panel';

    $kpis = $reportData['kpis'] ?? [];

    $sales = $isPanel
        ? ($reportData['sales'] ?? [])
        : $reportData;

    $paymentMethods = collect(
        $sales['payment_methods'] ?? []
    );

    $topProducts = collect(
        $reportData['top_products']['products'] ?? []
    );

    $recentOrders = collect(
        $reportData['recent_orders'] ?? []
    );

    $criticalStock = collect(
        $reportData['critical_stock']['records'] ?? []
    );

    $paymentColors = [
        '#D99A55',
        '#B96745',
        '#66765A',
        '#8B78A6',
        '#5B91A8',
        '#C47D9B',
    ];

    $paymentTotal = (float) $paymentMethods->sum('total');

    $maxPaymentTotal = max(
        1,
        (float) $paymentMethods->max('total')
    );

    $maxProductQuantity = max(
        1,
        (float) $topProducts->max('quantity_sold')
    );
@endphp

<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">

    <title>{{ $title }}</title>

    <style>
        @page {
            margin: 32px 35px 55px 35px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            font-family: DejaVu Sans, sans-serif;
            font-size: 9px;
            color: #342C26;
            line-height: 1.45;
        }

        .header {
            width: 100%;
            border-bottom: 3px solid #B96745;
            padding-bottom: 14px;
            margin-bottom: 20px;
        }

        .header-top {
            width: 100%;
            border-collapse: collapse;
        }

        .header-top td {
            vertical-align: middle;
            padding: 0;
        }

        .brand {
            color: #B96745;
            font-size: 24px;
            font-weight: bold;
        }

        .brand-subtitle {
            color: #88796C;
            font-size: 8px;
            letter-spacing: 1px;
        }

        .document-label {
            text-align: right;
            color: #88796C;
            font-size: 8px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .report-title {
            font-size: 19px;
            font-weight: bold;
            color: #342C26;
            margin-top: 17px;
            text-transform: uppercase;
        }

        .report-description {
            color: #88796C;
            font-size: 9px;
            margin-top: 3px;
        }

        .metadata {
            width: 100%;
            margin-top: 17px;
            border-collapse: collapse;
        }

        .metadata td {
            width: 50%;
            padding: 5px 12px 5px 0;
            vertical-align: top;
        }

        .metadata-label {
            color: #88796C;
            font-size: 7px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .metadata-value {
            color: #342C26;
            font-size: 9px;
            font-weight: bold;
            margin-top: 2px;
        }

        .section {
            margin-top: 22px;
        }

        .section-title {
            font-size: 12px;
            font-weight: bold;
            color: #342C26;
            border-bottom: 1px solid #E6DED6;
            padding-bottom: 7px;
            margin-bottom: 12px;
        }

        .section-subtitle {
            color: #88796C;
            font-size: 8px;
            margin-top: -7px;
            margin-bottom: 12px;
        }

        /* INDICADORES */

        .kpi-table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 6px;
            margin: -6px;
        }

        .kpi {
            width: 33.33%;
            background: #F8F5F2;
            border: 1px solid #E6DED6;
            padding: 11px 12px;
            vertical-align: top;
        }

        .kpi-label {
            color: #88796C;
            font-size: 8px;
        }

        .kpi-value {
            color: #342C26;
            font-size: 15px;
            font-weight: bold;
            margin-top: 5px;
        }

        .kpi-description {
            color: #88796C;
            font-size: 7px;
            margin-top: 3px;
        }

        .kpi-highlight {
            border-left: 3px solid #B96745;
        }

        /* GRÁFICOS */

        .chart-grid {
            width: 100%;
            border-collapse: separate;
            border-spacing: 7px 0;
            margin: -7px;
        }

        .chart-grid td {
            width: 50%;
            vertical-align: top;
        }

        .chart-box {
            border: 1px solid #E6DED6;
            padding: 12px;
            background: #FFFFFF;
        }

        .chart-title {
            font-size: 10px;
            font-weight: bold;
            color: #342C26;
            margin-bottom: 4px;
        }

        .chart-description {
            color: #88796C;
            font-size: 7px;
            margin-bottom: 14px;
        }

        .payment-row,
        .product-row {
            margin-bottom: 13px;
        }

        .payment-info,
        .product-info {
            width: 100%;
            border-collapse: collapse;
            margin-bottom: 5px;
        }

        .payment-info td,
        .product-info td {
            padding: 0;
            font-size: 8px;
            vertical-align: middle;
        }

        .payment-name,
        .product-name {
            font-weight: bold;
            color: #342C26;
        }

        .payment-value,
        .product-value {
            text-align: right;
            color: #88796C;
        }

        .payment-track,
        .product-track {
            width: 100%;
            height: 10px;
            background: #F0EAE4;
        }

        .payment-fill,
        .product-fill {
            height: 10px;
        }

        .payment-total {
            border-top: 1px solid #E6DED6;
            margin-top: 13px;
            padding-top: 9px;
            font-size: 9px;
            font-weight: bold;
        }

        .payment-total table {
            width: 100%;
            border-collapse: collapse;
        }

        .payment-total td {
            padding: 0;
        }

        .empty {
            color: #88796C;
            padding: 16px 10px;
            text-align: center;
            background: #F8F5F2;
            font-size: 8px;
        }

        /* TABLAS */

        table.data-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 8px;
        }

        .data-table thead {
            display: table-header-group;
        }

        .data-table th {
            background: #342C26;
            color: #FFFFFF;
            text-align: left;
            padding: 8px;
            font-size: 8px;
            font-weight: bold;
        }

        .data-table td {
            border-bottom: 1px solid #E6DED6;
            padding: 7px 8px;
            font-size: 8px;
            color: #493E35;
        }

        .data-table tr:nth-child(even) {
            background: #F8F5F2;
        }

        .text-right {
            text-align: right;
        }

        .text-center {
            text-align: center;
        }

        .muted {
            color: #88796C;
        }

        .status {
            font-size: 7px;
            font-weight: bold;
            color: #B96745;
        }

        .stock-warning {
            color: #B96745;
            font-weight: bold;
        }

        .table-note {
            color: #88796C;
            font-size: 7px;
            margin-top: 6px;
        }

        /* PIE DE PÁGINA */

        .footer {
            position: fixed;
            bottom: -36px;
            left: 0;
            right: 0;
            border-top: 1px solid #E6DED6;
            padding-top: 8px;
            color: #88796C;
            font-size: 7px;
        }

        .footer table {
            width: 100%;
            border-collapse: collapse;
        }

        .footer td {
            padding: 0;
        }

        .page-number:after {
            content: counter(page);
        }

        .page-total:after {
            content: counter(pages);
        }

        .avoid-break {
            page-break-inside: avoid;
        }

        .text-accent {
            color: #B96745;
        }
    </style>
</head>

<body>

    {{-- ENCABEZADO --}}
    <div class="header">
        <table class="header-top">
            <tr>
                <td>
                    <div class="brand">TuPedido</div>

                    <div class="brand-subtitle">
                        GESTIÓN Y ADMINISTRACIÓN DE PANADERÍA
                    </div>
                </td>

                <td>
                    <div class="document-label">
                        DOCUMENTO DE REPORTE
                    </div>

                    <div class="document-label" style="margin-top: 5px;">
                        {{ strtoupper(str_replace('-', ' ', $reportName)) }}
                    </div>
                </td>
            </tr>
        </table>

        <div class="report-title">
            {{ $title }}
        </div>

        <div class="report-description">
            Información general y resultados del período seleccionado.
        </div>

        <table class="metadata">
            <tr>
                <td>
                    <div class="metadata-label">Período analizado</div>
                    <div class="metadata-value">
                        {{ $periodLabel }}
                    </div>
                </td>

                <td>
                    <div class="metadata-label">Fecha de generación</div>
                    <div class="metadata-value">
                        {{ $generatedAt->format('d/m/Y H:i') }}
                    </div>
                </td>
            </tr>

            <tr>
                <td>
                    <div class="metadata-label">Generado por</div>
                    <div class="metadata-value">
                        {{ $generatedByName }}
                    </div>
                </td>

                <td>
                    <div class="metadata-label">Identificador del reporte</div>
                    <div class="metadata-value">
                        {{ strtoupper(str_replace('-', ' ', $reportName)) }}
                    </div>
                </td>
            </tr>
        </table>
    </div>

    {{-- PANEL GENERAL --}}
    @if ($isPanel)

        {{-- RESUMEN GENERAL --}}
        <div class="section">
            <div class="section-title">
                Resumen general
            </div>

            <div class="section-subtitle">
                Principales indicadores del negocio durante el período.
            </div>

            <table class="kpi-table">
                <tr>
                    <td class="kpi kpi-highlight">
                        <div class="kpi-label">Ventas totales</div>

                        <div class="kpi-value">
                            ${{ number_format($kpis['sales_total'] ?? 0, 2, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Ingresos registrados
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Cantidad de ventas</div>

                        <div class="kpi-value">
                            {{ number_format($kpis['sales_count'] ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Operaciones realizadas
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Ticket promedio</div>

                        <div class="kpi-value">
                            ${{ number_format($kpis['average_ticket'] ?? 0, 2, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Promedio por venta
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="kpi">
                        <div class="kpi-label">Pedidos registrados</div>

                        <div class="kpi-value">
                            {{ number_format($kpis['orders_count'] ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Total de pedidos
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Total de compras</div>

                        <div class="kpi-value">
                            ${{ number_format($kpis['purchases_total'] ?? 0, 2, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Compras registradas
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Producciones</div>

                        <div class="kpi-value">
                            {{ number_format($kpis['productions_count'] ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Registros de producción
                        </div>
                    </td>
                </tr>

                <tr>
                    <td class="kpi kpi-highlight">
                        <div class="kpi-label">Ganancia estimada</div>

                        <div class="kpi-value">
                            ${{ number_format($kpis['estimated_profit'] ?? 0, 2, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Resultado estimado
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Productos con stock crítico</div>

                        <div class="kpi-value">
                            {{ number_format($kpis['critical_products_count'] ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Productos por debajo del mínimo
                        </div>
                    </td>

                    <td class="kpi">
                        <div class="kpi-label">Insumos con stock crítico</div>

                        <div class="kpi-value">
                            {{ number_format($kpis['critical_inputs_count'] ?? 0, 0, ',', '.') }}
                        </div>

                        <div class="kpi-description">
                            Insumos por debajo del mínimo
                        </div>
                    </td>
                </tr>
            </table>
        </div>

        {{-- ANÁLISIS GRÁFICO --}}
        <div class="section">
            <div class="section-title">
                Análisis de ventas
            </div>

            <div class="section-subtitle">
                Distribución de ingresos por método de pago y ranking de productos.
            </div>

            <table class="chart-grid">
                <tr>

                    {{-- MÉTODOS DE PAGO --}}
                    <td>
                        <div class="chart-box">
                            <div class="chart-title">
                                Ventas por método de pago
                            </div>

                            <div class="chart-description">
                                Participación de cada método sobre el total vendido.
                            </div>

                            @if ($paymentTotal > 0)

                                @foreach ($paymentMethods as $method => $item)
                                    @php
                                        $methodTotal = (float) $item['total'];

                                        $percentage = (
                                            $methodTotal / $paymentTotal
                                        ) * 100;

                                        $barWidth = (
                                            $methodTotal / $maxPaymentTotal
                                        ) * 100;

                                        $color = $paymentColors[
                                            $loop->index % count($paymentColors)
                                        ];
                                    @endphp

                                    <div class="payment-row">
                                        <table class="payment-info">
                                            <tr>
                                                <td class="payment-name">
                                                    {{ ucfirst(str_replace('_', ' ', $method)) }}
                                                </td>

                                                <td class="payment-value">
                                                    {{ number_format($percentage, 1, ',', '.') }}%
                                                </td>
                                            </tr>

                                            <tr>
                                                <td colspan="2" style="padding-top: 3px;">
                                                    ${{ number_format($methodTotal, 2, ',', '.') }}
                                                </td>
                                            </tr>
                                        </table>

                                        <div class="payment-track">
                                            <div
                                                class="payment-fill"
                                                style="
                                                    width: {{ $barWidth }}%;
                                                    background-color: {{ $color }};
                                                "
                                            ></div>
                                        </div>
                                    </div>
                                @endforeach

                                <div class="payment-total">
                                    <table>
                                        <tr>
                                            <td>Total vendido</td>

                                            <td class="text-right">
                                                ${{ number_format($paymentTotal, 2, ',', '.') }}
                                            </td>
                                        </tr>
                                    </table>
                                </div>

                            @else
                                <div class="empty">
                                    No hay ventas registradas en este período.
                                </div>
                            @endif
                        </div>
                    </td>

                    {{-- PRODUCTOS MÁS VENDIDOS --}}
                    <td>
                        <div class="chart-box">
                            <div class="chart-title">
                                Productos más vendidos
                            </div>

                            <div class="chart-description">
                                Ranking de los productos con mayor cantidad de unidades vendidas.
                            </div>

                            @if ($topProducts->isNotEmpty())

                                @foreach ($topProducts as $product)
                                    @php
                                        $quantity = (float) $product['quantity_sold'];

                                        $barWidth = (
                                            $quantity / $maxProductQuantity
                                        ) * 100;
                                    @endphp

                                    <div class="product-row">
                                        <table class="product-info">
                                            <tr>
                                                <td class="product-name">
                                                    {{ $product['name'] }}
                                                </td>

                                                <td class="product-value">
                                                    {{ number_format($quantity, 0, ',', '.') }}
                                                    unidades
                                                </td>
                                            </tr>
                                        </table>

                                        <div class="product-track">
                                            <div
                                                class="product-fill"
                                                style="
                                                    width: {{ $barWidth }}%;
                                                    background-color: #B96745;
                                                "
                                            ></div>
                                        </div>
                                    </div>
                                @endforeach

                            @else
                                <div class="empty">
                                    No hay productos vendidos en este período.
                                </div>
                            @endif
                        </div>
                    </td>

                </tr>
            </table>
        </div>

        {{-- PEDIDOS RECIENTES --}}
        <div class="section">
            <div class="section-title">
                Pedidos recientes
            </div>

            <div class="section-subtitle">
                Últimos pedidos registrados durante el período seleccionado.
            </div>

            @if ($recentOrders->isNotEmpty())

                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="15%">N.º de pedido</th>
                            <th width="35%">Estado</th>
                            <th width="50%">Fecha de registro</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($recentOrders as $order)
                            <tr>
                                <td>
                                    #{{ $order->id }}
                                </td>

                                <td>
                                    {{ ucfirst(str_replace('_', ' ', $order->status)) }}
                                </td>

                                <td>
                                    {{ $order->created_at?->format('d/m/Y H:i') ?? '-' }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

            @else
                <div class="empty">
                    No hay pedidos recientes para mostrar.
                </div>
            @endif
        </div>

        {{-- STOCK CRÍTICO --}}
        <div class="section">
            <div class="section-title">
                Control de stock crítico
            </div>

            <div class="section-subtitle">
                Productos e insumos cuyo stock actual es igual o inferior al mínimo establecido.
            </div>

            @if ($criticalStock->isNotEmpty())

                <table class="data-table">
                    <thead>
                        <tr>
                            <th width="29%">Producto / Insumo</th>
                            <th width="15%">Tipo</th>
                            <th width="18%">Stock actual</th>
                            <th width="18%">Stock mínimo</th>
                            <th width="20%">Déficit</th>
                        </tr>
                    </thead>

                    <tbody>
                        @foreach ($criticalStock as $record)
                            <tr>
                                <td>
                                    <strong>{{ $record['name'] }}</strong>
                                </td>

                                <td>
                                    {{ $record['type'] === 'product' ? 'Producto' : 'Insumo' }}
                                </td>

                                <td>
                                    {{ number_format($record['stock'], 2, ',', '.') }}
                                    {{ $record['unit'] }}
                                </td>

                                <td>
                                    {{ number_format($record['min_stock'], 2, ',', '.') }}
                                    {{ $record['unit'] }}
                                </td>

                                <td class="stock-warning">
                                    {{ number_format($record['deficit'], 2, ',', '.') }}
                                    {{ $record['unit'] }}
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>

                <div class="table-note">
                    Total de registros críticos: {{ $criticalStock->count() }}
                </div>

            @else
                <div class="empty">
                    No hay productos ni insumos con stock crítico.
                </div>
            @endif
        </div>

    @else

        {{-- LOS REPORTES INDIVIDUALES SE INCORPORARÁN EN SUS SECCIONES --}}
        <div class="section">
            <div class="section-title">
                {{ $title }}
            </div>

            <div class="empty">
                La sección de detalle de este reporte todavía no está incorporada a la plantilla.
            </div>
        </div>

    @endif

    {{-- PIE DE PÁGINA --}}
    <div class="footer">
        <table>
            <tr>
                <td width="70%">
                    TuPedido · Documento generado automáticamente
                </td>

                <td width="30%" class="text-right">
                    Página <span class="page-number"></span>
                    de <span class="page-total"></span>
                </td>
            </tr>
        </table>
    </div>

</body>
</html>
