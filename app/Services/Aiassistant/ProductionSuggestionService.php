<?php

namespace App\Services\AiAssistant;

use App\Models\Production;
use App\Models\ProductionInput;
use App\Models\ProductionProduct;
use App\Services\AiAssistant\Contracts\AnalysisServiceInterface;
use Carbon\Carbon;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\DB;

class ProductionSuggestionService implements AnalysisServiceInterface
{
    public function getModuleName(): string
    {
        return 'production';
    }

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

    public function getSummary(): array
    {
        return [
            'today' => $this->getTodayProductionSummary(),
            'week' => $this->getWeeklyProductionSummary(),
            'month' => $this->getMonthlyProductionSummary(),
            'total_productions' => $this->getTotalProductions(),
            'total_products' => $this->getTotalProductsProduced(),
            'total_inputs_consumed' => $this->getTotalInputsConsumed(),
        ];
    }

    public function getStatistics(): array
    {
        return [
            'avg_daily_production' => $this->getAverageDailyProduction(),
            'avg_cost_per_production' => $this->getAverageCostPerProduction(),
            'most_produced_product' => $this->getMostProducedProduct(),
            'most_used_input' => $this->getMostUsedInput(),
            'total_production_cost' => $this->getTotalProductionCost(),
            'status_distribution' => $this->getStatusDistribution(),

            // No se puede calcular una eficiencia real sin una
            // producción esperada o una receta estándar de referencia.
            'efficiency_ratio' => null,
        ];
    }

    public function getAlerts(): array
    {
        return [
            'productions_pending' => $this->getProductionsPending(),
            'high_cost_productions' => $this->getHighCostProductions(),
            'recent_cancellations' => $this->getRecentCancellations(),
            'productions_without_products' => $this->getProductionsWithoutProducts(),
        ];
    }

