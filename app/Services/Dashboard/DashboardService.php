<?php

namespace App\Services\Dashboard;

use App\Models\Input;
use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Product;
use App\Models\Production;
use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Models\Sale;
use Carbon\CarbonImmutable;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Validation\ValidationException;

class DashboardService
{
    /**
     * Resuelve el período solicitado y valida los rangos personalizados.
     *
     * Períodos disponibles:
     * today, 7, 30, month, prev.
     *
     * Si no se especifica un período ni un rango, devuelve todos los datos.
     */
    public function resolvePeriod(array $filters = []): array
    {
        $period = $filters['period'] ?? null;
        $from = $filters['from'] ?? null;
        $to = $filters['to'] ?? null;

        if ($period && !in_array($period, [
            'today',
            '7',
            '30',
            'month',
            'prev',
        ], true)) {
            throw ValidationException::withMessages([
                'period' => 'El período seleccionado no es válido.',
            ]);
        }

        if (!$period && ($from || $to)) {
            if (!$from || !$to) {
                throw ValidationException::withMessages([
                    'from' => 'Debés indicar las fechas desde y hasta.',
                ]);
            }

            try {
                $fromDate = CarbonImmutable::parse($from)->startOfDay();
                $toDate = CarbonImmutable::parse($to)->endOfDay();
            } catch (\Throwable $exception) {
                throw ValidationException::withMessages([
                    'from' => 'El rango de fechas no es válido.',
                ]);
            }

            if ($fromDate->greaterThan($toDate)) {
                throw ValidationException::withMessages([
                    'from' => 'La fecha desde no puede ser posterior a la fecha hasta.',
                ]);
            }

            return [
                'from' => $fromDate,
                'to' => $toDate,
                'label' => $fromDate->format('d/m/Y')
                    . ' al '
                    . $toDate->format('d/m/Y'),
                'filtered' => true,
            ];
        }

        $now = CarbonImmutable::now();

        [$fromDate, $toDate] = match ($period) {
            'today' => [
                $now->startOfDay(),
                $now->endOfDay(),
            ],
            '7' => [
                $now->subDays(6)->startOfDay(),
                $now->endOfDay(),
            ],
            '30' => [
                $now->subDays(29)->startOfDay(),
                $now->endOfDay(),
            ],
            'month' => [
                $now->startOfMonth(),
                $now->endOfMonth(),
            ],
            'prev' => [
                $now->subMonth()->startOfMonth(),
                $now->subMonth()->endOfMonth(),
            ],
            default => [null, null],
        };

        return [
            'from' => $fromDate,
            'to' => $toDate,
            'label' => $period
                ? $fromDate->format('d/m/Y')
                    . ' al '
                    . $toDate->format('d/m/Y')
                : 'Todos los períodos',
            'filtered' => $period !== null,
        ];
    }

    /**
     * Aplica un rango de fechas a una consulta.
     */
    private function applyDateFilter(
        Builder $query,
        string $column,
        array $period
    ): Builder {
        if ($period['from'] && $period['to']) {
            $query->whereBetween($column, [
                $period['from'],
                $period['to'],
            ]);
        }

        return $query;
    }

    /**
     * Resuelve la agrupación temporal para los reportes.
     *
     * Valores permitidos:
     * day, month.
     */
    private function resolveGrouping(array $filters = []): string
    {
        $groupBy = $filters['group_by'] ?? 'day';

        if (!in_array($groupBy, ['day', 'month'], true)) {
            throw ValidationException::withMessages([
                'group_by' => 'La agrupación debe ser diaria o mensual.',
            ]);
        }

        return $groupBy;
    }

    /**
     * Obtiene la expresión SQL para agrupar por fecha.
     */
    private function getDateGroupingExpression(
        string $column,
        string $groupBy
    ): string {
        return $groupBy === 'month'
            ? "DATE_FORMAT({$column}, '%Y-%m')"
            : "DATE({$column})";
    }

    /**
     * Panel general del negocio.
     */
    public function getDashboard(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);

        $sales = $this->getSalesReport($filters);
        $orders = $this->getOrdersByStatusReport($filters);
        $purchases = $this->getPurchasesBySupplierReport($filters);
        $production = $this->getProductionReport($filters);
        $criticalStock = $this->getCriticalStockReport();

        $topProducts = $this->getTopProductsReport($filters);
        $profitability = $this->getProfitabilityReport($filters);

        $recentOrdersQuery = Order::query()
            ->latest()
            ->limit(5);

