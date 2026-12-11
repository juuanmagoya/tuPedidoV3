<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">

    <title>Factura Pedido #{{ $order->id }}</title>

    <style>
        @page {
            margin: 28px;
        }

        * {
            box-sizing: border-box;
        }

        body {
            margin: 0;
            padding: 0;
            background: #f4efe8;
            color: #392d25;
            font-family: 'DejaVu Sans', sans-serif;
            font-size: 11px;
            line-height: 1.5;
        }

        .container {
            width: 100%;
            max-width: 800px;
            margin: 0 auto;
            padding: 28px;
            background: #fffdf9;
        }

        .header {
            padding: 26px;
            background: #2d2621;
            color: #f3eae0;
            border-radius: 8px;
        }

        .empresa-info {
            float: left;
            width: 55%;
        }

        .factura-info {
            float: right;
            width: 40%;
            text-align: right;
        }

        .brand-label {
            margin: 0 0 7px;
            color: #e8b875;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: 2px;
            text-transform: uppercase;
        }

        .empresa-info h1 {
            margin: 0;
            color: #f3eae0;
            font-size: 23px;
            font-weight: bold;
        }

        .empresa-info p {
            margin: 10px 0 0;
            color: #c4b5a6;
            font-size: 10px;
            line-height: 1.8;
        }

        .factura-info h2 {
            margin: 0;
            color: #e8b875;
            font-size: 22px;
            letter-spacing: 2px;
        }

        .factura-info p {
            margin: 9px 0 0;
            color: #e8dccf;
            font-size: 10px;
            line-height: 1.9;
        }

        .factura-info strong {
            color: #f3eae0;
        }

        .clear {
            clear: both;
        }

        .accent-line {
            height: 4px;
            margin: 0 0 25px;
            background: #b96745;
            border-radius: 0 0 4px 4px;
        }

        .section-title {
            margin: 0 0 12px;
            color: #8c593b;
            font-size: 10px;
            font-weight: bold;
            letter-spacing: 1.2px;
            text-transform: uppercase;
        }

        .cliente-info {
            margin: 0 0 27px;
            padding: 17px 19px;
            background: #f7f1e9;
            border: 1px solid #e9ded1;
            border-left: 4px solid #b96745;
            border-radius: 5px;
        }

        .cliente-grid {
            width: 100%;
            border-collapse: collapse;
        }

        .cliente-grid td {
            width: 50%;
            padding: 5px 8px 5px 0;
            border: none;
            vertical-align: top;
        }

        .field-label {
            display: block;
            margin-bottom: 2px;
            color: #927f70;
            font-size: 9px;
            font-weight: bold;
            text-transform: uppercase;
        }

        .field-value {
            color: #392d25;
            font-size: 11px;
            font-weight: bold;
        }

        .status-badge {
            display: inline-block;
            padding: 4px 9px;
            border-radius: 20px;
            font-size: 9px;
            font-weight: bold;
        }

        .status-received {
            background: #e7eef8;
            color: #345b87;
        }

        .status-preparing {
            background: #fff0d5;
            color: #946018;
        }

        .status-on-the-way {
            background: #eee7f8;
            color: #684a91;
        }

        .status-delivered {
            background: #e5f1e5;
            color: #426c43;
        }

        .status-canceled {
            background: #f8e5e2;
            color: #9c4035;
        }

        .status-default {
            background: #eee8e0;
            color: #6f6256;
        }

        .products-title {
            margin: 0 0 12px;
            color: #392d25;
            font-size: 13px;
            font-weight: bold;
        }

        .table {
            width: 100%;
            margin-bottom: 22px;
            border-collapse: collapse;
        }

        .table thead th {
            padding: 11px 10px;
            background: #49352a;
            color: #f3eae0;
            border: 1px solid #49352a;
            font-size: 9px;
            font-weight: bold;
            letter-spacing: .5px;
            text-align: left;
            text-transform: uppercase;
        }

        .table tbody td {
            padding: 11px 10px;
            border-bottom: 1px solid #eee5da;
            color: #514237;
            font-size: 10px;
        }

        .table tbody tr:nth-child(even) {
            background: #faf6f0;
        }

        .table tbody td:first-child {
            color: #9b806b;
        }

        .table tbody td.product-name {
            color: #392d25;
            font-weight: bold;
        }

        .text-right {
            text-align: right !important;
        }

        .text-center {
            text-align: center !important;
        }

        .totals-wrapper {
            width: 100%;
            margin: 10px 0 28px;
        }

        .table-totals {
            width: 280px;
            margin-left: auto;
            border-collapse: collapse;
        }

        .table-totals td {
            padding: 7px 9px;
            color: #756558;
            font-size: 10px;
        }

        .table-totals tr.total td {
            padding-top: 13px;
            border-top: 2px solid #b96745;
            color: #392d25;
            font-size: 15px;
            font-weight: bold;
        }

        .table-totals tr.total td:last-child {
            color: #a95d3d;
        }

        .observaciones {
            margin-top: 25px;
            padding: 15px 18px;
            background: #f7f1e9;
            border: 1px solid #e9ded1;
            border-radius: 5px;
        }

        .observaciones p {
            margin: 5px 0;
            color: #66564a;
            font-size: 10px;
        }

        .observaciones strong {
            color: #392d25;
        }

        .footer {
            margin-top: 35px;
            padding-top: 18px;
            border-top: 1px solid #e9ded1;
            text-align: center;
        }

        .footer-brand {
            margin: 0 0 5px;
            color: #8c593b;
            font-size: 12px;
            font-weight: bold;
        }

        .footer p {
            margin: 3px 0;
            color: #9b8b7d;
            font-size: 9px;
        }

        .footer-message {
            margin-top: 12px !important;
            color: #b96745 !important;
            font-size: 10px !important;
            font-weight: bold;
        }

        @media print {
            body {
                background: #ffffff;
            }

            .container {
                max-width: none;
                padding: 0;
            }

            .header {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }

            .table thead th,
            .cliente-info,
            .observaciones,
            .table tbody tr:nth-child(even) {
                -webkit-print-color-adjust: exact;
                print-color-adjust: exact;
            }
        }
    </style>
