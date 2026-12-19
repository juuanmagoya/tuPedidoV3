<?php

namespace App\Services\AiAssistant;

use App\Models\Order;
use App\Models\OrderProduct;
use App\Models\Sale;
use App\Services\AiAssistant\Contracts\AnalysisServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class OrderAnalysisService implements AnalysisServiceInterface
{
    /**
     * Nombre del módulo.
     */
    public function getModuleName(): string
    {
        return 'orders';
    }

    /**
     * Análisis completo del módulo.
     */
    public function analyze(): array
    {
        return [
            'module' => $this->getModuleName(),
            'summary' => $this->getSummary(),
            'statistics' => $this->getStatistics(),
            'alerts' => $this->getAlerts(),
            'recommendations' => $this->getRecommendations(),
        ];
    }

    /**
     * Resumen general.
     */
    public function getSummary(): array
    {
        return [
            'today' => $this->getTodayOrdersSummary(),
            'week' => $this->getWeeklyOrdersSummary(),
            'month' => $this->getMonthlyOrdersSummary(),
        ];
    }

    /**
     * Estadísticas.
     */
    public function getStatistics(): array
    {
        return [
            'today_revenue' => $this->getTodayRevenue(),
            'monthly_revenue' => $this->getMonthlyRevenue(),
            'average_order' => $this->getAverageOrder(),
            'orders_by_status' => $this->getOrdersByStatus(),
            'completed_orders_by_customer' => $this->getCompletedOrdersByCustomer(),
        ];
    }

    /**
     * Alertas.
     */
    public function getAlerts(): array
    {
        return [
            'pending_orders' => $this->getPendingOrdersSummary(),
        ];
    }

    /**
     * Recomendaciones.
     */
    public function getRecommendations(): array
    {
        return [
            'best_selling_products' => $this->getBestSellingProducts(),
            'worst_selling_products' => $this->getWorstSellingProducts(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Resúmenes de pedidos
    |--------------------------------------------------------------------------
    */

    private function getTodayOrdersSummary(): array
    {
        return $this->getOrdersSummary(
            today()->startOfDay(),
            today()->endOfDay()
        );
    }

    private function getWeeklyOrdersSummary(): array
    {
        return $this->getOrdersSummary(
            Carbon::now()->startOfWeek(),
            Carbon::now()->endOfWeek()
        );
    }

    private function getMonthlyOrdersSummary(): array
    {
        return $this->getOrdersSummary(
            Carbon::now()->startOfMonth(),
            Carbon::now()->endOfMonth()
        );
    }

    /**
     * Los pedidos se cuentan por fecha de creación.
     * Los ingresos y promedios se calculan por fecha de venta.
     */
    private function getOrdersSummary(
        Carbon $start,
        Carbon $end
    ): array {
        $totalOrders = Order::query()
            ->whereBetween('created_at', [$start, $end])
            ->count();

        $sales = Sale::query()
            ->whereBetween('sold_at', [$start, $end]);

        return [
            'total_orders' => $totalOrders,
            'total_revenue' => (float) (clone $sales)->sum('total'),
            'average_order' => round(
                (float) (clone $sales)->avg('total'),
                2
            ),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Pedidos pendientes
    |--------------------------------------------------------------------------
    */

    private function getPendingOrdersSummary(): array
    {
        $statuses = [
            'received',
            'preparing',
            'on_the_way',
        ];

        return [
            'total_pending' => Order::query()
                ->whereIn('status', $statuses)
                ->count(),

            'orders' => Order::query()
                ->whereIn('status', $statuses)
                ->with('customer')
                ->latest()
                ->get(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Estadísticas
    |--------------------------------------------------------------------------
    */

    private function getOrdersByStatus(): array
    {
        $statuses = Order::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'received' => (int) ($statuses['received'] ?? 0),
            'preparing' => (int) ($statuses['preparing'] ?? 0),
            'on_the_way' => (int) ($statuses['on_the_way'] ?? 0),
            'delivered' => (int) ($statuses['delivered'] ?? 0),
            'canceled' => (int) ($statuses['canceled'] ?? 0),
        ];
    }

    private function getTodayRevenue(): float
    {
        return (float) Sale::query()
            ->whereDate('sold_at', today())
            ->sum('total');
    }

    private function getMonthlyRevenue(): float
    {
        return (float) Sale::query()
            ->whereMonth('sold_at', now()->month)
            ->whereYear('sold_at', now()->year)
            ->sum('total');
    }

    private function getAverageOrder(): float
    {
        return round(
            (float) Sale::query()->avg('total'),
            2
        );
    }

    /**
     * Cantidad de pedidos entregados agrupados por cliente.
     */
    private function getCompletedOrdersByCustomer(): array
    {
        return Order::query()
            ->select(
                'customer_id',
                'customer_name',
                DB::raw('COUNT(*) as total_orders'),
                DB::raw('SUM(total) as total_amount')
            )
            ->where('status', 'delivered')
            ->groupBy('customer_id', 'customer_name')
            ->orderByDesc('total_orders')
            ->get()
            ->map(function ($customer) {
                return [
                    'customer_id' => $customer->customer_id,
                    'customer_name' => $customer->customer_name ?: 'Sin nombre',
                    'total_orders' => (int) $customer->total_orders,
                    'total_amount' => (float) $customer->total_amount,
                ];
            })
            ->toArray();
    }

    /*
    |--------------------------------------------------------------------------
    | Productos más y menos vendidos
    |--------------------------------------------------------------------------
    */

    private function getBestSellingProducts(int $limit = 5): Collection
    {
        return OrderProduct::query()
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->with('product')
            ->whereHas('order', function ($query) {
                $query->where('status', 'delivered');
            })
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->limit($limit)
            ->get();
    }

    private function getWorstSellingProducts(int $limit = 5): Collection
    {
        return OrderProduct::query()
            ->select(
                'product_id',
                DB::raw('SUM(quantity) as total_quantity')
            )
            ->with('product')
            ->whereHas('order', function ($query) {
                $query->where('status', 'delivered');
            })
            ->groupBy('product_id')
            ->orderBy('total_quantity')
            ->limit($limit)
            ->get();
    }
}