        $this->applyDateFilter(
            $recentOrdersQuery,
            'created_at',
            $period
        );

        $recentOrders = $recentOrdersQuery->get();

        return [
            'period' => $period,

            'kpis' => [
                'sales_total' => $sales['total_sales'],
                'sales_count' => $sales['sales_count'],
                'average_ticket' => $sales['average_ticket'],

                'orders_count' => $orders['total_orders'],

                'purchases_total' => $purchases['total_purchased'],

                'productions_count' => $production['total_productions'],

                'estimated_profit' => $profitability['estimated_profit'],

                'critical_stock_total' => $criticalStock['total'],
                'critical_inputs_count' => $criticalStock['inputs_count'],
                'critical_products_count' => $criticalStock['products_count'],
            ],

            'sales' => $sales,
            'orders' => $orders,
            'purchases' => $purchases,
            'production' => $production,
            'critical_stock' => $criticalStock,
            'top_products' => $topProducts,
            'recent_orders' => $recentOrders,
            'profitability' => $profitability,

            'has_data' => (
                $sales['sales_count'] > 0 ||
                $orders['total_orders'] > 0 ||
                $purchases['purchases_count'] > 0 ||
                $production['total_productions'] > 0
            ),
        ];
    }

    /**
     * Reporte de ventas por período.
     *
     * Fuente: Sale.
     * Fecha: sold_at.
     *
     * Incluye:
     * - Total vendido.
     * - Cantidad de ventas.
     * - Ticket promedio.
     * - Pedidos entregados.
     * - Distribución por método de pago.
     * - Participación del método seleccionado.
     * - Evolución diaria o mensual.
     */
    public function getSalesReport(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);
        $groupBy = $this->resolveGrouping($filters);

        $baseQuery = Sale::query();

        $this->applyDateFilter(
            $baseQuery,
            'sold_at',
            $period
        );

        $periodSalesCount = (clone $baseQuery)->count();
        $periodTotalSales = (float) (clone $baseQuery)->sum('total');

        // Distribución completa por método de pago.
        $paymentMethods = (clone $baseQuery)
            ->selectRaw('
                payment_method,
                COUNT(*) as quantity,
                SUM(total) as total
            ')
            ->groupBy('payment_method')
            ->orderByDesc('total')
            ->get()
            ->mapWithKeys(fn ($item) => [
                $item->payment_method ?? 'Sin especificar' => [
                    'quantity' => (int) $item->quantity,
                    'total' => (float) $item->total,
                    'percentage' => $periodTotalSales > 0
                        ? round(
                            ((float) $item->total / $periodTotalSales) * 100,
                            2
                        )
                        : 0,
                ],
            ]);

        $query = clone $baseQuery;

        if (!empty($filters['payment_method'])) {
            $query->where(
                'payment_method',
                $filters['payment_method']
            );
        }

        $salesCount = (clone $query)->count();
        $totalSales = (float) (clone $query)->sum('total');

        $deliveredOrdersCount = (clone $query)
            ->distinct()
            ->count('order_id');

        $selectedPaymentMethod = null;

        if (!empty($filters['payment_method'])) {
            $selectedTotal = (float) (
                $paymentMethods[$filters['payment_method']]['total'] ?? 0
            );

            $selectedQuantity = (int) (
                $paymentMethods[$filters['payment_method']]['quantity'] ?? 0
            );

            $selectedPaymentMethod = [
                'method' => $filters['payment_method'],
                'quantity' => $selectedQuantity,
                'total' => $selectedTotal,
                'percentage' => $periodTotalSales > 0
                    ? round(
                        ($selectedTotal / $periodTotalSales) * 100,
                        2
                    )
                    : 0,
            ];
        }

        // Evolución diaria o mensual.
        $dateExpression = $this->getDateGroupingExpression(
            'sold_at',
            $groupBy
        );

        $evolution = (clone $query)
            ->selectRaw("
                {$dateExpression} as period_key,
                COUNT(*) as sales_count,
                SUM(total) as total_sales
            ")
            ->groupBy('period_key')
            ->orderBy('period_key')
            ->get()
            ->map(fn ($item) => [
                'period' => $item->period_key,
                'sales_count' => (int) $item->sales_count,
                'total_sales' => (float) $item->total_sales,
            ]);

        return [
            'period' => $period,
            'group_by' => $groupBy,

            'sales_count' => $salesCount,
            'total_sales' => $totalSales,
            'average_ticket' => $salesCount > 0
                ? round($totalSales / $salesCount, 2)
                : 0,

            'delivered_orders_count' => $deliveredOrdersCount,

            'period_sales_count' => $periodSalesCount,
            'period_total_sales' => $periodTotalSales,

            'payment_methods' => $paymentMethods,
            'selected_payment_method' => $selectedPaymentMethod,

            'evolution' => $evolution,

            'has_data' => $salesCount > 0,
        ];
    }

    /**
     * Reporte de pedidos agrupados por estado.
     *
     * Fuente: Order.
     * Fecha: created_at.
     *
     * El gráfico siempre muestra la distribución completa.
     * El filtro order_status solamente afecta el listado de pedidos.
     */
    public function getOrdersByStatusReport(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);

        $query = Order::query();

        $this->applyDateFilter(
            $query,
            'created_at',
            $period
        );

        $statuses = [
            'received',
            'preparing',
            'on_the_way',
            'delivered',
            'canceled',
        ];

        // Distribución completa para el gráfico de torta.
        $counts = (clone $query)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        $totalOrders = (int) $counts->sum();

        $results = [];

        foreach ($statuses as $status) {
            $quantity = (int) ($counts[$status] ?? 0);

            $results[$status] = [
                'quantity' => $quantity,
                'percentage' => $totalOrders > 0
                    ? round(
                        ($quantity / $totalOrders) * 100,
                        2
                    )
                    : 0,
            ];
        }

        // Filtro independiente para consultar pedidos.
        $selectedStatus = $filters['order_status'] ?? null;

        $ordersQuery = clone $query;

        if ($selectedStatus) {
            $ordersQuery->where('status', $selectedStatus);
        }

        $filteredOrdersCount = (clone $ordersQuery)->count();

        $filteredOrders = $ordersQuery
            ->select([
                'id',
                'customer_name',
                'status',
                'total',
                'created_at',
            ])
            ->latest()
            ->limit(10)
            ->get()
            ->map(fn ($order) => [
                'id' => $order->id,
                'customer_name' => $order->customer_name,
                'status' => $order->status,
                'total' => (float) $order->total,
                'created_at' => $order->created_at,
            ]);

        return [
            'period' => $period,

            'total_orders' => $totalOrders,
            'statuses' => $results,

            'selected_status' => $selectedStatus,
            'filtered_orders_count' => $filteredOrdersCount,
            'filtered_orders' => $filteredOrders,

            'has_data' => $totalOrders > 0,
            'has_filtered_orders' => $filteredOrdersCount > 0,
        ];
    }

    /**
     * Ranking de los 10 productos más vendidos.
     *
     * Solo considera pedidos entregados con una venta registrada.
     * La fecha utilizada es Sale.sold_at.
     */
    public function getTopProductsReport(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);

        $query = OrderProduct::query()
            ->select('order_products.product_id')
            ->selectRaw('SUM(order_products.quantity) as quantity_sold')
            ->selectRaw('SUM(order_products.subtotal) as total_sold')
            ->whereHas('order', function ($orderQuery) use ($period) {
                $orderQuery
                    ->where('status', 'delivered')
                    ->whereHas('sale', function ($saleQuery) use ($period) {
                        $this->applyDateFilter(
                            $saleQuery,
                            'sold_at',
                            $period
                        );
                    });
            })
            ->with('product.category')
            ->groupBy('order_products.product_id')
            ->orderByDesc('quantity_sold')
            ->orderByDesc('total_sold');

        if (!empty($filters['category_id'])) {
            $query->whereHas('product', function ($productQuery) use ($filters) {
                $productQuery->where(
                    'category_id',
                    $filters['category_id']
                );
            });
        }

        $products = $query
            ->limit(10)
            ->get()
            ->values()
            ->map(function ($item, $index) {
                return [
                    'position' => $index + 1,
                    'product_id' => $item->product_id,
                    'name' => $item->product?->name ?? 'Producto desconocido',
                    'category' => $item->product?->category?->name
                        ?? 'Sin categoría',
                    'quantity_sold' => (float) $item->quantity_sold,
                    'total_sold' => (float) $item->total_sold,
                ];
            });

        return [
            'period' => $period,
            'products' => $products,
            'has_data' => $products->isNotEmpty(),
        ];
    }

    /**
     * Compras agrupadas por proveedor.
     *
     * Fuente: Purchase.
     * Fecha: purchase_date.
     *
     * Sin filtro purchase_status, excluye las compras canceladas.
     *
     * Incluye:
     * - Totales y cantidades por proveedor.
     * - Participación porcentual.
     * - Proveedor con mayor importe comprado.
     * - Proveedor con más operaciones.
     * - Cantidades e importes por insumo.
     * - Evolución diaria o mensual.
     */
    public function getPurchasesBySupplierReport(
        array $filters = []
    ): array {
        $period = $this->resolvePeriod($filters);
        $groupBy = $this->resolveGrouping($filters);

        $baseQuery = Purchase::query();

        $this->applyDateFilter(
            $baseQuery,
            'purchase_date',
            $period
        );

        // Filtro independiente del estado de la compra.
        if (!empty($filters['purchase_status'])) {
            $baseQuery->where(
                'status',
                $filters['purchase_status']
            );
        } else {
            $baseQuery->where('status', '!=', 'cancelled');
        }

        if (!empty($filters['supplier_id'])) {
            $baseQuery->where(
                'supplier_id',
                $filters['supplier_id']
            );
        }

        $purchasesCount = (clone $baseQuery)->count();

        $totalPurchased = (float) (clone $baseQuery)->sum('total');

        // Compras agrupadas por proveedor.
        $suppliers = (clone $baseQuery)
            ->select('supplier_id')
            ->selectRaw('
                COUNT(*) as purchases_count,
                SUM(total) as total_purchased
            ')
            ->with('supplier:id,name')
            ->groupBy('supplier_id')
            ->orderByDesc('total_purchased')
            ->get()
            ->map(function ($item) use ($totalPurchased) {
                return [
                    'supplier_id' => $item->supplier_id,
                    'supplier' => $item->supplier?->name
                        ?? 'Proveedor desconocido',
                    'purchases_count' => (int) $item->purchases_count,
                    'total_purchased' => (float) $item->total_purchased,
                    'percentage' => $totalPurchased > 0
                        ? round(
                            (
                                (float) $item->total_purchased
                                / $totalPurchased
                            ) * 100,
                            2
                        )
                        : 0,
                ];
            })
            ->values();

        // Top 10 proveedores por importe total comprado.
        $topSuppliers = $suppliers
            ->take(10)
            ->values();

        $topSupplierByTotal = $suppliers
            ->sortByDesc('total_purchased')
            ->first();

        $topSupplierByPurchases = $suppliers
            ->sortByDesc('purchases_count')
            ->first();

        // IDs de compras que cumplen los filtros aplicados.
        $purchaseIds = (clone $baseQuery)->select('id');

        // Cantidad total de insumos comprados.
        $inputsQuantity = (float) PurchaseItem::query()
            ->whereIn('purchase_id', $purchaseIds)
            ->sum('quantity');

        // Detalle de insumos comprados.
        $inputs = PurchaseItem::query()
            ->whereIn('purchase_id', $purchaseIds)
            ->select('input_id')
            ->selectRaw('
                SUM(quantity) as quantity_purchased,
                SUM(total_price) as total_purchased
            ')
            ->with('input:id,name,unit')
            ->groupBy('input_id')
            ->orderByDesc('quantity_purchased')
            ->get()
            ->map(function ($item) {
                return [
                    'input_id' => $item->input_id,
                    'input' => $item->input?->name
                        ?? 'Insumo desconocido',
                    'quantity_purchased' => (float) $item->quantity_purchased,
                    'unit' => $item->input?->unit,
                    'total_purchased' => (float) $item->total_purchased,
                ];
            })
            ->values();

        // Evolución diaria o mensual de las compras.
        $dateExpression = $this->getDateGroupingExpression(
            'purchase_date',
            $groupBy
        );

        $evolution = (clone $baseQuery)
            ->selectRaw("
                {$dateExpression} as period_key,
                COUNT(*) as purchases_count,
                SUM(total) as total_purchased
            ")
            ->groupBy('period_key')
            ->orderBy('period_key')
            ->get()
            ->map(fn ($item) => [
                'period' => $item->period_key,
                'purchases_count' => (int) $item->purchases_count,
                'total_purchased' => (float) $item->total_purchased,
            ]);

        return [
            'period' => $period,
            'group_by' => $groupBy,

            'selected_status' => $filters['purchase_status'] ?? null,
            'selected_supplier_id' => $filters['supplier_id'] ?? null,

            'purchases_count' => $purchasesCount,
            'total_purchased' => $totalPurchased,
            'inputs_quantity' => $inputsQuantity,

            'suppliers' => $suppliers,
            'top_suppliers' => $topSuppliers,
            'top_supplier_by_total' => $topSupplierByTotal,
            'top_supplier_by_purchases' => $topSupplierByPurchases,

            'inputs' => $inputs,

            'evolution' => $evolution,

            'has_data' => $purchasesCount > 0,
        ];
    }

    /**
     * Reporte de producción por período.
     *
     * Fuente: Production.
     * Fecha: production_date.
     */
    public function getProductionReport(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);

        $query = Production::query();

        $this->applyDateFilter(
            $query,
            'production_date',
            $period
        );

        // Filtro independiente del estado de producción.
        if (!empty($filters['production_status'])) {
            $query->where(
                'status',
                $filters['production_status']
            );
        }

        $productions = $query
            ->with(['inputs', 'products.product'])
            ->orderByDesc('production_date')
            ->get();

        $statuses = [
            'draft' => 0,
            'confirmed' => 0,
            'cancelled' => 0,
        ];

        $activeProductions = $productions->where(
            'status',
            '!=',
            'cancelled'
        );

        foreach ($productions as $production) {
            if (array_key_exists($production->status, $statuses)) {
                $statuses[$production->status]++;
            }
        }

        $totalCost = (float) $activeProductions->sum('total_cost');

        $unitsProduced = (float) $activeProductions
            ->flatMap(fn ($production) => $production->products)
            ->sum('quantity_produced');

        $inputsConsumed = (float) $activeProductions
            ->flatMap(fn ($production) => $production->inputs)
            ->sum('quantity_used');

        $details = $productions->map(function ($production) {
            return [
                'id' => $production->id,
                'code' => $production->code,
                'production_date' => $production->production_date,
                'status' => $production->status,
                'total_cost' => (float) $production->total_cost,
                'units_produced' => (float) $production->products->sum(
                    'quantity_produced'
                ),
            ];
        });

        return [
            'period' => $period,
            'total_productions' => $productions->count(),
            'total_cost' => $totalCost,
            'units_produced' => $unitsProduced,
            'inputs_consumed' => $inputsConsumed,
            'statuses' => $statuses,
            'productions' => $details,
            'has_data' => $productions->isNotEmpty(),
        ];
    }

    /**
     * Reporte consolidado de stock crítico.
     *
     * No aplica filtro de fechas.
     * Incluye registros activos e inactivos.
     */
    public function getCriticalStockReport(array $filters = []): array
    {
        $type = $filters['type'] ?? null;
        $categoryId = $filters['category_id'] ?? null;

        if ($type && !in_array($type, ['product', 'input'], true)) {
            throw ValidationException::withMessages([
                'type' => 'El tipo de registro seleccionado no es válido.',
            ]);
        }

        $records = collect();

        if (!$type || $type === 'product') {
            $products = Product::query()
                ->with('category')
                ->whereColumn('stock', '<=', 'min_stock')
                ->when($categoryId, function ($query) use ($categoryId) {
                    $query->where('category_id', $categoryId);
                })
                ->get();

            $records = $records->concat(
                $products->map(function ($product) {
                    return [
                        'id' => $product->id,
                        'name' => $product->name,
                        'type' => 'product',
                        'category' => $product->category?->name,
                        'stock' => (float) $product->stock,
                        'min_stock' => (float) $product->min_stock,
                        'deficit' => max(
                            0,
                            (float) $product->min_stock
                                - (float) $product->stock
                        ),
                        'unit' => $product->unit,
                        'status' => $product->status,
                    ];
                })
            );
        }

        if (!$type || $type === 'input') {
            $inputs = Input::query()
                ->whereColumn('stock', '<=', 'min_stock')
                ->get();

            $records = $records->concat(
                $inputs->map(function ($input) {
                    return [
                        'id' => $input->id,
                        'name' => $input->name,
                        'type' => 'input',
                        'category' => null,
                        'stock' => (float) $input->stock,
                        'min_stock' => (float) $input->min_stock,
                        'deficit' => max(
                            0,
                            (float) $input->min_stock
                                - (float) $input->stock
                        ),
                        'unit' => $input->unit,
                        'status' => $input->is_active
                            ? 'active'
                            : 'inactive',
                    ];
                })
            );
        }

        $records = $records
            ->sortBy('name')
            ->values();

        $inputsCount = $records
            ->where('type', 'input')
            ->count();

        $productsCount = $records
            ->where('type', 'product')
            ->count();

        return [
            'total' => $records->count(),
            'inputs_count' => $inputsCount,
            'products_count' => $productsCount,
            'records' => $records,
            'has_data' => $records->isNotEmpty(),
        ];
    }

    /**
     * Reporte de rentabilidad por período.
     *
     * Fuente de ingresos: subtotales de pedidos entregados.
     * Fuente de costos: Product.cost_price.
     * Fecha: Sale.sold_at.
     *
     * Los productos sin costo se informan por separado.
     */
    public function getProfitabilityReport(array $filters = []): array
    {
        $period = $this->resolvePeriod($filters);

        $query = OrderProduct::query()
            ->join(
                'orders',
                'orders.id',
                '=',
                'order_products.order_id'
            )
            ->join(
                'sales',
                'sales.order_id',
                '=',
                'orders.id'
            )
            ->join(
                'products',
                'products.id',
                '=',
                'order_products.product_id'
            )
            ->leftJoin(
                'categories',
                'categories.id',
                '=',
                'products.category_id'
            )
            ->where('orders.status', 'delivered');

        $this->applyDateFilter(
            $query,
            'sales.sold_at',
            $period
        );

        if (!empty($filters['category_id'])) {
            $query->where(
                'products.category_id',
                $filters['category_id']
            );
        }

        $products = $query
            ->select([
                'products.id as product_id',
                'products.name as product_name',
                'products.cost_price',
                'categories.name as category_name',
            ])
            ->selectRaw('SUM(order_products.quantity) as quantity_sold')
            ->selectRaw('SUM(order_products.subtotal) as revenue')
            ->groupBy(
                'products.id',
                'products.name',
                'products.cost_price',
                'categories.name'
            )
            ->orderByDesc('revenue')
            ->get()
            ->map(function ($item) {
                $quantity = (float) $item->quantity_sold;
                $revenue = (float) $item->revenue;

                $hasCost = $item->cost_price !== null;

                $estimatedCost = $hasCost
                    ? $quantity * (float) $item->cost_price
                    : null;

                $profit = $hasCost
                    ? $revenue - $estimatedCost
                    : null;

                $margin = $hasCost && $revenue > 0
                    ? round(($profit / $revenue) * 100, 2)
                    : 0;

                return [
                    'product_id' => $item->product_id,
                    'product' => $item->product_name,
                    'category' => $item->category_name
                        ?? 'Sin categoría',
                    'quantity_sold' => $quantity,
                    'revenue' => $revenue,
                    'unit_cost' => $hasCost
                        ? (float) $item->cost_price
                        : null,
                    'estimated_cost' => $estimatedCost,
                    'profit' => $profit,
                    'margin' => $margin,
                    'has_cost' => $hasCost,
                ];
            });

        $productsWithCost = $products->where('has_cost', true);
        $productsWithoutCost = $products->where('has_cost', false);

        $totalRevenue = (float) $products->sum('revenue');

        $revenueWithoutCost = (float) $productsWithoutCost->sum(
            'revenue'
        );

        $totalCost = (float) $productsWithCost->sum(
            'estimated_cost'
        );

        $estimatedProfit = $totalRevenue - $totalCost;

        $overallMargin = $totalRevenue > 0
            ? round(
                ($estimatedProfit / $totalRevenue) * 100,
                2
            )
            : 0;

        $byCategory = $products
            ->groupBy('category')
            ->map(function ($items, $category) {
                $revenue = (float) $items->sum('revenue');

                $knownCost = (float) $items
                    ->where('has_cost', true)
                    ->sum('estimated_cost');

                $profit = $revenue - $knownCost;

                return [
                    'category' => $category,
                    'revenue' => $revenue,
                    'estimated_cost' => $knownCost,
                    'profit' => $profit,
                    'margin' => $revenue > 0
                        ? round(($profit / $revenue) * 100, 2)
                        : 0,
                ];
            })
            ->values();

        return [
            'period' => $period,

            'total_revenue' => $totalRevenue,
            'estimated_cost' => $totalCost,
            'estimated_profit' => $estimatedProfit,
            'margin' => $overallMargin,

            'products_without_cost' => $productsWithoutCost->count(),
            'revenue_without_cost' => $revenueWithoutCost,
            'has_complete_cost_data' => $productsWithoutCost->isEmpty(),

            'products' => $products->values(),
            'categories' => $byCategory,

            'has_data' => $products->isNotEmpty(),
        ];
    }
}