    public function getRecommendations(): array
    {
        return [
            'optimization_suggestions' => $this->getOptimizationSuggestions(),
            'cost_reduction_opportunities' => $this->getCostReductionOpportunities(),

            // No hay datos de ventas o demanda para justificar
            // recomendaciones de aumentar o reducir producción.
            'products_to_increase' => [],
            'products_to_decrease' => [],

            // No hay registros de desperdicio para identificar mermas.
            'input_waste_alerts' => [],
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Resúmenes de producción
    |--------------------------------------------------------------------------
    */

    private function getTodayProductionSummary(): array
    {
        return $this->getProductionSummary(
            today()->startOfDay(),
            today()->endOfDay()
        );
    }

    private function getWeeklyProductionSummary(): array
    {
        $start = Carbon::now()->startOfWeek();
        $end = Carbon::now()->endOfWeek();

        return $this->getProductionSummary($start, $end);
    }

    private function getMonthlyProductionSummary(): array
    {
        $start = Carbon::now()->startOfMonth();
        $end = Carbon::now()->endOfMonth();

        return $this->getProductionSummary($start, $end);
    }

    private function getProductionSummary(
        Carbon $start,
        Carbon $end
    ): array {
        $productionIds = Production::query()
            ->where('status', 'confirmed')
            ->whereBetween('production_date', [$start, $end])
            ->pluck('id');

        if ($productionIds->isEmpty()) {
            return [
                'total_productions' => 0,
                'total_cost' => 0,
                'avg_cost' => 0,
                'total_products' => 0,
                'total_inputs' => 0,
            ];
        }

        return [
            'total_productions' => $productionIds->count(),

            'total_cost' => (float) Production::query()
                ->whereIn('id', $productionIds)
                ->sum('total_cost'),

            'avg_cost' => round(
                (float) Production::query()
                    ->whereIn('id', $productionIds)
                    ->avg('total_cost'),
                2
            ),

            'total_products' => $this->getProductsCountForProductions(
                $productionIds
            ),

            'total_inputs' => $this->getInputsCountForProductions(
                $productionIds
            ),
        ];
    }

    private function getTotalProductions(): int
    {
        return Production::query()
            ->where('status', 'confirmed')
            ->count();
    }

    private function getTotalProductsProduced(): float
    {
        return (float) ProductionProduct::query()
            ->whereHas('production', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->sum('quantity_produced');
    }

    private function getTotalInputsConsumed(): float
    {
        return (float) ProductionInput::query()
            ->whereHas('production', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->sum('quantity_used');
    }

    private function getProductsCountForProductions(
        Collection $productionIds
    ): float {
        if ($productionIds->isEmpty()) {
            return 0;
        }

        return (float) ProductionProduct::query()
            ->whereIn('production_id', $productionIds)
            ->sum('quantity_produced');
    }

    private function getInputsCountForProductions(
        Collection $productionIds
    ): float {
        if ($productionIds->isEmpty()) {
            return 0;
        }

        return (float) ProductionInput::query()
            ->whereIn('production_id', $productionIds)
            ->sum('quantity_used');
    }

    /*
    |--------------------------------------------------------------------------
    | Estadísticas
    |--------------------------------------------------------------------------
    */

    private function getAverageDailyProduction(): float
    {
        $now = Carbon::now();

        $monthlyTotal = ProductionProduct::query()
            ->whereHas('production', function ($query) use ($now) {
                $query->where('status', 'confirmed')
                    ->whereMonth('production_date', $now->month)
                    ->whereYear('production_date', $now->year);
            })
            ->sum('quantity_produced');

        $elapsedDays = $now->day;

        if ($elapsedDays <= 0) {
            return 0;
        }

        return round((float) $monthlyTotal / $elapsedDays, 2);
    }

    private function getAverageCostPerProduction(): float
    {
        return round(
            (float) Production::query()
                ->where('status', 'confirmed')
                ->avg('total_cost'),
            2
        );
    }

    private function getMostProducedProduct(): ?array
    {
        $product = ProductionProduct::query()
            ->select(
                'product_id',
                DB::raw('SUM(quantity_produced) as total_quantity')
            )
            ->with('product')
            ->whereHas('production', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->groupBy('product_id')
            ->orderByDesc('total_quantity')
            ->first();

        if (!$product) {
            return null;
        }

        return [
            'id' => $product->product_id,
            'name' => $product->product->name ?? 'Desconocido',
            'total_quantity' => (float) $product->total_quantity,
            'percentage' => $this->calculateProductPercentage(
                (float) $product->total_quantity
            ),
        ];
    }

    private function calculateProductPercentage(float $quantity): float
    {
        $total = $this->getTotalProductsProduced();

        if ($total <= 0) {
            return 0;
        }

        return round(($quantity / $total) * 100, 2);
    }

    private function getMostUsedInput(): ?array
    {
        $input = ProductionInput::query()
            ->select(
                'inputs_id',
                DB::raw('SUM(quantity_used) as total_quantity')
            )
            ->with('input')
            ->whereHas('production', function ($query) {
                $query->where('status', 'confirmed');
            })
            ->groupBy('inputs_id')
            ->orderByDesc('total_quantity')
            ->first();

        if (!$input) {
            return null;
        }

        return [
            'id' => $input->inputs_id,
            'name' => $input->input->name ?? 'Desconocido',
            'total_quantity' => (float) $input->total_quantity,
            'unit' => $input->unit ?? 'unidad',
        ];
    }

    private function getTotalProductionCost(): float
    {
        return (float) Production::query()
            ->where('status', 'confirmed')
            ->sum('total_cost');
    }

    private function getStatusDistribution(): array
    {
        $statuses = Production::query()
            ->select('status', DB::raw('COUNT(*) as total'))
            ->groupBy('status')
            ->pluck('total', 'status');

        return [
            'draft' => (int) ($statuses['draft'] ?? 0),
            'confirmed' => (int) ($statuses['confirmed'] ?? 0),
            'cancelled' => (int) ($statuses['cancelled'] ?? 0),
        ];
    }

    /*
    |--------------------------------------------------------------------------
    | Alertas
    |--------------------------------------------------------------------------
    */

    private function getProductionsPending(): Collection
    {
        return Production::query()
            ->where('status', 'draft')
            ->whereDate('production_date', '<=', today())
            ->orderBy('production_date')
            ->get();
    }

    private function getHighCostProductions(?float $threshold = null): Collection
    {
        if ($threshold === null) {
            $averageCost = $this->getAverageCostPerProduction();

            if ($averageCost <= 0) {
                return collect();
            }

            $threshold = $averageCost * 1.5;
        }

        return Production::query()
            ->where('status', 'confirmed')
            ->where('total_cost', '>', $threshold)
            ->orderByDesc('total_cost')
            ->limit(5)
            ->get();
    }

    private function getRecentCancellations(int $days = 7): Collection
    {
        /*
         * El modelo no tiene cancelled_at.
         * Se utiliza updated_at como aproximación de la última modificación,
         * no como fecha de cancelación confirmada.
         */
        return Production::query()
            ->where('status', 'cancelled')
            ->where('updated_at', '>=', Carbon::now()->subDays($days))
            ->orderByDesc('updated_at')
            ->get();
    }

    private function getProductionsWithoutProducts(): Collection
    {
        return Production::query()
            ->where('status', 'confirmed')
            ->whereDoesntHave('products')
            ->get();
    }

    /*
    |--------------------------------------------------------------------------
    | Recomendaciones
    |--------------------------------------------------------------------------
    */

    private function getOptimizationSuggestions(): array
    {
        $suggestions = [];

        $productions = Production::query()
            ->where('status', 'confirmed')
            ->whereMonth('production_date', now()->month)
            ->whereYear('production_date', now()->year)
            ->get();

        if ($productions->isEmpty()) {
            return [
                [
                    'type' => 'no_data',
                    'message' => 'No hay producciones confirmadas este mes para analizar.',
                ],
            ];
        }

        $averageCost = (float) $productions->avg('total_cost');

        if ($averageCost > 0) {
            $highCostProductions = $productions->filter(function ($production) use ($averageCost) {
                return $production->total_cost > ($averageCost * 1.5);
            });

            foreach ($highCostProductions as $production) {
                $suggestions[] = [
                    'type' => 'high_cost',
                    'production_id' => $production->id,
                    'code' => $production->code,
                    'total_cost' => (float) $production->total_cost,
                    'average_cost' => round($averageCost, 2),
                    'message' => 'Esta producción tiene un costo significativamente superior al promedio mensual. Conviene revisar sus insumos y cantidades utilizadas.',
                ];
            }
        }

        return $suggestions;
    }

    private function getCostReductionOpportunities(): array
    {
        $productions = $this->getHighCostProductions();

        if ($productions->isEmpty()) {
            return [];
        }

        $opportunities = [];

        foreach ($productions as $production) {
            $inputs = $production->inputs()
                ->with('input')
                ->get();

            $opportunities[] = [
                'production_id' => $production->id,
                'code' => $production->code,
                'total_cost' => (float) $production->total_cost,
                'inputs' => $inputs->map(function ($item) {
                    return [
                        'input_id' => $item->inputs_id,
                        'input_name' => $item->input->name ?? 'Desconocido',
                        'quantity_used' => (float) $item->quantity_used,
                        'unit' => $item->unit,
                        'unit_cost' => (float) $item->cost_price,
                        'subtotal' => (float) $item->subtotal,
                    ];
                })->values()->all(),
                'message' => 'Revisar los costos y cantidades de los insumos utilizados para identificar posibles oportunidades de reducción.',
            ];
        }

        return $opportunities;
    }
}
