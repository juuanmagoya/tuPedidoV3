<?php

namespace App\Services\AiAssistant;

use App\Models\Input;
use App\Services\AiAssistant\Contracts\AnalysisServiceInterface;
use Illuminate\Support\Collection;

class StockAnalysisService implements AnalysisServiceInterface
{
    /**
     * Nombre del módulo.
     */
    public function getModuleName(): string
    {
        return 'stock';
    }

    /**
     * Devuelve el análisis completo del módulo.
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
     * Resumen general del inventario.
     */
    public function getSummary(): array
    {
        $totalInputs = Input::count();

        $activeInputs = Input::where('is_active', true)->count();

        $inactiveInputs = Input::where('is_active', false)->count();

        $criticalInputs = $this->getCriticalStock();

        return [
            'total_inputs' => $totalInputs,
            'active_inputs' => $activeInputs,
            'inactive_inputs' => $inactiveInputs,

            'critical_inputs' => $criticalInputs->count(),

            'critical_active_inputs' => $criticalInputs
                ->where('is_active', true)
                ->count(),

            'critical_inactive_inputs' => $criticalInputs
                ->where('is_active', false)
                ->count(),

            'without_stock' => $this->getInputsWithoutStock()->count(),

            'inventory_health' => $this->getStockHealthPercentage(),
        ];
    }

    /**
     * Estadísticas generales del inventario.
     */
    public function getStatistics(): array
    {
        $inputs = Input::query()->get([
            'stock',
            'cost_price',
        ]);

        return [
            'inventory_value' => $this->calculateInventoryValue(),

            'estimated_restock_cost' => $this->estimateRestockCost(),

            'average_stock' => $inputs->isNotEmpty()
                ? round((float) $inputs->avg('stock'), 2)
                : 0,

            'average_cost' => $inputs->whereNotNull('cost_price')->isNotEmpty()
                ? round((float) $inputs->whereNotNull('cost_price')->avg('cost_price'), 2)
                : null,

            'highest_stock' => $inputs->isNotEmpty()
                ? $inputs->max('stock')
                : null,

            'lowest_stock' => $inputs->isNotEmpty()
                ? $inputs->min('stock')
                : null,
        ];
    }

    /**
     * Alertas importantes del inventario.
     */
    public function getAlerts(): array
    {
        return [
            'critical_inputs' => $this->getCriticalStock(),

            'without_stock' => $this->getInputsWithoutStock(),

            'near_minimum' => $this->getInputsNearMinimum(),
        ];
    }

    /**
     * Recomendaciones del sistema.
     */
    public function getRecommendations(): array
    {
        return [
            'restock' => $this->getRestockSuggestions(),

            'top_critical_inputs' => $this->getTopCriticalInputs(),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Métodos privados
    |--------------------------------------------------------------------------
    */

    /**
     * Obtiene todos los insumos cuyo stock está en el mínimo
     * o por debajo de él, independientemente de su estado.
     */
    private function getCriticalStock(): Collection
    {
        return Input::query()
            ->whereNotNull('min_stock')
            ->whereColumn('stock', '<=', 'min_stock')
            ->orderBy('stock')
            ->get([
                'id',
                'name',
                'unit',
                'stock',
                'min_stock',
                'cost_price',
                'supplier_id',
                'is_active',
            ]);
    }

    /**
     * Obtiene todos los insumos sin stock.
     */
    private function getInputsWithoutStock(): Collection
    {
        return Input::query()
            ->where('stock', '<=', 0)
            ->orderBy('name')
            ->get([
                'id',
                'name',
                'unit',
                'stock',
                'min_stock',
                'is_active',
            ]);
    }

    /**
     * Obtiene insumos cuyo stock está hasta un 10%
     * por encima del mínimo configurado.
     */
    private function getInputsNearMinimum(float $margin = 0.10): Collection
    {
        return Input::query()
            ->whereNotNull('min_stock')
            ->where('min_stock', '>', 0)
            ->whereColumn('stock', '>', 'min_stock')
            ->whereRaw('stock <= min_stock * ?', [1 + $margin])
            ->orderBy('stock')
            ->get([
                'id',
                'name',
                'unit',
                'stock',
                'min_stock',
                'is_active',
            ]);
    }

    /**
     * Calcula el valor total del inventario.
     *
     * Incluye insumos activos e inactivos.
     */
    private function calculateInventoryValue(): float
    {
        return (float) Input::query()
            ->selectRaw(
                'COALESCE(SUM(stock * COALESCE(cost_price, 0)), 0) as total'
            )
            ->value('total');
    }

    /**
     * Genera sugerencias de reposición para insumos críticos.
     *
     * Los insumos inactivos se muestran, pero deben revisarse
     * antes de recomendar su compra.
     */
    private function getRestockSuggestions(): Collection
    {
        return $this->getCriticalStock()
            ->map(function ($input) {

                $targetStock = (float) $input->min_stock * 2;

                $quantityToBuy = max(
                    0,
                    $targetStock - (float) $input->stock
                );

                return [
                    'id' => $input->id,
                    'name' => $input->name,
                    'unit' => $input->unit,

                    'is_active' => (bool) $input->is_active,

                    'current_stock' => (float) $input->stock,
                    'minimum_stock' => (float) $input->min_stock,
                    'target_stock' => $targetStock,

                    'quantity_to_buy' => $quantityToBuy,

                    'estimated_cost' => round(
                        $quantityToBuy * (float) ($input->cost_price ?? 0),
                        2
                    ),

                    'recommended_action' => $input->is_active
                        ? 'replenish'
                        : 'review_status_before_replenishing',
                ];
            })
            ->values();
    }

    /**
     * Calcula el costo estimado de reposición.
     *
     * Solamente considera insumos activos.
     */
    private function estimateRestockCost(): float
    {
        return (float) $this->getRestockSuggestions()
            ->where('is_active', true)
            ->sum('estimated_cost');
    }

    /**
     * Obtiene los insumos más críticos.
     */
    private function getTopCriticalInputs(int $limit = 5): Collection
    {
        return $this->getCriticalStock()
            ->sortBy(function ($input) {

                $minimum = (float) $input->min_stock;

                if ($minimum <= 0) {
                    return -1;
                }

                return (float) $input->stock / $minimum;
            })
            ->take($limit)
            ->values();
    }

    /**
     * Calcula el porcentaje de salud del inventario activo.
     */
    private function getStockHealthPercentage(): ?float
    {
        $total = Input::query()
            ->where('is_active', true)
            ->whereNotNull('min_stock')
            ->count();

        if ($total === 0) {
            return null;
        }

        $critical = Input::query()
            ->where('is_active', true)
            ->whereNotNull('min_stock')
            ->whereColumn('stock', '<=', 'min_stock')
            ->count();

        return round((($total - $critical) / $total) * 100, 2);
    }
}
