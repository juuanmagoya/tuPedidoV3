<?php

namespace App\Services\AiAssistant;

use App\Models\Purchase;
use App\Models\PurchaseItem;
use App\Services\AiAssistant\Contracts\AnalysisServiceInterface;
use Illuminate\Support\Collection;

class PurchaseSuggestionService implements AnalysisServiceInterface
{
    /**
     * Estados que representan compras abiertas.
     */
    private const OPEN_PURCHASE_STATUSES = [
        'pending',
        'approved',
        'in_transit',
    ];

    /**
     * Estado de una compra cancelada.
     */
    private const CANCELLED_STATUS = 'cancelled';

    /**
     * Servicio de análisis de inventario.
     */
    public function __construct(
        private StockAnalysisService $stockAnalysisService
    ) {
    }

    /**
     * Nombre del módulo.
     */
    public function getModuleName(): string
    {
        return 'purchases';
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
     * Resumen general de compras.
     */
    public function getSummary(): array
    {
        return [
            'pending_purchases' => Purchase::query()
                ->where('status', 'pending')
                ->count(),

            'approved_purchases' => Purchase::query()
                ->where('status', 'approved')
                ->count(),

            'in_transit_purchases' => Purchase::query()
                ->where('status', 'in_transit')
                ->count(),

            'open_purchases' => Purchase::query()
                ->whereIn('status', self::OPEN_PURCHASE_STATUSES)
                ->count(),

            'monthly_purchase_cost' => $this->getMonthlyPurchaseCost(),
        ];
    }

    /**
     * Estadísticas económicas de las compras.
     *
     * Excluye las compras canceladas.
     */
    public function getStatistics(): array
    {
        $query = $this->getValidPurchasesQuery();

        return [
            'average_purchase' => round(
                (float) (clone $query)->avg('total'),
                2
            ),

            'largest_purchase' => (float) (
                (clone $query)->max('total') ?? 0
            ),

            'smallest_purchase' => (float) (
                (clone $query)->min('total') ?? 0
            ),

            'monthly_total' => $this->getMonthlyPurchaseCost(),

            'total_purchases' => (clone $query)->count(),
        ];
    }

    /**
     * Alertas relacionadas con compras.
     */
    public function getAlerts(): array
    {
        return [
            'pending_purchases' => $this->getPendingPurchases(),

            'critical_inputs_without_purchase' => $this->getInputsWithoutPendingPurchase(),
        ];
    }

    /**
     * Recomendaciones de compras.
     */
    public function getRecommendations(): array
    {
        $draft = $this->generatePurchaseDraft();

        return [
            'purchase_draft' => $draft,

            'estimated_purchase_cost' => $this->calculateEstimatedPurchaseCost($draft),

            'items_without_cost' => $draft
                ->filter(fn ($item) => $item['estimated_cost'] === null)
                ->count(),

            'items_requiring_purchase' => $draft->count(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Consultas y estadísticas
    |--------------------------------------------------------------------------
    */

    /**
     * Consulta base para compras no canceladas.
     */
    private function getValidPurchasesQuery()
    {
        return Purchase::query()
            ->where('status', '!=', self::CANCELLED_STATUS);
    }

    /**
     * Obtiene las compras que todavía están abiertas.
     */
    private function getPendingPurchases(): Collection
    {
        return Purchase::query()
            ->with('supplier')
            ->whereIn('status', self::OPEN_PURCHASE_STATUSES)
            ->latest()
            ->get();
    }

    /**
     * Calcula el importe de compras del mes actual.
     *
     * Excluye compras canceladas.
     */
    private function getMonthlyPurchaseCost(): float
    {
        $startOfMonth = now()->startOfMonth()->toDateString();

        $endOfMonth = now()->endOfMonth()->toDateString();

        return (float) $this->getValidPurchasesQuery()
            ->whereBetween('purchase_date', [
                $startOfMonth,
                $endOfMonth,
            ])
            ->sum('total');
    }

    /*
    |--------------------------------------------------------------------------
    | Insumos críticos y compras pendientes
    |--------------------------------------------------------------------------
    */

    /**
     * Obtiene los insumos activos que están críticos
     * y todavía no tienen una compra abierta.
     */
    private function getInputsWithoutPendingPurchase(): Collection
    {
        $criticalInputs = $this->stockAnalysisService
            ->getAlerts()['critical_inputs'];

        $pendingInputIds = PurchaseItem::query()
            ->whereHas('purchase', function ($query) {
                $query->whereIn(
                    'status',
                    self::OPEN_PURCHASE_STATUSES
                );
            })
            ->pluck('input_id')
            ->unique();

        return collect($criticalInputs)
            ->filter(function ($input) {

                return (bool) $input->is_active
                    && $input->min_stock !== null;
            })
            ->whereNotIn('id', $pendingInputIds)
            ->values();
    }

    /*
    |--------------------------------------------------------------------------
    | Generación del borrador
    |--------------------------------------------------------------------------
    */

    /**
     * Genera sugerencias de compra para insumos críticos.
     *
     * Solamente considera insumos activos y sin compras abiertas.
     */
    private function generatePurchaseDraft(): Collection
    {
        return $this->getInputsWithoutPendingPurchase()
            ->map(function ($input) {

                $currentStock = (float) $input->stock;

                $minimumStock = (float) $input->min_stock;

                $targetStock = $minimumStock * 2;

                $quantity = max(
                    0,
                    $targetStock - $currentStock
                );

                $unitCost = $input->cost_price !== null
                    ? (float) $input->cost_price
                    : null;

                return [
                    'input_id' => $input->id,

                    'input_name' => $input->name,

                    'unit' => $input->unit,

                    'supplier_id' => $input->supplier_id,

                    'current_stock' => $currentStock,

                    'minimum_stock' => $minimumStock,

                    'target_stock' => $targetStock,

                    'missing_quantity' => max(
                        0,
                        $minimumStock - $currentStock
                    ),

                    'suggested_quantity' => $quantity,

                    'unit_cost' => $unitCost,

                    'estimated_cost' => $unitCost !== null
                        ? round($quantity * $unitCost, 2)
                        : null,

                    'cost_available' => $unitCost !== null,
                ];
            })
            ->values();
    }

    /**
     * Calcula el costo estimado del borrador.
     *
     * Los insumos sin costo registrado no se consideran
     * como si su costo fuera cero.
     */
    private function calculateEstimatedPurchaseCost(
        ?Collection $draft = null
    ): float {
        $draft = $draft ?? $this->generatePurchaseDraft();

        return round(
            (float) $draft
                ->whereNotNull('estimated_cost')
                ->sum('estimated_cost'),
            2
        );
    }
}