</head>

<body>
    <div class="container">

        {{-- ENCABEZADO --}}
        <div class="header">
            <div class="empresa-info">
                <p class="brand-label">Panadería artesanal</p>

                <h1>{{ config('app.name', 'TuPedido') }}</h1>

                <p>
                    Dirección de tu negocio<br>
                    Teléfono: (123) 456-7890<br>
                    Email: info@mitienda.com<br>
                    NIT: 123456789-0
                </p>
            </div>

            <div class="factura-info">
                <h2>FACTURA</h2>

                <p>
                    <strong>N° de pedido:</strong> #{{ $order->id }}<br>
                    <strong>Fecha:</strong> {{ $order->created_at->format('d/m/Y') }}<br>
                    <strong>Hora:</strong> {{ $order->created_at->format('H:i') }}
                </p>
            </div>

            <div class="clear"></div>
        </div>

        <div class="accent-line"></div>

        {{-- INFORMACIÓN DEL CLIENTE --}}
        @php
            $invoiceStatusMap = [
                'received' => ['label' => 'Recibido', 'class' => 'status-received'],
                'preparing' => ['label' => 'En preparación', 'class' => 'status-preparing'],
                'on_the_way' => ['label' => 'En camino', 'class' => 'status-on-the-way'],
                'delivered' => ['label' => 'Entregado', 'class' => 'status-delivered'],
                'canceled' => ['label' => 'Cancelado', 'class' => 'status-canceled'],
            ];

            $invoiceStatus = $invoiceStatusMap[$order->status] ?? [
                'label' => 'Desconocido',
                'class' => 'status-default',
            ];
        @endphp

        <div class="cliente-info">
            <h3 class="section-title">Información del cliente</h3>

            <table class="cliente-grid">
                <tr>
                    <td>
                        <span class="field-label">Nombre</span>
                        <span class="field-value">{{ $order->customer_name }}</span>
                    </td>

                    <td>
                        <span class="field-label">Estado del pedido</span>
                        <span class="status-badge {{ $invoiceStatus['class'] }}">
                            {{ $invoiceStatus['label'] }}
                        </span>
                    </td>
                </tr>

                <tr>
                    <td>
                        <span class="field-label">Tipo de pedido</span>
                        <span class="field-value">
                            {{ $order->order_type === 'delivery' ? 'Delivery' : 'En local' }}
                        </span>
                    </td>

                    @if($order->address)
                        <td>
                            <span class="field-label">Dirección</span>
                            <span class="field-value">{{ $order->address }}</span>
                        </td>
                    @endif
                </tr>
            </table>
        </div>

        {{-- PRODUCTOS --}}
        <h3 class="products-title">Detalle del pedido</h3>

        <table class="table">
            <thead>
                <tr>
                    <th width="6%">#</th>
                    <th width="42%">Producto</th>
                    <th width="14%" class="text-center">Cantidad</th>
                    <th width="19%" class="text-right">Precio unit.</th>
                    <th width="19%" class="text-right">Subtotal</th>
                </tr>
            </thead>

            <tbody>
                @foreach($order->products as $index => $item)
                    <tr>
                        <td>{{ $index + 1 }}</td>

                        <td class="product-name">
                            {{ $item->product->name ?? 'Producto' }}
                        </td>

                        <td class="text-center">
                            {{ $item->quantity }}
                        </td>

                        <td class="text-right">
                            $ {{ number_format($item->unit_price, 2, ',', '.') }}
                        </td>

                        <td class="text-right">
                            $ {{ number_format($item->quantity * $item->unit_price, 2, ',', '.') }}
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

        {{-- TOTALES --}}
        <div class="totals-wrapper">
            <table class="table-totals">
                <tr>
                    <td><strong>SUBTOTAL</strong></td>
                    <td class="text-right">
                        $ {{ number_format($order->total, 2, ',', '.') }}
                    </td>
                </tr>

                <tr>
                    <td><strong>IVA (0%)</strong></td>
                    <td class="text-right">$ 0,00</td>
                </tr>

                <tr class="total">
                    <td>TOTAL</td>
                    <td class="text-right">
                        $ {{ number_format($order->total, 2, ',', '.') }}
                    </td>
                </tr>
            </table>
        </div>

        {{-- OBSERVACIONES --}}
        <div class="observaciones">
            <h3 class="section-title">Observaciones</h3>

            <p>
                <strong>Fecha de registro:</strong>
                {{ $order->created_at->format('d/m/Y \a \l\a\s H:i') }}
            </p>

            @if($order->notes)
                <p>
                    <strong>Notas adicionales:</strong>
                    {{ $order->notes }}
                </p>
            @endif
        </div>

        {{-- PIE --}}
        <div class="footer">
            <p class="footer-brand">
                {{ config('app.name', 'TuPedido') }}
            </p>

            <p>
                Este documento fue generado automáticamente.
            </p>

            <p>
                Fecha de generación: {{ now()->format('d/m/Y H:i') }}
            </p>

        </div>
    </div>
</body>
</html>